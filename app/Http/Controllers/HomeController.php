<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Konsol;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $konsol = Konsol::latest()->take(6)->get();

        return view('user.home', compact('konsol'));
    }

    public function katalog(Request $request)
    {
        $query = Konsol::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_konsol', 'like', "%{$keyword}%")
                    ->orWhere('tipe', 'like', "%{$keyword}%");
            });
        }

        $konsol = $query->orderBy('nama_konsol')->paginate(9)->withQueryString();

        return view('user.katalog', compact('konsol'));
    }

    public function detail(Konsol $konsol)
    {
        return view('user.detail', compact('konsol'));
    }

    public function cart()
    {
        return view('user.cart', ['cart' => session('cart', [])]);
    }

    public function addCart(Request $request, Konsol $konsol)
    {
        if ($konsol->stok_tersedia < 1) {
            return back()->withErrors(['cart' => 'Konsol sedang tidak tersedia.']);
        }

        $data = $request->validate([
            'durasi' => ['required', 'integer', 'min:1', 'max:24'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:'.$konsol->stok_tersedia],
        ]);

        $cart = session('cart', []);

        $cart[$konsol->id] = [
            'id' => $konsol->id,
            'nama' => $konsol->nama_konsol,
            'tipe' => $konsol->tipe,
            'harga' => $konsol->harga_sewa,
            'durasi' => $data['durasi'],
            'jumlah' => $data['jumlah'],
            'gambar' => $konsol->gambar,
        ];

        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Konsol ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request, Konsol $konsol)
    {
        $data = $request->validate([
            'durasi' => ['required', 'integer', 'min:1', 'max:24'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:'.$konsol->stok_tersedia],
        ]);

        $cart = session('cart', []);

        if (isset($cart[$konsol->id])) {
            $cart[$konsol->id]['durasi'] = $data['durasi'];
            $cart[$konsol->id]['jumlah'] = $data['jumlah'];
            session(['cart' => $cart]);
        }

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function removeCart(Konsol $konsol)
    {
        $cart = session('cart', []);
        unset($cart[$konsol->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Konsol dihapus dari keranjang.');
    }

    public function checkout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('katalog')->withErrors([
                'cart' => 'Keranjang masih kosong.',
            ]);
        }

        return view('user.checkout', compact('cart'));
    }

    public function storeCheckout(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('katalog')->withErrors([
                'cart' => 'Keranjang masih kosong.',
            ]);
        }

        $data = $request->validate([
            'nik' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        // Seluruh proses checkout dibuat dalam satu transaksi database.
        // lockForUpdate mencegah dua checkout mengambil stok yang sama secara bersamaan.
        try {
            $transaksi = DB::transaction(function () use ($cart, $data, $user) {
            $items = [];
            $total = 0;

            foreach ($cart as $item) {
                $konsol = Konsol::whereKey($item['id'])->lockForUpdate()->first();

                if (!$konsol || $konsol->stok_tersedia < $item['jumlah']) {
                    throw new \RuntimeException('Stok '.$item['nama'].' tidak mencukupi. Silakan perbarui keranjang.');
                }

                $subtotal = $konsol->harga_sewa * $item['durasi'] * $item['jumlah'];
                $total += $subtotal;

                $items[] = [
                    'konsol' => $konsol,
                    'durasi' => $item['durasi'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $subtotal,
                ];
            }

            $pelangganLain = Pelanggan::where('nik', $data['nik'])->first();

            if ($pelangganLain && $pelangganLain->user_id != $user->id) {
                throw new \RuntimeException('NIK tersebut sudah digunakan oleh pelanggan lain.');
            }

            $pelanggan = Pelanggan::where('user_id', $user->id)->first();

            if (!$pelanggan) {
                $pelanggan = new Pelanggan();
                $pelanggan->user_id = $user->id;
            }

            $pelanggan->nik = $data['nik'];
            $pelanggan->nama = $data['nama'];
            $pelanggan->no_hp = $data['no_hp'];
            $pelanggan->alamat = $data['alamat'];
            $pelanggan->save();

            $transaksi = Transaksi::create([
                'kode_transaksi' => 'RPS-'.now()->format('YmdHis').'-'.$user->id.'-'.Str::upper(Str::random(4)),
                'user_id' => $user->id,
                'pelanggan_id' => $pelanggan->id,
                'tanggal_sewa' => now(),
                'tanggal_rencana_kembali' => now()->addHours(24),
                'total_bayar' => $total,
                'status' => 'Berjalan',
                'catatan' => $data['catatan'] ?? null,
            ]);

            foreach ($items as $item) {
                $konsol = $item['konsol'];

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'konsol_id' => $konsol->id,
                    'nama_konsol' => $konsol->nama_konsol,
                    'tipe' => $konsol->tipe,
                    'harga_per_jam' => $konsol->harga_sewa,
                    'durasi_jam' => $item['durasi'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['subtotal'],
                ]);

                $konsol->decrement('stok_tersedia', $item['jumlah']);
                $konsol->refresh();
                $konsol->update([
                    'status' => $konsol->stok_tersedia > 0 ? 'Tersedia' : 'Disewa',
                ]);
            }

                return $transaksi;
            });
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['checkout' => $exception->getMessage()])->withInput();
        }

        session()->forget('cart');

        return redirect()->route('history')->with(
            'success',
            'Checkout berhasil. Kode transaksi: '.$transaksi->kode_transaksi
        );
    }

    public function history()
    {
        $transaksi = Transaksi::with('detail')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('user.history', compact('transaksi'));
    }
}

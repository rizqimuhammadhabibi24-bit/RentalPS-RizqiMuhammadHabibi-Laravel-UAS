<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsol;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('pelanggan', 'user');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('kode_transaksi', 'like', "%{$keyword}%")
                    ->orWhereHas('pelanggan', function ($pelanggan) use ($keyword) {
                        $pelanggan->where('nama', 'like', "%{$keyword}%")
                            ->orWhere('nik', 'like', "%{$keyword}%")
                            ->orWhere('no_hp', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transaksi = $query->latest()->paginate(10)->withQueryString();

        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load('pelanggan', 'user', 'detail');

        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Dibatalkan'],
        ]);

        try {
            DB::transaction(function () use ($transaksi, $data) {
                $transaksi = Transaksi::whereKey($transaksi->id)->lockForUpdate()->firstOrFail();

                if ($transaksi->status !== 'Berjalan') {
                    throw new \RuntimeException('Transaksi ini tidak dapat diubah lagi.');
                }

                foreach ($transaksi->detail as $detail) {
                    if ($detail->konsol_id) {
                        $konsol = Konsol::whereKey($detail->konsol_id)->lockForUpdate()->first();

                        if ($konsol) {
                            $stokBaru = min($konsol->stok_total, $konsol->stok_tersedia + $detail->jumlah);
                            $konsol->update([
                                'stok_tersedia' => $stokBaru,
                                'status' => $stokBaru > 0 ? 'Tersedia' : 'Disewa',
                            ]);
                        }
                    }
                }

                $transaksi->update(['status' => $data['status']]);
            });
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['status' => $exception->getMessage()]);
        }

        return back()->with('success', 'Transaksi berhasil dibatalkan dan stok dikembalikan.');
    }

    public function returnRental(Transaksi $transaksi)
    {
        try {
            DB::transaction(function () use ($transaksi) {
                $transaksi = Transaksi::whereKey($transaksi->id)->lockForUpdate()->firstOrFail();

                if ($transaksi->status !== 'Berjalan') {
                    throw new \RuntimeException('Transaksi ini tidak sedang berjalan.');
                }

                foreach ($transaksi->detail as $detail) {
                    if ($detail->konsol_id) {
                        $konsol = Konsol::whereKey($detail->konsol_id)->lockForUpdate()->first();

                        if ($konsol) {
                            $stokBaru = min($konsol->stok_total, $konsol->stok_tersedia + $detail->jumlah);
                            $konsol->update([
                                'stok_tersedia' => $stokBaru,
                                'status' => $stokBaru > 0 ? 'Tersedia' : 'Disewa',
                            ]);
                        }
                    }
                }

                $transaksi->update([
                    'status' => 'Selesai',
                    'dikembalikan_pada' => now(),
                ]);
            });
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['return' => $exception->getMessage()]);
        }

        return back()->with('success', 'Pengembalian berhasil dicatat dan stok diperbarui.');
    }
}

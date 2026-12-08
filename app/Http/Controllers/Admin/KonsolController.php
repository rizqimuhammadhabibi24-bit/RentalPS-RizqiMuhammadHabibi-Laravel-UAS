<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KonsolController extends Controller
{
 public function index(Request $request)
    {
  $query = Konsol::query();

    if ($request->filled('keyword')) {
        $keyword = $request->keyword;
        $query->where(function ($q) use ($keyword) {
        $q->where('nama_konsol', 'like', "%{$keyword}%")
        ->orWhere('tipe', 'like', "%{$keyword}%")
        ->orWhere('status', 'like', "%{$keyword}%");
     });
    }

  $konsol = $query->latest()->paginate(10)->withQueryString();

  return view('admin.konsol.index', compact('konsol'));
    }

  public function create()
{
    return view('admin.konsol.form', [
      'konsol' => new Konsol(),
      'aksi' => 'Tambah',
      ]);
}

    public function store(Request $request)
    {
     $data = $this->validasi($request);

     if ($request->hasFile('gambar')) {
        $data['gambar'] = 'storage/'.$request->file('gambar')->store('konsol', 'public');
     }

   $data['stok_tersedia'] = $data['stok_total'];
   $data['status'] = 'Tersedia';

    Konsol::create($data);

    return redirect()->route('admin.konsol.index')
      ->with('success', 'Data konsol berhasil ditambahkan.');
    }

    public function show(Konsol $konsol)
    {
        return view('admin.konsol.show', compact('konsol'));
    }

    public function edit(Konsol $konsol)
    {
        return view('admin.konsol.form', [
            'konsol' => $konsol,
            'aksi' => 'Edit',
        ]);
    }

    public function update(Request $request, Konsol $konsol)
    {
        $data = $this->validasi($request);
        $stokSedangDisewa = $konsol->stok_total - $konsol->stok_tersedia;

        if ($data['stok_total'] < $stokSedangDisewa) {
            return back()->withErrors([
                'stok_total' => 'Stok total tidak boleh lebih kecil dari unit yang sedang disewa.',
            ])->withInput();
        }

        if ($request->hasFile('gambar')) {
            if ($konsol->gambar && substr($konsol->gambar, 0, 8) === 'storage/') {
                Storage::disk('public')->delete(substr($konsol->gambar, 8));
            }

            $data['gambar'] = 'storage/'.$request->file('gambar')->store('konsol', 'public');
        }

        $data['stok_tersedia'] = $data['stok_total'] - $stokSedangDisewa;
        $data['status'] = $data['stok_tersedia'] > 0 ? 'Tersedia' : 'Disewa';

        $konsol->update($data);

        return redirect()->route('admin.konsol.index')
            ->with('success', 'Data konsol berhasil diperbarui.');
    }

    public function destroy(Konsol $konsol)
    {
        if ($konsol->detailTransaksi()->exists()) {
            return back()->withErrors([
                'hapus' => 'Konsol memiliki riwayat transaksi dan tidak dapat dihapus.',
            ]);
        }

        if ($konsol->gambar && substr($konsol->gambar, 0, 8) === 'storage/') {
            Storage::disk('public')->delete(substr($konsol->gambar, 8));
        }

        $konsol->delete();

        return redirect()->route('admin.konsol.index')
            ->with('success', 'Data konsol berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
         'nama_konsol' => ['required', 'string', 'max:100'],
         'tipe' => ['required', 'string', 'max:50'],
         'harga_sewa' => ['required', 'integer', 'min:0'],
         'stok_total' => ['required', 'integer', 'min:1', 'max:100'],
         'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,jfif', 'max:5120'],
     ]);
    }
}

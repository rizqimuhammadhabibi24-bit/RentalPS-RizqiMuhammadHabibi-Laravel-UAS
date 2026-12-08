<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\Konsol;use App\Models\Pelanggan;use App\Models\Transaksi;
class DashboardController extends Controller {public function index(){return view('admin.dashboard',['jumlahKonsol'=>Konsol::count(),'jumlahPelanggan'=>Pelanggan::count(),'jumlahTransaksi'=>Transaksi::count(),'tersedia'=>Konsol::sum('stok_tersedia'),'disewa'=>Konsol::sum('stok_total')-Konsol::sum('stok_tersedia'),'transaksiTerbaru'=>Transaksi::with('pelanggan')->latest()->take(5)->get()]);}}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['produk.kategori'])->orderBy('tanggal', 'desc')->get();

        return view('admin.transaksi.index', compact('transaksis'));
    }
}

@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3">Dashboard Admin</h1>
            <p class="text-muted">Ringkasan sistem kategori, produk, dan transaksi.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Kategori</h5>
                    <p class="display-6">{{ $kategoriCount }}</p>
                    <p class="text-muted mb-0">Jumlah kategori yang terdaftar.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Produk</h5>
                    <p class="display-6">{{ $produkCount }}</p>
                    <p class="text-muted mb-0">Jumlah produk aktif.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Transaksi</h5>
                    <p class="display-6">{{ $transaksiCount }}</p>
                    <p class="text-muted mb-0">Transaksi terakhir yang tersimpan.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

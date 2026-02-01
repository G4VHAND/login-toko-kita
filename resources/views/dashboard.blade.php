@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="min-vh-100 bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg border-0 rounded-4 p-5 text-center">
                    <h2 class="fw-bold mb-3">Selamat Datang, {{ Auth::user()->name }} 👋</h2>
                    <p class="text-muted mb-4">Kamu berhasil login ke sistem <strong>TokoKita</strong></p>

                    <!-- Quick Action Buttons -->
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="/products" class="btn btn-primary py-2 px-4 rounded-3 fw-semibold shadow-sm">
                            <i class="bi bi-bag-fill me-2"></i> Produk
                        </a>
                        <a href="/orders" class="btn btn-success py-2 px-4 rounded-3 fw-semibold shadow-sm">
                            <i class="bi bi-receipt me-2"></i> Pesanan
                        </a>
                        <a href="/profile" class="btn btn-warning py-2 px-4 rounded-3 fw-semibold shadow-sm text-white">
                            <i class="bi bi-person-circle me-2"></i> Profil
                        </a>
                    </div>

                    <!-- Info Ringkas -->
                    <div class="row mt-5 g-3">
                        <div class="col-md-4">
                            <div class="card rounded-3 shadow-sm p-3 text-center">
                                <h4 class="fw-bold">120</h4>
                                <p class="text-muted mb-0">Produk Tersedia</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card rounded-3 shadow-sm p-3 text-center">
                                <h4 class="fw-bold">45</h4>
                                <p class="text-muted mb-0">Pesanan Baru</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card rounded-3 shadow-sm p-3 text-center">
                                <h4 class="fw-bold">78</h4>
                                <p class="text-muted mb-0">Pelanggan Aktif</p>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

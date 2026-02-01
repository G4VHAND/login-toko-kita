@extends('layouts.main')

@section('title', 'Register')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">
    <div class="card shadow-lg border-0 rounded-4 p-4" style="max-width: 420px; width: 100%;">
        <div class="text-center mb-4">
            <!-- Icon toko ala emoji -->
            <div style="font-size: 48px;">🏪</div>

            <h3 class="fw-bold text-primary mt-3">Daftar Akun</h3>
            <p class="text-muted small">Bergabung dan mulai berbelanja di <strong>TokoKita</strong></p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif


        <form action="/register" method="POST" autocomplete="off">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-person text-primary"></i>
                    </span>
                    <input type="text" name="name" class="form-control border-start-0" placeholder="Masukkan nama lengkap" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-envelope text-primary"></i>
                    </span>
                    <input type="email" name="email" class="form-control border-start-0" placeholder="nama@email.com" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-lock text-primary"></i>
                    </span>
                    <input type="password" name="password" class="form-control border-start-0" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold mt-2">
                <i class="bi bi-person-plus me-2"></i> Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="mb-0 text-muted">Sudah punya akun?
                <a href="/login" class="text-decoration-none text-primary fw-semibold">Login di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection

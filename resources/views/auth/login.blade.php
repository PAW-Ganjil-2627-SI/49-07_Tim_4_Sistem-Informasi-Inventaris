@extends('app')

@section('title', 'Login - GudangKu')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-5">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4 p-md-5">
                
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark">Masuk ke Sistem</h3>
                    <p class="text-muted small">Silakan masukkan nama akun Anda untuk mengakses inventaris.</p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="alert alert-success mb-3" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Ganti Email menjadi Nama -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Pengguna</label>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Contoh: Admin Gudang">
                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <p class="login-note">Belum punya akun? <a href="{{ route('register') }}" style="color:#3c64e8;font-weight:700">Register</a></p>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
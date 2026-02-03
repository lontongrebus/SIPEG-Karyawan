@extends('auth.layout') {{-- Asumsikan Anda memiliki layout dasar untuk auth --}}

@section('title', 'Lupa Kata Sandi')

@section('content')
    <div class="login-container">
        <img src="{{ asset('../lte-4/dist/assets/img/misbahlogo.jpg') }}" alt="Logo">
        <h3 class="text-white">Lupa Kata Sandi?</h3>

        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="text-white small mb-2">Masukkan Email yang Terdaftar:</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                    placeholder="Email Anda" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-login">Kirim Tautan Reset</button>
        </form>

        <div class="text-small mt-3">
            <a href="{{ route('login') }}">Kembali ke Halaman Login</a>
        </div>
    </div>
@endsection

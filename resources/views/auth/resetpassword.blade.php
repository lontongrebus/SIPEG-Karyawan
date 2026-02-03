@extends('auth.layout')

@section('title', 'Reset Kata Sandi')

@section('content')
    <div class="login-container">
        <img src="{{ asset('../lte-4/dist/assets/img/misbahlogo.jpg') }}" alt="Logo">
        <h3 class="text-white">Atur Ulang Kata Sandi</h3>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            {{-- Token harus disembunyikan --}}
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label class="text-white small mb-2">Email:</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                    value="{{ $email ?? old('email') }}" required readonly>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="text-white small mb-2">Password Baru:</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password"
                    placeholder="Password Baru (min 8 karakter)" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="text-white small mb-2">Konfirmasi Password:</label>
                <input type="password" class="form-control" name="password_confirmation" placeholder="Ulangi Password Baru"
                    required>
            </div>

            <button type="submit" class="btn-login">Reset Kata Sandi</button>
        </form>
    </div>
@endsection

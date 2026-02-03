@extends('layouts.main')

@section('judul', 'Profil Pengguna')

@section('content')
    <div class="container-fluid py-4">
        <div class="card shadow border-0" style="border-radius: 20px;">
            <div class="card-header bg-primary text-white" style="border-radius: 20px 20px 0 0;">
                <h4 class="mb-0"><i class="fas fa-user-circle me-2"></i> Profil Saya</h4>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-4 text-center">
                            <div class="mb-3">
                                <img src="{{ asset($user->foto ?? 'images/default-user.png') }}" alt="Foto Profil"
                                    class="rounded-circle shadow-sm mb-3" width="150" height="150"
                                    style="object-fit: cover;">
                            </div>
                            <input type="file" name="foto" class="form-control">
                        </div>

                        <div class="col-md-8">
                            <div class="mb-3">
                                <label>Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label>Password Lama</label>
                                <input type="password" name="current_password" class="form-control"
                                    placeholder="Masukkan password lama (jika ingin ganti password)">
                            </div>

                            <div class="mb-3">
                                <label>Password Baru</label>
                                <input type="password" name="password" class="form-control" placeholder="Password baru">
                            </div>

                            <div class="mb-3">
                                <label>Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

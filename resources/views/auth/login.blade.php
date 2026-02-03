<!doctype html>
<html lang="id">

<head>


    <meta charset="utf-8">


    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Klinik Utama dr. Misbah Yossudarso</title>

    <link rel="icon" href="{{ asset('lte-4/dist/assets/img/misbahlogo.png') }}" type="image/png">



    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #7b61ff, #5ed0f5);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }

        /* Efek dekorasi background */
        .circle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.25;
            filter: blur(90px);
        }

        .circle:nth-child(1) {
            width: 300px;
            height: 300px;
            background: #ff7300;
            top: -100px;
            left: -100px;
        }

        .circle:nth-child(2) {
            width: 400px;
            height: 400px;
            background: #6c63ff;
            bottom: -150px;
            right: -100px;
        }

        .login-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
            animation: fadeIn 1s ease-out;
        }

        .login-container img {
            width: 100px;
            display: block;
            margin: 0 auto 15px auto;
            border-radius: 50%;
            background: white;
            padding: 10px;
        }

        .login-container h3 {
            text-align: center;
            color: #fff;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: none;
            outline: none;
        }

        .btn-login {
            background-color: #ff7300;
            border: none;
            border-radius: 12px;
            padding: 10px;
            width: 100%;
            color: #fff;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #e46600;
            transform: translateY(-2px);
        }

        .text-small {
            font-size: 0.9rem;
            text-align: center;
            margin-top: 15px;
            color: #fff;
        }

        .text-small a {
            color: #fff;
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* CSS BARU UNTUK INPUT GROUP PASSWORD */
        .input-group .form-control {
            border-right: none;
            /* Hilangkan border antara input dan tombol */
        }

        .input-group .form-control:not(:last-child) {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        /* Menyesuaikan border radius agar tombol dan input menyatu */
        .input-group:not(.has-validation)> :not(:last-child):not(.dropdown-toggle):not(.dropdown-menu),
        .input-group:not(.has-validation)>.dropdown-toggle:nth-last-child(n + 3) {
            border-top-right-radius: 0;
            /* Hapus radius di sisi kanan input */
            border-bottom-right-radius: 0;
            /* Hapus radius di sisi kanan input */
        }

        /* Mengatur style tombol untuk menyatu dengan desain form-control */
        .input-group .btn-outline-secondary {
            border: none;
            /* Hilangkan border */
            background-color: white;
            /* Atur background menjadi putih */
            color: #495057;
            /* Warna ikon */
            border-top-right-radius: 12px !important;
            border-bottom-right-radius: 12px !important;
            box-shadow: none;
            /* Hapus shadow default */
        }

        .input-group .btn-outline-secondary:hover {
            background-color: #f8f9fa !important;
            /* Agar ada sedikit efek hover */
            color: #495057;
        }

        /* Menyesuaikan border-color tombol saat input-group dalam keadaan error */
        .input-group .form-control.is-invalid~.btn-outline-secondary {
            border-color: #dc3545 !important;
        }
    </style>
</head>

<body>
    <div class="circle"></div>
    <div class="circle"></div>

    <div class="login-container">
        <img src="{{ asset('../lte-4/dist/assets/img/misbahlogo.jpg') }}" alt="MisbaHealth Logo">
        <h3>Selamat Datang di SIPEG Karyawan Klinik Utama dr. Misbah Yossudarso</h3>

        {{-- Menampilkan pesan error validasi login --}}
        @if ($errors->any())
            <div class="alert alert-danger p-2 small">
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        {{-- Menampilkan pesan status reset password berhasil --}}
        @if (session('status'))
            <div class="alert alert-success p-2 small">
                {{ session('status') }}
            </div>
        @endif


        <form action="{{ route('processlogin') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                    placeholder="Email Anda" required value="{{ old('email') }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror


            </div>

            <div class="mb-3">
                <div class="input-group">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password"
                        placeholder="Kata Sandi" required id="passwordInput">
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                        <i class="bi bi-eye-slash-fill" id="eyeIcon"></i>
                    </button>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn-login">Masuk</button>

        </form>

        <div class="text-small mt-3">
            <a href="{{ route('password.request') }}">Lupa Kata Sandi?</a><br>
            <a href="{{ route('register') }}">Buat Akun Baru</a>
        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('passwordInput');
            const eyeIcon = document.getElementById('eyeIcon');

            togglePassword.addEventListener('click', function(e) {
                // Toggle type atribut antara 'password' dan 'text'
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                // Toggle ikon mata: bi-eye-slash-fill untuk tersembunyi, bi-eye-fill untuk terlihat
                eyeIcon.classList.toggle('bi-eye-fill');
                eyeIcon.classList.toggle('bi-eye-slash-fill');

                // Fokuskan kembali input agar pengguna bisa terus mengetik
                passwordInput.focus();
            });
        });
    </script>
</body>

</html>

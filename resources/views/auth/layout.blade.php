<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | MisbaHealth Klinik Utama</title>

    <!-- Font & Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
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
    </style>
</head>

<body>
    <!-- Elemen dekorasi -->
    <div class="circle"></div>
    <div class="circle"></div>

    <!-- Konten disuntikkan di sini -->
    @yield('content')

    <!-- Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

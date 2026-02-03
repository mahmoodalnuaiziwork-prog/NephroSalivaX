<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') | NephroSalivaX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        /* الخلفية تغطي كل الصفحة */
        .auth-wrapper {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(to right, #00c6ff, #0072ff);
        }

        /* الكارد */
        .card {
            width: 400px;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            background: #fff;
        }

        .card h3 {
            text-align: center;
            font-weight: bold;
            color: #0072ff;
            margin-bottom: 20px;
        }

        .form-control {
            margin-bottom: 15px;
            border-radius: 10px;
            padding: 10px;
        }

        .btn-login {
            width: 100%;
            border-radius: 10px;
            font-weight: bold;
            background: #0072ff;
            color: white;
            border: none;
        }

        .btn-login:hover {
            background: #00c6ff;
        }

        .btn-register {
            width: 100%;
            border-radius: 10px;
            font-weight: bold;
            background: #28a745;
            color: white;
            border: none;
        }

        .btn-register:hover {
            background: #218838;
        }

        .register-link {
            text-align: center;
            margin-top: 15px;
        }

        @media (max-width: 500px) {
            .card {
                width: 90%;
            }
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    @yield('content')
</div>
</body>
</html>

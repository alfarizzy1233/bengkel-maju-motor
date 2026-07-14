<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
        content="{{ csrf_token() }}">

    <title>@yield('title', 'Login | Bengkel Maju Motor')</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Google Font -->

    <link rel="preconnect"
        href="https://fonts.googleapis.com">

    <link rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- SweetAlert2 -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {

            font-family: 'Poppins', sans-serif;

            background: linear-gradient(135deg,
                    #0f172a,
                    #1e3a8a);

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;
        }

        .auth-card {

            border: none;

            border-radius: 18px;

            overflow: hidden;

            box-shadow: 0 10px 30px rgba(0, 0, 0, .2);
        }

        .auth-header {

            background: #2563eb;

            color: white;

            padding: 30px;
        }

        .auth-body {

            padding: 35px;
        }

        .btn-primary {

            border-radius: 10px;

            padding: 10px;
        }

        .form-control {

            border-radius: 10px;
        }

        .input-group-text {

            border-radius: 10px 0 0 10px;
        }

        .logo-icon {

            font-size: 55px;
        }
    </style>

    @stack('styles')

</head>

<body>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>
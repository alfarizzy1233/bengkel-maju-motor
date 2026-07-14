<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>@yield('title','Bengkel Maju Motor')</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- SweetAlert2 -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>

        body{

            font-family:'Poppins',sans-serif;

            background:#f8fafc;

        }

        .navbar{

            height:70px;

        }
        .sidebar{

            width:260px;

            position:fixed;

            top:70px;

            left:0;

            bottom:0;

            background:#0f172a;

            overflow-y:auto;

        }

        .sidebar-header{

            padding:20px;

        }

        .sidebar .nav-link{

            color:#cbd5e1;

            padding:12px 20px;

            transition:.3s;

        }

        .sidebar .nav-link:hover{

            background:#1e293b;

            color:white;

        }

        .sidebar .nav-link.active{

            background:#2563eb;

            color:white;

        }

        .sidebar-title{

            color:#94a3b8;

            font-size:12px;

            padding:20px;

            font-weight:bold;

        }
        footer{

            margin-top:60px;

            padding:20px 0;

        }
        .breadcrumb{

            background:white;

            padding:15px;

            border-radius:10px;

        }
        main{

            min-height:100vh;

            margin-left:270px;

            padding:30px;

            transition:.3s;

            margin-top:70px;

        }

        @media(max-width:992px){

            main{

                margin-left:0;

            }

        }

    </style>

    @stack('styles')

</head>

<body>

    @include('partials.navbar')

    @include('partials.sidebar')

    <main>

        @include('partials.breadcrumb')

        @include('partials.sweetalert')

        @yield('content')

        @include('partials.footer')

    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
    {{-- SweetAlert2 CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Flash Message --}}
    @if(session('success'))

    <script>

    Swal.fire({

        icon:'success',

        title:'Berhasil',

        text:'{{ session('success') }}',

        timer:2000,

        showConfirmButton:false

    });

    </script>

    @endif

    @if(session('error'))

    <script>

    Swal.fire({

        icon:'error',

        title:'Gagal',

        text:'{{ session('error') }}'

    });

    </script>

    @endif

    {{-- Global Delete Confirmation --}}
    <script>

    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.form-delete').forEach(function(form){

            form.addEventListener('submit', function(e){

                e.preventDefault();

                Swal.fire({

                    title:'Konfirmasi',

                    text:'Apakah Anda yakin ingin menghapus data ini?',

                    icon:'warning',

                    showCancelButton:true,

                    confirmButtonColor:'#dc3545',

                    cancelButtonColor:'#6c757d',

                    confirmButtonText:'Ya, Hapus',

                    cancelButtonText:'Batal'

                }).then((result)=>{

                    if(result.isConfirmed){

                        form.submit();

                    }

                });

            });

        });

    });

    </script>

    @stack('scripts')
    <script>

    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.form-delete').forEach(function(form){

            form.addEventListener('submit', function(e){

                e.preventDefault();

                Swal.fire({

                    title: 'Hapus Data?',

                    text: 'Data jasa akan dihapus.',

                    icon: 'warning',

                    showCancelButton: true,

                    confirmButtonText: 'Ya, Hapus',

                    cancelButtonText: 'Batal',

                    confirmButtonColor: '#dc3545'

                }).then((result)=>{

                    if(result.isConfirmed){

                        form.submit();

                    }

                });

            });

        });

    });

    </script>

    
</body>

</html>
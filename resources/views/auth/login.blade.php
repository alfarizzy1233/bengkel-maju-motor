@extends('layouts.auth')

@section('title', 'Login | Bengkel Maju Motor')

@section('content')

<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-5 col-md-7">

            <div class="card auth-card">

                <div class="auth-header text-center">

                    <i class="bi bi-tools logo-icon"></i>

                    <h3 class="fw-bold mt-3 mb-1">
                        Bengkel Maju Motor
                    </h3>

                    <p class="mb-0">
                        Sistem Informasi Manajemen Bengkel
                    </p>

                </div>

                <div class="auth-body">

                    <form
                        action="{{ route('login.process') }}"
                        method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-envelope-fill"></i>

                                </span>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Masukkan Email"
                                    value="{{ old('email') }}"
                                    autofocus>

                            </div>

                            @error('email')

                                <div class="text-danger small mt-1">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Password

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-lock-fill"></i>

                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan Password">

                                <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    id="togglePassword">

                                    <i
                                        class="bi bi-eye"
                                        id="eyeIcon">
                                    </i>

                                </button>

                            </div>

                            @error('password')

                                <div class="text-danger small mt-1">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        <div
                            class="d-flex justify-content-between align-items-center mb-4">

                            <div class="form-check">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="remember"
                                    id="remember">

                                <label
                                    class="form-check-label"
                                    for="remember">

                                    Remember Me

                                </label>

                            </div>

                        </div>

                        <div class="d-grid">

                            <button
                                type="submit"
                                class="btn btn-primary">

                                <i class="bi bi-box-arrow-in-right"></i>

                                Login

                            </button>

                        </div>

                    </form>

                </div>

            </div>

            <div class="text-center mt-3 text-white">

                <small>

                    © {{ date('Y') }}

                    Bengkel Maju Motor

                </small>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>

const password = document.getElementById('password');

const togglePassword = document.getElementById('togglePassword');

const eyeIcon = document.getElementById('eyeIcon');

togglePassword.addEventListener('click', function () {

    if (password.type === 'password') {

        password.type = 'text';

        eyeIcon.classList.remove('bi-eye');

        eyeIcon.classList.add('bi-eye-slash');

    } else {

        password.type = 'password';

        eyeIcon.classList.remove('bi-eye-slash');

        eyeIcon.classList.add('bi-eye');

    }

});

</script>



@endpush
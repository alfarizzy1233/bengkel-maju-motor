<nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top">

    <div class="container-fluid">

        <button
            class="btn btn-outline-primary d-lg-none"
            id="toggleSidebar">

            <i class="bi bi-list"></i>

        </button>

        <a
            class="navbar-brand fw-bold text-primary ms-2"
            href="{{ route('dashboard') }}">

            <i class="bi bi-tools"></i>

            Bengkel Maju Motor

        </a>

        <div class="ms-auto">

            <div class="dropdown">

                <button
                    class="btn btn-light dropdown-toggle"
                    data-bs-toggle="dropdown">

                    <i class="bi bi-person-circle"></i>

                    {{ Auth::user()->name }}

                </button>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>

                        <div class="dropdown-item-text">

                            <strong>

                                {{ Auth::user()->name }}

                            </strong>

                            <br>

                            @php

                                $badge = match(Auth::user()->role){

                                    'admin'=>'danger',

                                    'kasir'=>'success',

                                    'mekanik'=>'warning',

                                    default=>'secondary'

                                };

                            @endphp

                            <span class="badge bg-{{ $badge }}">

                                {{ ucfirst(Auth::user()->role) }}

                            </span>

                        </div>

                    </li>

                    <li>

                        <hr class="dropdown-divider">

                    </li>

                    <li>

                        <form
                            action="{{ route('logout') }}"
                            method="POST"
                            id="logoutForm">

                            @csrf

                            <button
                                type="button"
                                id="btnLogout"
                                class="dropdown-item text-danger">

                                <i class="bi bi-box-arrow-right"></i>

                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        </div>

    </div>

</nav>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const logoutButton = document.getElementById("btnLogout");

    if (logoutButton) {

        logoutButton.addEventListener("click", function () {

            Swal.fire({

                title: "Logout?",

                text: "Anda akan keluar dari sistem.",

                icon: "question",

                showCancelButton: true,

                confirmButtonText: "Ya",

                cancelButtonText: "Batal",

                confirmButtonColor: "#0d6efd",

                cancelButtonColor: "#dc3545"

            }).then((result) => {

                if(result.isConfirmed){

                    document.getElementById("logoutForm").submit();

                }

            });

        });

    }

});

</script>
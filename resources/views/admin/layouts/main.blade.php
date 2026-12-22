<!DOCTYPE html>

<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Responsive HTML Admin Dashboard Template based on Bootstrap 5">
    <meta name="author" content="NobleUI">
    <meta name="keywords"
        content="nobleui, bootstrap, bootstrap 5, bootstrap5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">

    <title>Admin @yield('title')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&amp;display=swap"
        rel="stylesheet">
    <!-- End fonts -->

    <!-- core:css -->
    <link rel="stylesheet" href="{{ asset('admin-assets/vendors/core/core.css') }}">
    <!-- endinject -->

    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{ asset('admin-assets/vendors/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/vendors/datatables.net-bs5/dataTables.bootstrap5.css') }}">

    <!-- End plugin css for this page -->

    <!-- inject:css -->
    <link rel="stylesheet" href="{{ asset('admin-assets/fonts/feather-font/css/iconfont.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/vendors/flag-icon-css/css/flag-icon.min.css') }}">
    <!-- endinject -->

    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('admin-assets/css/demo1/style.min.css') }}">
    <!-- End layout styles -->

    <link rel="shortcut icon" href="{{ asset('admin-assets/images/logohi.png') }}" />

    <link rel="stylesheet" href="{{ asset('admin-assets/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/vendors/sweetalert2/sweetalert2.min.css') }}">

    <style>
        /* Feedback Alerts & Toasts */
        .app-alert {
            display: flex;
            align-items: flex-start;
            gap: 0.875rem;
            padding: 1rem 1.125rem;
            border-radius: 0.5rem;
            border: 1px solid transparent;
            border-left-width: 4px;
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .app-alert--success {
            background-color: #edf9f2;
            border-color: #86d4a8;
            border-left-color: #05a34a;
            color: #064e26;
        }

        .app-alert--success .app-alert__icon {
            color: #047837;
        }

        .app-alert--error {
            background-color: #fff1f4;
            border-color: #f5a3b8;
            border-left-color: #e11d48;
            color: #881337;
        }

        .app-alert--error .app-alert__icon {
            color: #be123c;
        }

        .app-alert--warning {
            background-color: #fffbeb;
            border-color: #f5d061;
            border-left-color: #d97706;
            color: #78350f;
        }

        .app-alert--warning .app-alert__icon {
            color: #b45309;
        }

        .app-alert__icon {
            flex-shrink: 0;
            margin-top: 0.125rem;
            display: inline-flex;
        }

        .app-alert__icon svg {
            width: 20px;
            height: 20px;
        }

        .app-alert__body {
            flex: 1 1 auto;
            min-width: 0;
        }

        .app-alert__title {
            font-weight: 600;
            font-size: 0.9375rem;
            margin-bottom: 0.125rem;
        }

        .app-alert__text {
            margin: 0;
        }

        .app-alert__list {
            padding-left: 1.25rem;
        }

        .app-alert__list li + li {
            margin-top: 0.25rem;
        }

        .app-alert__link {
            display: inline-flex;
            align-items: center;
            font-weight: 600;
            color: inherit;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .app-alert__link:hover {
            color: inherit;
            opacity: 0.85;
        }

        .app-alert__close {
            flex-shrink: 0;
            background: transparent;
            border: 0;
            color: inherit;
            width: 36px;
            height: 36px;
            margin: -0.375rem -0.375rem -0.375rem 0;
            border-radius: 0.375rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0.75;
            transition: background-color 150ms ease, opacity 150ms ease;
        }

        .app-alert__close:hover {
            opacity: 1;
            background-color: rgba(15, 23, 42, 0.08);
        }

        .app-alert__close:focus-visible,
        .app-alert__link:focus-visible,
        .btn:focus-visible,
        .form-control:focus-visible,
        a:focus-visible {
            outline: 2px solid #4338ca;
            outline-offset: 2px;
        }

        .app-alert__close svg {
            width: 18px;
            height: 18px;
        }

        /* Floating Toast (SweetAlert2) */
        .swal2-container.app-toast-container {
            padding: 1rem;
            z-index: 1090;
        }

        .swal2-popup.app-toast-popup {
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #e2e8f0;
            border-left-width: 4px;
            border-radius: 0.5rem;
            padding: 0.875rem 1rem;
            box-shadow: 0 10px 25px -5px rgba(6, 12, 23, 0.12), 0 4px 10px -4px rgba(6, 12, 23, 0.06);
            width: min(390px, calc(100vw - 2rem));
        }

        .swal2-popup.app-toast-popup--success {
            border-left-color: #05a34a;
        }

        .swal2-popup.app-toast-popup--error {
            border-left-color: #e11d48;
        }

        .swal2-popup.app-toast-popup--warning {
            border-left-color: #d97706;
        }

        .swal2-popup.app-toast-popup .swal2-title {
            color: #0f172a;
            font-size: 0.9375rem;
            font-weight: 600;
            line-height: 1.35;
            margin: 0 0 0.15rem 0;
        }

        .swal2-popup.app-toast-popup .swal2-html-container {
            color: #334155;
            font-size: 0.84rem;
            line-height: 1.45;
            margin: 0;
        }

        .swal2-popup.app-toast-popup .swal2-close {
            color: #475569;
            font-size: 1.35rem;
            width: 32px;
            height: 32px;
            align-self: flex-start;
        }

        .swal2-popup.app-toast-popup .swal2-close:hover {
            color: #0f172a;
        }

        .swal2-popup.app-toast-popup--success .swal2-timer-progress-bar {
            background: #05a34a;
        }

        .swal2-popup.app-toast-popup--error .swal2-timer-progress-bar {
            background: #e11d48;
        }

        .swal2-popup.app-toast-popup--warning .swal2-timer-progress-bar {
            background: #d97706;
        }

        .btn:disabled,
        button:disabled {
            cursor: not-allowed;
        }

        .app-submit-btn {
            min-height: 44px;
            font-weight: 500;
        }

        @media (prefers-reduced-motion: reduce) {
            .app-alert,
            .app-alert__close,
            .swal2-popup.app-toast-popup {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>


</head>

<body class="sidebar-dark">
    <div class="main-wrapper">

        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <a href="#" class="sidebar-brand">
                    <div class="d-flex">
                        <img src="{{ asset('logo/logo1.svg') }}" alt="image" width="150">
                    </div>
                </a>
                <div class="sidebar-toggler not-active">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            <div class="sidebar-body">
                <ul class="nav">
                    <li class="nav-item nav-category">Data Product</li>
                    <li class="nav-item">
                        <a href="/product" class="nav-link">
                            <i class="link-icon" data-feather="box"></i>
                            <span class="link-title">Product</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/addProduct" class="nav-link">
                            <i class="link-icon" data-feather="inbox"></i>
                            <span class="link-title">Add Product</span>
                        </a>
                    </li>
                    <li class="nav-item nav-category">Data Customer</li>
                    <li class="nav-item">
                        <a href="/customerProduct" class="nav-link">
                            <i class="link-icon" data-feather="codesandbox"></i>
                            <span class="link-title">Semua Product Customer</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="page-wrapper">

            <!-- partial:partials/_navbar.html -->
            <nav class="navbar">
                <a href="#" class="sidebar-toggler">
                    <i data-feather="menu"></i>
                </a>
                <div class="navbar-content">
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="feather icon-lg" data-feather="user"></i>{{ Auth::user()->username }}
                            </a>
                            <div class="dropdown-menu p-0" aria-labelledby="profileDropdown">
                                <div class="d-flex flex-column align-items-center border-bottom px-5 py-3">
                                    <div class="mb-3">
                                        <i class="feather icon-sm" data-feather="user"></i>
                                    </div>
                                    <div class="text-center">
                                        <p class="tx-16 fw-bolder">test</p>
                                        <p class="tx-12 text-muted">

                                            User

                                        </p>
                                    </div>
                                </div>
                                <ul class="list-unstyled p-1">

                                    <li class="dropdown-item py-2">
                                        <a type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                            <i class="me-2 icon-md" data-feather="edit"></i>
                                            <span>Edit Profile</span>
                                        </a>

                                    </li>

                                    <li class="dropdown-item py-2">
                                        <a href="/logout" class="text-body ms-0">
                                            <i class="me-2 icon-md" data-feather="log-out"></i>
                                            <span>Log Out</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Profile
                            </h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="/update-profile" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="id" value="">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Username</label>
                                    <input type="text" class="form-control" name="username" id="exampleInputEmail1"
                                        aria-describedby="emailHelp" value="{{ Auth::user()->username }}">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputPassword1" class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control"
                                        id="exampleInputPassword1">
                                    <small><i>*Kosongkan Jika Password Tidak Diubah</i></small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save
                                    changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- partial -->

            @yield('content')

            <!-- partial:partials/_footer.html -->
            <footer
                class="footer d-flex flex-column flex-md-row align-items-center justify-content-between px-4 py-3 border-top small">
                <p class="text-muted mb-1 mb-md-0">Copyright © 2024 <a href="#" target="_blank">SecangkirCode</a>.</p>
            </footer>
            <!-- partial -->

        </div>
    </div>

    <!-- core:js -->
    <script src="{{ asset('admin-assets/vendors/core/core.js') }}"></script>
    <!-- endinject -->

    <!-- Plugin js for this page -->
    <script src="{{ asset('admin-assets/vendors/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('admin-assets/vendors/apexcharts/apexcharts.min.js') }}"></script>

    <script src="{{ asset('admin-assets/vendors/datatables.net/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('admin-assets/vendors/datatables.net-bs5/dataTables.bootstrap5.js') }}"></script>

    <!-- End plugin js for this page -->

    <!-- inject:js -->
    <script src="{{ asset('admin-assets/vendors/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/template.js') }}"></script>
    <!-- endinject -->

    <!-- Custom js for this page -->
    <script src="{{ asset('admin-assets/js/dashboard-light.js') }}"></script>
    <script src="{{ asset('admin-assets/js/data-table.js') }}"></script>

    <!-- End custom js for this page -->

    <!-- Plugin js for this page -->
    <script src="{{ asset('admin-assets/vendors/select2/select2.min.js') }}"></script>
    <!-- End plugin js for this page -->


    <!-- Custom js for this page -->
    <script src="{{ asset('admin-assets/js/select2.js') }}"></script>
    <script src="{{ asset('admin-assets/vendors/sweetalert2/sweetalert2.min.js') }}"></script>

    <script>
        window.AppFeedback = (function () {
            function showToast(type, title, text) {
                if (typeof Swal === 'undefined') {
                    return;
                }

                var variant = (type === 'success' || type === 'warning' || type === 'error') ? type : 'info';
                var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                var Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    showCloseButton: true,
                    timer: variant === 'error' ? 6000 : 4500,
                    timerProgressBar: true,
                    customClass: {
                        container: 'app-toast-container',
                        popup: 'app-toast-popup app-toast-popup--' + variant
                    },
                    showClass: prefersReducedMotion ? { popup: '' } : undefined,
                    hideClass: prefersReducedMotion ? { popup: '' } : undefined,
                    didOpen: function (toast) {
                        toast.addEventListener('mouseenter', Swal.stopTimer);
                        toast.addEventListener('mouseleave', Swal.resumeTimer);
                    }
                });

                Toast.fire({
                    icon: variant,
                    title: title,
                    text: text
                });
            }

            document.addEventListener('click', function (event) {
                var closeBtn = event.target.closest('[data-alert-close]');
                if (!closeBtn) {
                    return;
                }
                var alertBox = closeBtn.closest('.app-alert');
                if (alertBox) {
                    alertBox.remove();
                }
            });

            return {
                showToast: showToast
            };
        })();

        document.addEventListener('DOMContentLoaded', function () {
            @if (session('success'))
                window.AppFeedback.showToast('success', 'Berhasil', @json(session('success')));
            @elseif (session('warning'))
                window.AppFeedback.showToast('warning', 'Sebagian Data Dilewati', @json(session('warning')));
            @elseif (session('error'))
                window.AppFeedback.showToast('error', 'Gagal', @json(session('error')));
            @elseif ($errors->any())
                @php
                    $allErrors = $errors->all();
                    $toastErrorText = $allErrors[0];
                    if (count($allErrors) > 1) {
                        $toastErrorText .= ' (+' . (count($allErrors) - 1) . ' kesalahan lainnya, lihat detail di halaman)';
                    }
                @endphp
                window.AppFeedback.showToast('error', 'Validasi Gagal', @json($toastErrorText));
            @endif
        });
    </script>

    @stack('scripts')

    {{-- @yield('script') --}}

    <script>
        $('.select2add').select2({
            placeholder: 'Select an option',
            dropdownParent: $('#addBarang')
        });
    </script>
    <script>
        $('.select3add').select2({
            placeholder: 'Select an option',
            dropdownParent: $('#addMasterBarang')
        });
    </script>
    <script>
        $('.select4add').select2({
            placeholder: 'Select an option',
            dropdownParent: $('#addBarangRusak')
        });
    </script>

    {{-- <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <script>
        function onScanSuccess(decodedText, decodedResult) {
            $('#result').val(decodedText);
            let id = decodedText;
            html5QrcodeScanner.clear().then(_ => {
                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "{{ route('validasi') }}",
                    type: 'POST',
                    data: {
                        _methode: "POST",
                        _token: CSRF_TOKEN,
                        qr_code: id
                    },
                });
            }).catch(error => {
                alert('Something went wrong');
            });
        }
    
        function onScanFailure(error) {
            // Handle scan failure, usually better to ignore and keep scanning.
            console.warn(`Code scan error = ${error}`);
        }
    
        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader",
            { fps: 10, qrbox: { width: 250, height: 250 } },
            false,
            { // Konfigurasi untuk barcode
                readers: [{
                    format: "ean_reader",
                    config: {}
                }]
            }
        );
    
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    
        // Fungsi untuk mendengarkan input dari scanner fisik
        $(document).on('keydown', function(event) {
            if (event.which == 13) { // Tombol Enter
                // Dapatkan data yang dipindai dari perangkat keras pemindai
                let scannedData = event.target.value;
                onScanSuccess(scannedData, null);
            }
        });
    </script> --}}

</body>


</html>
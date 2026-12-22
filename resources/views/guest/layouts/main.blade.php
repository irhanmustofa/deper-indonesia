<!doctype html>
<html class=no-js lang=en>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<head>
    <meta charset=utf-8>
    <meta http-equiv=x-ua-compatible content="ie=edge">
    <meta name=viewport content="width=device-width,initial-scale=1,shrink-to-fit=no">
    <title>@yield('title')</title>
    <link rel=stylesheet href="{{ asset('guest-assets/css/vendor.css') }}">
    <link rel=stylesheet href="{{ asset('guest-assets/css/style.css') }}">
    <link rel=stylesheet href="{{ asset('guest-assets/fonts/font-awesome/css/font-awesome.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
        integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body data-spy="scroll" data-target="#header-navbar" data-offset="140">
    <div id=page-start-anchor></div>
    <section class="header header-fixed-xl" style="box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);">
        <div class="header-top-line bg-primary">
            <div class=container>
                <div class="row">
                    <nav class="navbar navbar-expand navbar-dark navbar-short justify-content-between w-100">
                        <ul class=navbar-nav>
                            <li class="nav-item dropdown dropdown-flat dropdown-flat-primary">
                                <img src="{{ asset('logo/logo1.svg') }}" alt="image" width="150">
                            </li>
                        </ul><span class="navbar-text text-uppercase d-flex align-items-center"><span
                                class="text-white-70 mr-1">Phone:</span> <span
                                class="text-white mr-1">0851-5946-3766</span> <i
                                class="material-icons fs-1">phone</i></span>
                    </nav>
                </div>
            </div>
        </div>
        <div class="header-main bg-white">
            <div class=container>
                <div class=row>
                    <nav class="navbar navbar-expand-lg navbar-light w-100" id=header-navbar><a
                            class="navbar-brand font-weight-bold" href="#">KLAIM SERTIFIKAT PRODUK</a> <button
                            class=navbar-toggler type=button data-toggle=collapse data-target=#navbarSupportedContent
                            aria-controls=navbarSupportedContent aria-expanded=false
                            aria-label="Toggle navigation"><span class=navbar-toggler-icon></span></button>
                        <div class="collapse navbar-collapse" id=navbarSupportedContent>

                            <div class="navbar-nav ml-auto">
                                <h3 style="padding: 2.25rem 0;font-weight: bold;">VALIDASI PRODUK</h3>
                            </div>
                            {{-- <div class=navbar-spacer></div><a class="btn btn-outline-primary text-nowrap"
                                href=#contacts data-toggle=smooth-scroll target=_blank>Back Home</a> --}}
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    @yield('content')
    <script src="{{ asset('guest-assets/js/vendor.js') }}"></script>
    <script src="{{ asset('guest-assets/js/polyfills.js') }}"></script>
    <script src="{{ asset('guest-assets/js/app.js') }}"></script>
</body>

</html>
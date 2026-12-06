<!DOCTYPE html>
<html lang="id">
<!--<< Header Area >>-->

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Jajanin">
    <meta name="description" content="Sistem Pesan Antar Makanan">
    <!-- ======== Page title ============ -->
    <title>@yield('title', 'Jajanin')</title>
    <!--<< Favcion >>-->
    <link rel="shortcut icon" href="{{ asset('landing/assets/img/logo/favicon.png') }}">
    <!--<< Bootstrap min.css >>-->
    <link rel="stylesheet" href="{{ asset('landing/assets/css/bootstrap.min.css') }}">
    <!--<< All Min Css >>-->
    <link rel="stylesheet" href="{{ asset('landing/assets/css/all.min.css') }}">
    <!--<< Animate.css >>-->
    <link rel="stylesheet" href="{{ asset('landing/assets/css/animate.css') }}">
    <!--<< Magnific Popup.css >>-->
    <link rel="stylesheet" href="{{ asset('landing/assets/css/magnific-popup.css') }}">
    <!--<< MeanMenu.css >>-->
    <link rel="stylesheet" href="{{ asset('landing/assets/css/meanmenu.css') }}">
    <!--<< Swiper Bundle.css >>-->
    <link rel="stylesheet" href="{{ asset('landing/assets/css/swiper-bundle.min.css') }}">
    <!--<< Nice Select.css >>-->
    <link rel="stylesheet" href="{{ asset('landing/assets/css/nice-select.css') }}">
    <!--<< Expose Font.css >>-->
    <link rel="stylesheet" href="{{ asset('landing/assets/css/expose.css') }}">
    <!--<< Main.css >>-->
    <link rel="stylesheet" href="{{ asset('landing/assets/css/main.css') }}">
</head>

<body class="body-bg">

    <!-- Back To Top start -->
    <!-- <button id="back-top" class="back-to-top">
            <i class="fa-regular fa-arrow-up"></i>
        </button> -->

    <!-- Preloader Start -->
    <div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner">
            </div>
            <div class="txt-loading">
                <span data-text-preloader="J" class="letters-loading">
                    J
                </span>
                <span data-text-preloader="A" class="letters-loading">
                    A
                </span>
                <span data-text-preloader="J" class="letters-loading">
                    J
                </span>
                <span data-text-preloader="A" class="letters-loading">
                    A
                </span>
                <span data-text-preloader="N" class="letters-loading">
                    N
                </span>
                <span data-text-preloader="I" class="letters-loading">
                    I
                </span>
                <span data-text-preloader="N" class="letters-loading">
                    N
                </span>
            </div>
            <p class="text-center">Memuat</p>
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Offcanvas Area Start -->
    <div class="fix-area">
        <div class="offcanvas__info">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top mb-4 d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('landing/assets/img/logo/logo-white.png') }}" alt="Logo Jajanin">
                            </a>
                        </div>
                        <div class="offcanvas__close">
                            <button>
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mobile-menu fix mb-3"></div>
                    <div class="offcanvas__contact">
                        <div class="mb-4 d-xl-block d-none">
                            <h4 class="mb-2">Demo</h4>
                            <a href="{{ route('home') }}" class="w-75 d-center">
                                <img src="{{ asset('landing/assets/img/hero/home1.jpg') }}" alt="Gambar Jajanin" class="w-100">
                            </a>
                        </div>
                        <h4>Info Kontak</h4>
                        <ul>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon">
                                    <i class="fal fa-map-marker-alt"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank" href="#">Jl. Pandanaran No. 45, Semarang, Jawa Tengah 50134</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="mailto:halo@jajanin.com"><span
                                            class="mailto:info@example.com">halo@jajanin.com</span></a>
                                    <a href="mailto:halo@jajanin.com"><span
                                            class="mailto:info@example.com">cs@jajanin.com</span></a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-clock"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank" href="#">Senin-Sabtu, 09.00 - 21.00</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="far fa-phone"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="tel:+628123456789" class="d-block">+62 812 3456 7890</a>
                                    <a href="tel:+628123456789">+62 857 1234 5678</a>
                                </div>
                            </li>
                        </ul>
                        <div class="header-button mt-4">
                            <a href="{{ route('contact') }}"
                                class="theme-btn d-inline-flex text-white justify-content-center align-items-center gap-xxl-2 gap-2 fs-16 rounded-1 fw-500 black-clr overflow-hidden">
                                 Mulai Sekarang

                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="social-icon d-flex align-items-center">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas__overlay"></div>

    <!-- Header Section Start -->
    <header id="header-sticky" class="header-1 position-relative header-style-inner">
        <div class="container">
            <div class="mega-menu-wrapper white-variation">
                <div class="header-main">
                    <div class="header-left">
                        <div class="logo">
                            <a href="{{ route('home') }}" class="header-logo">
                                <img src="{{ asset('landing/assets/img/logo/logo-white.png') }}" alt="Logo Jajanin">
                            </a>
                        </div>
                    </div>
                    <div class="mean__menu-wrapper">
                        <div class="main-menu">
                            <nav id="mobile-menu">
                                <ul>
                                    <li class="has-dropdown droop active menu-thumb">
                                        <a href="{{ route('home') }}">
                                            Beranda
                                            <i class="fas fa-angle-down"></i>
                                        </a>
                                        <ul class="submenu has-homemenu">
                                            <li>
                                                <div class="homemenu-items">
                                                    <div class="homemenu menu-inside-style">
                                                        <a href="{{ route('home') }}" class="homemenu-thumb d-xl-block d-none">
                                                            <img src="{{ asset('landing/assets/img/hero/home1.jpg') }}" alt="Gambar Jajanin"
                                                                class="w-100">
                                                        </a>
                                                        <a href="{{ route('home') }}"
                                                            class="menu-inside fw-semibold text-black text-capitalize d-xl-none d-block">
                                                            Beranda
                                                        </a>
                                                    </div>
                                                    <div class="homemenu menu-inside-style">
                                                        <a href="#"
                                                            class="homemenu-thumb mb-15 d-xl-block d-none">
                                                            <img src="{{ asset('landing/assets/img/hero/home2.jpg') }}" alt="Gambar Jajanin"
                                                                class="w-100">
                                                        </a>
                                                        <a href="#"
                                                            class="menu-inside fw-semibold text-black text-capitalize d-xl-none d-block">
                                                            Beranda 02
                                                        </a>
                                                    </div>
                                                    <div class="homemenu menu-inside-style">
                                                        <a href="#"
                                                            class="homemenu-thumb mb-15 d-xl-block d-none">
                                                            <img src="{{ asset('landing/assets/img/hero/home3.jpg') }}" alt="Gambar Jajanin"
                                                                class="w-100">
                                                        </a>
                                                        <a href="#"
                                                            class="menu-inside fw-semibold text-black text-capitalize d-xl-none d-block">
                                                            Beranda 03
                                                        </a>
                                                    </div>
                                                    <div class="homemenu menu-inside-style">
                                                        <a href="#"
                                                            class="homemenu-thumb mb-15 d-xl-block d-none">
                                                            <img src="{{ asset('landing/assets/img/hero/home4.jpg') }}" alt="Gambar Jajanin"
                                                                class="w-100">
                                                        </a>
                                                        <a href="#"
                                                            class="menu-inside fw-semibold text-black text-capitalize d-xl-none d-block">
                                                            Beranda 04
                                                        </a>
                                                    </div>
                                                    <div class="homemenu menu-inside-style">
                                                        <a href="#"
                                                            class="homemenu-thumb mb-15 d-xl-block d-none">
                                                            <img src="{{ asset('landing/assets/img/hero/home5.jpg') }}" alt="Gambar Jajanin"
                                                                class="w-100">
                                                        </a>
                                                        <a href="#"
                                                            class="menu-inside fw-semibold text-black text-capitalize d-xl-none d-block">
                                                            Beranda 05
                                                        </a>
                                                    </div>
                                                    <div class="homemenu blar-comming d-xl-block d-none">
                                                        <a href="#"
                                                            class="homemenu-thumb active mb-15 d-xl-block d-none">
                                                            <img src="{{ asset('landing/assets/img/hero/home5.jpg') }}" alt="Gambar Jajanin"
                                                                class="w-100">
                                                        </a>
                                                        <a href="#"
                                                            class="menu-inside fw-semibold text-black text-capitalize d-xl-none d-block">
                                                            Segera Hadir
                                                        </a>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="{{ route('menu.index') }}">
                                            Menu
                                            <i class="fas fa-angle-down"></i>
                                        </a>
                                        <ul class="submenu">
                                            <li><a href="{{ route('menu.index') }}">Menu Makanan</a></li>
                                            <li><a href="{{ route('menu.index') }}">Daftar Menu</a></li>
                                            <li><a href="{{ route('toko.index') }}">Daftar Restoran</a></li>
                                            <li><a href="{{ route('menu.index') }}">Kategori Menu</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="{{ route('toko.index') }}">
                                            Toko
                                            <i class="fas fa-angle-down"></i>
                                        </a>
                                        <ul class="submenu">
                                            <li><a href="{{ route('toko.index') }}">Toko</a></li>
                                            <li><a href="#">Detail Toko</a></li>
                                            <li><a href="{{ route('keranjang.index') }}">Keranjang</a></li>
                                            <li><a href="{{ route('checkout.index') }}">Pembayaran</a></li>
                                            <li><a href="{{ route('pesanan.index') }}">Lacak Pesanan</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="#">
                                            Artikel
                                            <i class="fas fa-angle-down"></i>
                                        </a>
                                        <ul class="submenu">
                                            <li><a href="#">Artikel Standar</a></li>
                                            <li><a href="#">Detail Artikel</a></li>
                                        </ul>
                                    </li>
                                    <li class="has-dropdown">
                                        <a href="#0">
                                            Halaman
                                            <i class="fas fa-angle-down"></i>
                                        </a>
                                        <ul class="submenu">
                                            <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                                            <li><a href="{{ route('faqs') }}">Tanya Jawab</a></li>
                                            <li><a href="#">Tim</a></li>
                                            <li><a href="#">Detail Tim</a></li>
                                            <li><a href="{{ route('toko.index') }}">Daftar Restoran</a></li>
                                            <li><a href="#">Detail Restoran 01</a></li>
                                            <li><a href="#">Detail Restoran 02</a></li>
                                            <li><a href="{{ route('contact') }}">Kontak</a></li>
                                            <li><a href="#">404</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="{{ route('contact') }}">Kontak</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="header-right d-xl-none d-flex justify-content-end align-items-center gap-sm-3 gap-2">
                        <button type="button" class="tolly-icon d-lg-none rounded-pill w-36px h-36px position-relative" onclick="window.location.href='{{ route('keranjang.index') }}'">
                            <img src="{{ asset('landing/assets/img/icons/tolly-theme.png') }}" alt="Ikon keranjang">
                            <span class="count-quan d-center count-quan-black text-white">{{ count(session('cart', [])) }}</span>
                        </button>
                        @guest
                        <a href="{{ route('login') }}"
                            class="rounded-pill d-center gap-2 fw-bold theme-clr login-white fs-14 h-36px w-36px px-1">
                            <i class="fa-regular fa-user"></i>
                        </a>
                        @else
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="rounded-pill d-center gap-2 fw-bold theme-clr login-white fs-14 h-36px w-36px px-1">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </a>
                        @endguest
                        <div class="header__hamburger d-lg-none d-block my-auto">
                            <div
                                class="sidebar__toggle black-bg d-flex align-items-center justify-content-center w-40px h-40px rounded-circle sidebar__toggle fs-20 text-white">
                                <i class="fa-solid fa-bars"></i>
                            </div>
                        </div>
                    </div>
                    <div class="d-lg-flex d-none align-items-center gap-xxl-3 gap-3">
                        @guest
                        <a href="{{ route('login') }}"
                            class="rounded-pill d-center gap-2 fw-bold theme-clr login-white fs-14 h-40px px-4">
                            <i class="fa-regular fa-user"></i>
                            <span class="d-lg-block d-none">Masuk</span>
                        </a>
                        @else
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="rounded-pill d-center gap-2 fw-bold theme-clr login-white fs-14 h-40px px-4">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span class="d-lg-block d-none">Keluar</span>
                        </a>
                        @endguest
                        <button type="button" class="tolly-icon border w-40px h-40px rounded-circle position-relative" onclick="window.location.href='{{ route('keranjang.index') }}'">
                            <img width="21" src="{{ asset('landing/assets/img/icons/tolly-theme.png') }}" alt="Ikon keranjang">
                            <span class="count-quan d-center count-quan-black text-white">{{ count(session('cart', [])) }}</span>
                        </button>
                        <button type="button"
                            class="destop-bars black-bg w-40px h-40px rounded-circle d-xl-none d-flex align-items-center justify-content-center sidebar__toggle fs-20 text-white">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <div class="language-area d-lg-flex align-items-center gap-1">
                            <img width="19" height="19" src="{{ asset('landing/assets/img/icons/glob.png') }}" alt="Gambar Jajanin" class="globe">
                            <select name="languate" class="w-100">
                                <option value="all" disabled>Semua</option>
                                <option value="1">
                                    Indonesia
                                </option>
                                <option value="1">
                                    Inggris
                                </option>
                                <option value="1">
                                    Spanyol
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @auth
    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
    @endauth

    @if (session('success') || session('error') || (isset($errors) && $errors->any()))
    <div class="container mb-3">
        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if (isset($errors) && $errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
    @endif

    @yield('content')

    <!-- Footer section start -->
    <footer class="footer-section position-relative fix black-bg z-1">
        <img src="{{ asset('landing/assets/img/inner/footer-shape-filter.png') }}" alt="Gambar Jajanin"
            class="position-absolute start-0 top-0 mt-5 pt-5 float-bob-y z-n1 d-lg-block d-none opacity-25">
        <img src="{{ asset('landing/assets/img/home-4/footer4-right.png') }}" alt="Gambar Jajanin"
            class="position-absolute end-0 top-0 pt-100 mt-40 mx-5 float-bob-y z-n1 opacity-25">
        <div class="container">
            <div class="footer-widget-wrapper pb-80">
                <div class="d-flex align-items-center justify-content-between gap-3 pb-100">
                    <img src="{{ asset('landing/assets/img/home-4/f-lin-dot.png') }}" alt="Gambar Jajanin" class="w-100 d-xl-block d-none">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('landing/assets/img/logo/logo-white.png') }}" alt="Gambar Jajanin">
                    </a>
                    <img src="{{ asset('landing/assets/img/home-4/f-lin-dot.png') }}" alt="Gambar Jajanin" class="w-100 d-xl-block d-none">
                </div>
                <div class="row g-4">
                    <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".3s">
                        <div class="single-footer-widget py-0">
                            <h5 class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                                 Bantuan

                            </h5>
                            <ul class="important-link d-grid gap-sm-2 gap-1">
                                <li>
                                    <a href="{{ route('faqs') }}" class="text-white opacity-75 fw-light link-effect">Tanya Jawab</a>
                                </li>
                                <li>
                                    <a href="#"
                                        class="text-white opacity-75 fw-light link-effect">Pengiriman</a>
                                </li>
                                <li>
                                    <a href="{{ route('contact') }}"
                                        class="text-white opacity-75 fw-light link-effect">Kontak</a>
                                </li>
                                <li>
                                    <a href="#"
                                        class="text-white opacity-75 fw-light link-effect">Lokasi
                                        Toko</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".4s">
                        <div class="single-footer-widget py-0">
                            <h5 class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                                 Tentang Kami

                            </h5>
                            <ul class="important-link d-grid gap-sm-2 gap-1">
                                <li>
                                    <a href="{{ route('about') }}" class="text-white opacity-75 fw-light link-effect">Cerita
                                        Kami</a>
                                </li>
                                <li>
                                    <a href="#"
                                        class="text-white opacity-75 fw-light link-effect">Karir</a>
                                </li>
                                <li>
                                    <a href="{{ route('contact') }}"
                                        class="text-white opacity-75 fw-light link-effect">Mitra Toko</a>
                                </li>
                                 <li>
                                     <a href="#" class="text-white opacity-75 fw-light link-effect">Blog</a>

                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".5s">
                        <div class="single-footer-widget py-0">
                            <h5 class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                                 Alamat

                            </h5>
                            <div class="footer-content">
                                <p class="fs-16 white-clr opacity-75 mb-xl-3 mb-2">
                                     Jl. Pandanaran No. 45, Semarang,
                                     Jawa Tengah 50134 Indonesia

                                </p>
                                 <h5 class="text-white mb-lg-3 mb-2">+62 812 3456 7890</h5>
                                 <p class="fs-16 white-clr opacity-75">halo@jajanin.com</p>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".7s">
                        <div class="single-footer-widget py-0">
                            <h5 class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                                 HUBUNGI KAMI

                            </h5>
                            <p class="fs-16 white-clr opacity-75 mb-xl-3 mb-2">
                                 Kami suka suasana hangat dan aroma masakan rumahan. Pesanan Anda disiapkan segar

                            </p>
                            <form action="#0" class="d-flex form-outline">
                                 <input type="text" placeholder="Alamat email">

                                <button type="button" class="btn p-0 border-0"><img
                                        src="{{ asset('landing/assets/img/icons/arrow-right-long.png') }}" alt="Ikon kirim"></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div
                    class="d-flex align-items-center justify-content-sm-between justify-content-center flex-wrap gap-2 fs-16 text-center">
                    <p class="fs-16 text4-clr">Copyright &copy; 2026 <a href="{{ route('home') }}" class="theme-clr">Jajanin</a>
                         Seluruh hak
                         cipta dilindungi</p>

                    <div class="d-flex align-items-center flex-wrap gap-lg-4 gap-sm-3 gap-2">
                        <a href="{{ route('contact') }}" class="fs-16 text3-clr link-effect heading-font-afasad">Kebijakan
                            Privasi</a>
                        <a href="{{ route('contact') }}" class="fs-16 text3-clr link-effect heading-font-afasad">Syarat &
                            Ketentuan</a>

                    </div>
                </div>
            </div>
        </div>
    </footer>


    <div class="search-wrap">
        <div class="search-inner">
            <i class="fas fa-times search-close open" id="search-close"></i>
            <div class="search-cell">
                <form method="get" action="{{ route('menu.index') }}">
                    <div class="search-field-holder">
                        <input type="search" class="main-search-input" placeholder="Cari..." name="q" value="{{ old('q', $q ?? '') }}">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--<< All JS Plugins >>-->
    <script src="{{ asset('landing/assets/js/jquery-3.7.1.min.js') }}"></script>
    <!--<< Viewport Js >>-->
    <script src="{{ asset('landing/assets/js/viewport.jquery.js') }}"></script>
    <!--<< Bootstrap Js >>-->
    <script src="{{ asset('landing/assets/js/bootstrap.bundle.min.js') }}"></script>
    <!--<< Nice Select Js >>-->
    <script src="{{ asset('landing/assets/js/jquery.nice-select.min.js') }}"></script>
    <!--<< Waypoints Js >>-->
    <script src="{{ asset('landing/assets/js/jquery.waypoints.js') }}"></script>
    <!--<< Counterup Js >>-->
    <script src="{{ asset('landing/assets/js/jquery.counterup.min.js') }}"></script>
    <!--<< Swiper Slider Js >>-->
    <script src="{{ asset('landing/assets/js/swiper-bundle.min.js') }}"></script>
    <!--<< MeanMenu Js >>-->
    <script src="{{ asset('landing/assets/js/jquery.meanmenu.min.js') }}"></script>
    <!--<< Magnific Popup Js >>-->
    <script src="{{ asset('landing/assets/js/jquery.magnific-popup.min.js') }}"></script>
    <!--<< Wow Animation Js >>-->
    <script src="{{ asset('landing/assets/js/wow.min.js') }}"></script>
    <!--<< Main.js >>-->
    <script src="{{ asset('landing/assets/js/main.js') }}"></script>


    @stack('scripts')
</body>

</html>
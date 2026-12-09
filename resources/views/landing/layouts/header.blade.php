    <!---- Menu Style 01 -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu_btn" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header border-bottom">
            <div class="offcanvas-title" id="offcanvasExampleLabel">
                <img src="{{ asset('landing/assets/img/logo/log-black.png') }}" alt="img">
            </div>
            <button type="button" class="w-32px h-32px rounded d-center theme-bg text-white" data-bs-dismiss="offcanvas"
                aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="offcanvas-body">
            <div class="px-3">
                <ul class="menu-style-offcanvas d-flex flex-column gap-3">
                    <li class="has-toggle menu-thumb">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Beranda
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu has-homemenu">
                            <li>
                                <div class="homemenu-items px-4 pt-2 d-flex flex-column gap-1">
                                    <div class="homemenu">
                                        <a href="{{ route('home') }}"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Beranda
                                        </a>
                                    </div>
                                    <div class="homemenu">
                                        <a href="#"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Beranda 02
                                        </a>
                                    </div>
                                    <div class="homemenu">
                                        <a href="#"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Beranda 03
                                        </a>
                                    </div>
                                    <div class="homemenu">
                                        <a href="#"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Beranda 04
                                        </a>
                                    </div>
                                    <div class="homemenu">
                                        <a href="#"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Beranda 05
                                        </a>
                                    </div>
                                    <div class="homemenu blar-comming">
                                        <a href="#"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Segera Hadir
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li class="has-toggle">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Menu
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu px-4 pt-2">
                            <li><a href="#menu-populer">Menu Makanan</a></li>
                            <li><a href="#menu-populer">Daftar Menu</a></li>
                            <li><a href="#restoran-populer">Daftar Restoran</a></li>
                            <li><a href="#menu-populer">Kategori Menu</a></li>
                        </ul>
                    </li>
                    <li class="has-toggle">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Toko
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu px-4 pt-2">
                            <li><a href="{{ route('toko.index') }}">Toko</a></li>
                            <li><a href="#">Detail Toko</a></li>
                            <li><a href="{{ route('keranjang.index') }}">Keranjang</a></li>
                            <li><a href="#">Pembayaran</a></li>
                            <li><a href="#">Lacak Pesanan</a></li>
                        </ul>
                    </li>
                    <li class="has-toggle">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Artikel
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu px-4 pt-2">
                            <li><a href="#">Artikel Standar</a></li>
                            <li><a href="#">Detail Artikel</a></li>
                        </ul>
                    </li>
                    <li class="has-toggle">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Halaman
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu px-4 pt-2">
                            <li><a href="#">Tentang Kami</a></li>
                            <li><a href="#">Tanya Jawab</a></li>
                            <li><a href="#">Tim</a></li>
                            <li><a href="#">Detail Tim</a></li>
                            <li><a href="#restoran-populer">Daftar Restoran</a></li>
                            <li><a href="#">Detail Restoran 01</a></li>
                            <li><a href="#">Detail Restoran 02</a></li>
                            <li><a href="#">Kontak</a></li>
                            <li><a href="#">404</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="offcanvas__contact mt-4">
                    <h4 class="mb-2">Info Kontak</h4>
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
                                <a href="mailto:cs@jajanin.com"><span
                                        class="mailto:info@example.com">cs@jajanin.com</span></a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-clock"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="#">Setiap hari, 08.00 - 22.00</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="far fa-phone"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="tel:+628123456789" class="d-block">+62 812 3456 7890</a>
                                <a href="tel:+6285712345678">+62 857 1234 5678</a>
                            </div>
                        </li>
                    </ul>
                    <div class="header-button mt-4">
                        <a href="#menu-populer"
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
    <!---- Menu Style 01 End -->

    <!-- Header Section Start -->
    <header id="header-sticky" class="header-1 white-variation">
        <div class="container">
            <div class="mega-menu-wrapper">
                <div class="header-main">
                    <div class="d-flex align-items-center gap-3">
                        <button type="button"
                            class="destop-bars  w-40px h-40px border-white rounded-circle d-center text-white fs-20"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu_btn">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <a href="tel:+6281234567890" class="d-sm-flex d-none align-items-center gap-lg-2 gap-1 text-white">
                            <i class="fa-solid fa-phone"></i>
                            <span class="">
                                <span class="fs-10 body-font lh-1 fw-semibold text-white d-block">Nomor Hotline:</span>
                                <span class="fs-15 body-font fw-semibold text-white d-block">+62 812 3456 7890</span>
                            </span>
                        </a>
                    </div>
                    <div class="header-left">
                        <a href="{{ route('keranjang.index') }}"
                            class="d-lg-none d-flex tolly-icon-hover  tolly-icon position-relative w-40px h-40px border-white rounded-circle d-center">
                            <img width="20" src="{{ asset('landing/assets/img/icons/tolly.png') }}" alt="tolly-icon">
                            <span class="count-quan d-center count-quan-black text-white">{{ count(session('cart', [])) }}</span>
                        </a>
                        <div class="logo">
                            <a href="{{ route('home') }}" class="header-logo">
                                <img src="{{ asset('landing/assets/img/logo/logo-white.png') }}" alt="logo-img">
                            </a>
                        </div>
                    </div>
                    <div class="d-lg-flex d-none align-items-center gap-3">
                        <a href="{{ route('keranjang.index') }}"
                            class="tolly-icon tolly-icon-hover position-relative w-40px h-40px border-white rounded-circle d-center">
                            <img width="20" src="{{ asset('landing/assets/img/icons/tolly.png') }}" alt="tolly-icon">
                            <span class="count-quan d-center count-quan-black text-white">{{ count(session('cart', [])) }}</span>
                        </a>
                        @guest
                        <a href="{{ route('login') }}"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-4">
                            <i class="fa-regular fa-user"></i>
                            Masuk
                        </a>
                        @else
                        <a href="{{ route('pesanan.index') }}"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-4">
                            <i class="fa-solid fa-receipt"></i>
                            Pesanan
                        </a>
                        <a href="{{ route('profil.edit') }}"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-4">
                            <i class="fa-regular fa-user"></i>
                            Profil
                        </a>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-4">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Keluar
                        </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </header>

    @auth
    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
    @endauth

<!DOCTYPE html>
<html lang="en">
<!--<< Header Area >>-->

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="authorNmaeHere">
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
            <p class="text-center">Loading</p>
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

    <!---- Menu Style 01 -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu_btn" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header border-bottom">
            <div class="offcanvas-title" id="offcanvasExampleLabel">
                <img src="{{ asset('landing/assets/img/logo/log-black.png') }}" alt="img">
            </div>
            <button type="button" class="w-32px h-32px rounded d-center theme-bg text-white" data-bs-dismiss="offcanvas"
                aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="offcanvas-body">
            <div class="px-3">
                <ul class="menu-style-offcanvas d-flex flex-column gap-3">
                    <li class="has-toggle menu-thumb">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Home
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu has-homemenu">
                            <li>
                                <div class="homemenu-items px-4 pt-2 d-flex flex-column gap-1">
                                    <div class="homemenu">
                                        <a href="index.html"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Home
                                        </a>
                                    </div>
                                    <div class="homemenu">
                                        <a href="index-2.html"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Home 02
                                        </a>
                                    </div>
                                    <div class="homemenu">
                                        <a href="index-3.html"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Home 03
                                        </a>
                                    </div>
                                    <div class="homemenu">
                                        <a href="index-4.html"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Home 04
                                        </a>
                                    </div>
                                    <div class="homemenu">
                                        <a href="index-5.html"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Home 05
                                        </a>
                                    </div>
                                    <div class="homemenu blar-comming">
                                        <a href="error.html"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Coming Soon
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
                            <li><a href="single-food-menu.html">Single Food Menu</a></li>
                            <li><a href="list-layout.html">Menu List</a></li>
                            <li><a href="restaurant-list.html">Restaurant List</a></li>
                            <li><a href="menu-categories.html">Menu Categories</a></li>
                        </ul>
                    </li>
                    <li class="has-toggle">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Shop
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu px-4 pt-2">
                            <li><a href="shop.html">Shop</a></li>
                            <li><a href="shop-details.html">Shop Details</a></li>
                            <li><a href="cart-page.html">Cart</a></li>
                            <li><a href="checkout.html">Checkout</a></li>
                            <li><a href="order-traking.html">Order Tracking</a></li>
                        </ul>
                    </li>
                    <li class="has-toggle">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Blog
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu px-4 pt-2">
                            <li><a href="blog-standard.html">Blog Standard</a></li>
                            <li><a href="blog-details.html">Blog Details</a></li>
                        </ul>
                    </li>
                    <li class="has-toggle">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Pages
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu px-4 pt-2">
                            <li><a href="about.html">About Us</a></li>
                            <li><a href="faqs.html">Faqs</a></li>
                            <li><a href="team-details.html">Team</a></li>
                            <li><a href="team-details.html">Team Details</a></li>
                            <li><a href="restaurant-list.html">Restaurant List</a></li>
                            <li><a href="restaurant-details.html">Restaurant Details 01</a></li>
                            <li><a href="restaurant-details-2.html">Restaurant Details 02</a></li>
                            <li><a href="contact.html">Contact</a></li>
                            <li><a href="error.html">404</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="offcanvas__contact mt-4">
                    <h4 class="mb-2">Contact Info</h4>
                    <ul>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon">
                                <i class="fal fa-map-marker-alt"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="#">Strits Es/154 Maces Road 1/8 United State</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-envelope"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="mailto:info@example.com"><span
                                        class="mailto:info@example.com">info@example.com</span></a>
                                <a href="mailto:info@example.com"><span
                                        class="mailto:info@example.com">ex@example.com</span></a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-clock"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="#">Sat-friday, 02am -09pm</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="far fa-phone"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="tel:+11002345909" class="d-block">365 5552-0127</a>
                                <a href="tel:+11002345909">5421 5545 5422</a>
                            </div>
                        </li>
                    </ul>
                    <div class="header-button mt-4">
                        <a href="contact.html"
                            class="theme-btn d-inline-flex text-white justify-content-center align-items-center gap-xxl-2 gap-2 fs-16 rounded-1 fw-500 black-clr overflow-hidden">
                            Get Start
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
                        <a href="contact.html" class="d-sm-flex d-none align-items-center gap-lg-2 gap-1 text-white">
                            <i class="fa-solid fa-phone"></i>
                            <span class="">
                                <span class="fs-10 body-font lh-1 fw-semibold text-white d-block">Hotline Number:</span>
                                <span class="fs-15 body-font fw-semibold text-white d-block">+123 9888 0066</span>
                            </span>
                        </a>
                    </div>
                    <div class="header-left">
                        <a href="cart-page.html"
                            class="d-lg-none d-flex tolly-icon-hover  tolly-icon position-relative w-40px h-40px border-white rounded-circle d-center">
                            <img width="20" src="{{ asset('landing/assets/img/icons/tolly.png') }}" alt="tolly-icon">
                            <span class="count-quan d-center">02</span>
                        </a>
                        <div class="logo">
                            <a href="index.html" class="header-logo">
                                <img src="{{ asset('landing/assets/img/logo/logo-white.png') }}" alt="logo-img">
                            </a>
                        </div>
                    </div>
                    <div class="d-lg-flex d-none align-items-center gap-3">
                        <button type="button"
                            class="tolly-icon tolly-icon-hover position-relative w-40px h-40px border-white rounded-circle d-center">
                            <img width="20" src="{{ asset('landing/assets/img/icons/tolly.png') }}" alt="tolly-icon">
                            <span class="count-quan d-center">02</span>
                        </button>
                        <a href="contact.html"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-4">
                            <i class="fa-regular fa-user"></i>
                            Log In
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>


    @yield('content')

    <!-- Footer section start -->
    <footer class="footer-section fix black-bg">
        <div class="container">
            <div class="footer-widget-wrapper pt-md-0">
                <div class="row g-4">
                    <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".2s">
                        <div class="single-footer-widget pt-0 pb-0">
                            <div class="widget-head">
                                <a href="index.html">
                                    <img src="{{ asset('landing/assets/img/logo/logo-theme.png') }}" alt="logo-img">
                                </a>
                            </div>
                            <div class="footer-content">
                                <p class="fs-16 white-clr opacity-75 mb-xl-3 mb-2">
                                    1487 Rocky Horse Carre 1487Rocky
                                    Arlington, TX 16819 United
                                </p>
                                <h5 class="text-white mb-lg-3 mb-2">1800 6565 222</h5>
                                <p class="fs-16 white-clr opacity-75">info@gmail.com</p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-sm-center col-xl-2 col-lg-2 col-md-5 col-sm-6 wow fadeInUp"
                        data-wow-delay=".4s">
                        <div class="single-footer-widget pt-0 pb-0">
                            <h5 class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                                Quick Links
                            </h5>
                            <ul class="important-link d-grid gap-sm-2 gap-1">
                                <li>
                                    <a href="contact.html" class="text-white opacity-75 fw-light link-effect">How It
                                        Works</a>
                                </li>
                                <li>
                                    <a href="about.html" class="text-white opacity-75 fw-light link-effect">Get to know
                                        us</a>
                                </li>
                                <li>
                                    <a href="order-traking.html"
                                        class="text-white opacity-75 fw-light link-effect">Pricing Packages</a>
                                </li>
                                <li>
                                    <a href="contact.html" class="text-white opacity-75 fw-light link-effect">Contact
                                        Us</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="d-flex justify-content-lg-center col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp"
                        data-wow-delay=".3s">
                        <div class="single-footer-widget pt-0 pb-0">
                            <div class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                                Information
                            </div>
                            <ul class="important-link d-grid gap-sm-2 gap-1">
                                <li>
                                    <a href="contact.html" class="text-white opacity-75 fw-light link-effect">Help
                                        Center</a>
                                </li>
                                <li>
                                    <a href="about.html" class="text-white opacity-75 fw-light link-effect">Refund
                                        Condition</a>
                                </li>
                                <li>
                                    <a href="order-traking.html"
                                        class="text-white opacity-75 fw-light link-effect">Become an Affiliate</a>
                                </li>
                                <li>
                                    <a href="contact.html" class="text-white opacity-75 fw-light link-effect">Cash Back
                                        Policy</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="d-flex justify-content-sm-center col-xl-4 col-lg-4 col-md-5 col-sm-6 wow fadeInUp"
                        data-wow-delay=".5s">
                        <div class="single-footer-widget pt-0 pb-0">
                            <div class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                                Subscribe
                            </div>
                            <p class="mb-4 fs-16 white-clr opacity-75">
                                When an unknown printer took a galley of
                                type and scrambled it to make
                            </p>
                            <form action="#" class="adjust-form style1 d-flex flex-column gap-2 align-items-center">
                                <input type="text" placeholder="Type e-mail"
                                    class="w-100 fs-14 text-white bg-1F1F1F border-0 rounded-2 py-3 px-3">
                                <button type="submit" class="theme-btn w-100 theme-border d-center">
                                    Subscribe Now
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="footer-bottom d-flex align-items-center justify-content-sm-between justify-content-center flex-wrap gap-2 fs-16 text-center">
                <p class="fs-16 text4-clr">Copyright &copy; 2025 <a href="contact.html" class="theme-clr">Jajanin</a></p>
                <div class="d-flex align-items-center gap-4">
                    <a href="javascript:void(0)">
                        <i class="fa-brands fa-facebook-f fs-18 text-white"></i>
                    </a>
                    <a href="javascript:void(0)">
                        <i class="fa-brands fa-twitter fs-18 text-white"></i>
                    </a>
                    <a href="javascript:void(0)">
                        <i class="fa-brands fa-instagram fs-18 text-white"></i>
                    </a>
                    <a href="javascript:void(0)">
                        <i class="fa-brands fa-pinterest-p fs-18 text-white"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>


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
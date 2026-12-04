@extends('landing.layouts.landing-inner')

@section('title', 'Jajanin')

@section('content')


    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Tentang Kami
                </h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li>
                        <a href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        <a href="{{ route('home') }}">
                            Halaman
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        Tentang
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-1/home-shape-start.png') }}" alt="Gambar Jajanin" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/assets/img/home-1/home-shape-end.png') }}" alt="Gambar Jajanin"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- About section start -->
    <section class="about-section position-relative section-padding fix">
        <div class="container">
            <div class="about-wrapper">
                <div class="row g-xxl-5 g-4 align-items-lg-center">
                    <div class="col-lg-4 col-md-4">
                        <div class="thumb img-hover wow fadeInUp" data-wow-delay="0.2s">
                            <img src="{{ asset('landing/assets/img/inner/about-m-thumb-big.png') }}" alt="Gambar Jajanin"
                                style="border-radius: 100px 20px 20px 20px;" class="w-100">
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-8">
                        <div class="d-flex align-items-center gap-3 justify-content-between mb-40">
                            <div class="section-title-style1 section-title2 max-w-450">
                                <h6 class="heading-font-cormorant text-uppercase fw-bold text-dark mb-lg-3 mb-2">Layanan
                                    berkualitas</h6>
                                <h2 class="wow fadeInUp heading-font-cormorant mb-sm-3 fw-bolder mb-2 white-clr text-black lh-1 fw-semibold text-capitalize text-capitalize"
                                    data-wow-delay=".3s">
                                    Tentang Restoran Kami
                                </h2>
                                <p class="fs-16 body-font wow fadeInUp" data-wow-delay=".5s">Di Jajanin, resep rumahan
                                    bertemu cita rasa modern. Kami membawa bahan segar
                                    dan pelayanan hangat ke meja Anda. Dari makan harian sampai
                                    momen spesial, setiap pesanan dibuat dengan sepenuh hati.</p>
                            </div>
                            <img src="{{ asset('landing/assets/img/home-2/about1-dine.png') }}" alt="Ikon Jajanin" class="d-lg-block d-none">
                        </div>
                        <div class="row align-items-center g-lg-4 g-3">
                            <div class="col-lg-6">
                                <h4 class="fw-bolder text-dark mb-1 heading-font-cormorant">Jam Buka</h4>
                                <p class="fs-16 mb-xl-3 mb-2 body-font wow fadeInUp" data-wow-delay=".5s">Rasa rumahan
                                    dengan bahan segar
                                    dan layanan ramah setiap hari.</p>
                                <h6 class="text-dark body-font fs-16 mb-30">Senin-Jumat: 09.00 – 22.00 <br> Sabtu: 09.00 –
                                    23.00 </h6>
                                <a href="{{ route('about') }}" class="theme-btn rounded-1 theme-opacity-10 text-uppercase fs-13 ">
                                    <span class="theme-clr">Hubungi Kami</span>
                                </a>
                            </div>
                            <div class="col-sm-6">
                                <div class="thumb img-hover max-w-350 ms-auto"
                                    style="border-radius: 20px 20px 100px 20px;">
                                    <img src="{{ asset('landing/assets/img/inner/about-m-thumb-small.jpg') }}" alt="Gambar Jajanin" class="w-100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How to Order section start -->
    <div class="how-order-section z-1 section-bg2 position-relative section-padding fix">
        <div class="container">
            <div
                class="d-flex flex-md-nowrap flex-wrap align-items-center gap-xl-2 gap-3 justify-content-between order-customize-wrapper">
                <div class="max-w-300">
                    <div class="order-card_box style2 icon-effect rounded-20 position-relative">
                        <div class="icons smooth rounded-4 w-72px h-72px d-center mb-sm-4 mb-3">
                            <img src="{{ asset('landing/assets/img/icons/f-chef1.png') }}" alt="Gambar Jajanin" class="icon">
                        </div>
                        <h3 class="mb-xl-2 mb-2 heading-font-cormorant"><a href="{{ route('menu.show', 1) }}"
                                class="link-effect heading-font-cormorant fw-bolder">Koki Profesional</a></h3>
                        <p class="fs-16">Koki berpengalaman menyiapkan setiap pesanan
                            dengan cepat dan rapi.</p>
                    </div>
                </div>
                <div class="line"></div>
                <div class="max-w-300">
                    <div class="order-card_box style2 icon-effect rounded-20 position-relative">
                        <div class="icons smooth rounded-4 w-72px h-72px d-center mb-sm-4 mb-3">
                            <img src="{{ asset('landing/assets/img/icons/f-chef2.png') }}" alt="Gambar Jajanin" class="icon">
                        </div>
                        <h3 class="mb-xl-2 mb-2 heading-font-cormorant"><a href="{{ route('menu.show', 1) }}"
                                class="link-effect heading-font-cormorant fw-bolder">Makanan Lezat</a></h3>
                        <p class="fs-16">Koki berpengalaman menyiapkan setiap pesanan
                            dengan cepat dan rapi.</p>
                    </div>
                </div>
                <div class="line"></div>
                <div class="max-w-300">
                    <div class="order-card_box style2 icon-effect rounded-20 position-relative">
                        <div class="icons smooth rounded-4 w-72px h-72px d-center mb-sm-4 mb-3">
                            <img src="{{ asset('landing/assets/img/icons/f-chef3.png') }}" alt="Gambar Jajanin" class="icon">
                        </div>
                        <h3 class="mb-xl-2 mb-2 heading-font-cormorant"><a href="{{ route('menu.show', 1) }}"
                                class="link-effect heading-font-cormorant fw-bolder">Jutaan Pelanggan</a></h3>
                        <p class="fs-16">Koki berpengalaman menyiapkan setiap pesanan
                            dengan cepat dan rapi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--- Chef Section -->
    <section class="chef-section section-padding bg-cover fix"
        style="background-image: url({{ asset('landing/assets/img/home-2/chefs-bg.jpg') }});">
        <div class="container">
            <div class="section-title-style1 section-title2 mx-auto mb-40 text-center">
                <h6 class="heading-font text-uppercase fw-normal letter-spacing-1 text-white mb-lg-3 mb-2">Ahli di
                    Bidangnya</h6>
                <h2 class="wow fadeInUp heading-font mb-sm-3 fw-bolder mb-2 text-white lh-1 fw-semibold text-capitalize text-capitalize"
                    data-wow-delay=".3s">
                    Kenali Koki Andal Kami
                </h2>
                <p class="fs-16 text5-clr body-font wow fadeInUp" data-wow-delay=".5s">Tim kami menguasai resep rumahan
                    dan selalu menjaga cita rasa setiap pesanan.</p>
            </div>
            <div class="row g-xl-4 g-3">
                <div class="col-sm-6 col-lg-3">
                    <div class="chef-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                        data-wow-delay=".2s">
                        <div class="thumb d-block w-100 overflow-hidden">
                            <img src="{{ asset('landing/assets/img/home-2/chef_01.jpg') }}" alt="Gambar Jajanin" class="w-100 overflow-hidden">
                        </div>
                        <div class="content position-absolute bottom-0 z-1 bg-white rounded-2 px-lg-3 px-3 pb-lg-3 pb-3 mb-3 text-center pt-0"
                            style="width: 90%; left: 50%; transform: translateX(-50%);">
                            <div class="d-inline-flex align-items-center justify-content-center gap-2 theme-bg rounded-2 py-1 px-3 position-relative"
                                style="top: -15px;">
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
                                    <i class="fa-brands fa-linkedin fs-18 text-white"></i>
                                </a>
                                <a href="javascript:void(0)">
                                    <i class="fa-brands fa-whatsapp fs-18 text-white"></i>
                                </a>
                            </div>
                            <div>
                                <h5 class="heading-font-cormorant mb-lg-1">
                                    <a href="{{ route('about') }}"
                                        class="fw-semibold lh-1 fw-bolder heading-font-cormorant">
                                        Jenny Wilson
                                    </a>
                                </h5>
                                <span class="body-font fs-14 d-block">Kepala Koki</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="chef-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                        data-wow-delay=".4s">
                        <div class="thumb d-block w-100 overflow-hidden">
                            <img src="{{ asset('landing/assets/img/home-2/chef_02.jpg') }}" alt="Gambar Jajanin" class="w-100 overflow-hidden">
                        </div>
                        <div class="content position-absolute bottom-0 z-1 bg-white rounded-2 px-lg-3 px-3 pb-lg-3 pb-3 mb-3 text-center pt-0"
                            style="width: 90%; left: 50%; transform: translateX(-50%);">
                            <div class="d-inline-flex align-items-center justify-content-center gap-2 theme-bg rounded-2 py-1 px-3 position-relative"
                                style="top: -15px;">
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
                                    <i class="fa-brands fa-linkedin fs-18 text-white"></i>
                                </a>
                                <a href="javascript:void(0)">
                                    <i class="fa-brands fa-whatsapp fs-18 text-white"></i>
                                </a>
                            </div>
                            <div>
                                <h5 class="heading-font-cormorant mb-lg-1">
                                    <a href="{{ route('about') }}"
                                        class="fw-semibold lh-1 fw-bolder heading-font-cormorant">
                                        De Enjoy
                                    </a>
                                </h5>
                                <span class="body-font fs-14 d-block">Kepala Koki</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="chef-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                        data-wow-delay=".6s">
                        <div class="thumb d-block w-100 overflow-hidden">
                            <img src="{{ asset('landing/assets/img/home-2/chef_03.jpg') }}" alt="Gambar Jajanin" class="w-100 overflow-hidden">
                        </div>
                        <div class="content position-absolute bottom-0 z-1 bg-white rounded-2 px-lg-3 px-3 pb-lg-3 pb-3 mb-3 text-center pt-0"
                            style="width: 90%; left: 50%; transform: translateX(-50%);">
                            <div class="d-inline-flex align-items-center justify-content-center gap-2 theme-bg rounded-2 py-1 px-3 position-relative"
                                style="top: -15px;">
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
                                    <i class="fa-brands fa-linkedin fs-18 text-white"></i>
                                </a>
                                <a href="javascript:void(0)">
                                    <i class="fa-brands fa-whatsapp fs-18 text-white"></i>
                                </a>
                            </div>
                            <div>
                                <h5 class="heading-font-cormorant mb-lg-1">
                                    <a href="{{ route('about') }}"
                                        class="fw-semibold lh-1 fw-bolder heading-font-cormorant">
                                        Devid Lue
                                    </a>
                                </h5>
                                <span class="body-font fs-14 d-block">Kepala Koki</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="chef-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                        data-wow-delay=".8s">
                        <div class="thumb d-block w-100 overflow-hidden">
                            <img src="{{ asset('landing/assets/img/home-2/chef_04.jpg') }}" alt="Gambar Jajanin" class="w-100 overflow-hidden">
                        </div>
                        <div class="content position-absolute bottom-0 z-1 bg-white rounded-2 px-lg-3 px-3 pb-lg-3 pb-3 mb-3 text-center pt-0"
                            style="width: 90%; left: 50%; transform: translateX(-50%);">
                            <div class="d-inline-flex align-items-center justify-content-center gap-2 theme-bg rounded-2 py-1 px-3 position-relative"
                                style="top: -15px;">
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
                                    <i class="fa-brands fa-linkedin fs-18 text-white"></i>
                                </a>
                                <a href="javascript:void(0)">
                                    <i class="fa-brands fa-whatsapp fs-18 text-white"></i>
                                </a>
                            </div>
                            <div>
                                <h5 class="heading-font-cormorant mb-lg-1">
                                    <a href="{{ route('about') }}"
                                        class="fw-semibold lh-1 fw-bolder heading-font-cormorant">
                                        Kon Joy
                                    </a>
                                </h5>
                                <span class="body-font fs-14 d-block">Kepala Koki</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Text Slide start -->
    <section class="text-slider-section theme-bg py-3">
        <div class="sponsor-text-slide swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('landing/assets/img/home-2/text1.png') }}" alt="Gambar Jajanin">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('landing/assets/img/home-2/text-slide-flower.png') }}" alt="Gambar Jajanin">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('landing/assets/img/home-2/text2.png') }}" alt="Gambar Jajanin">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('landing/assets/img/home-2/text-slide-flower.png') }}" alt="Gambar Jajanin">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('landing/assets/img/home-2/text3.png') }}" alt="Gambar Jajanin">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('landing/assets/img/home-2/text-slide-flower.png') }}" alt="Gambar Jajanin">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('landing/assets/img/home-2/text4.png') }}" alt="Gambar Jajanin">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('landing/assets/img/home-2/text-slide-flower.png') }}" alt="Gambar Jajanin">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('landing/assets/img/home-2/text5.png') }}" alt="Gambar Jajanin">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('landing/assets/img/home-2/text-slide-flower.png') }}" alt="Gambar Jajanin">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Book Table3 section start -->
    <div class="book-table-section3 z-1 position-relative section-padding fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/inner/book-point-bg.png') }});">
        <div class="container">
            <div class="book-table-init mx-auto">
                <div class="section-title-style4 mx-auto mb-40 pb-xl-2 text-center">
                    <h5
                        class="heading-font-afasad text-uppercase fw-normal mb-xl-4 mb-sm-3 mb-3 pb-xxl-2 text-white letter-spacing-4">
                        meja Anda</h5>
                    <h2 class="wow fadeInUp heading-font-edensor fw-medium text-white fs-30 lh-1 text-uppercase"
                        data-wow-delay=".3s">
                        pesan meja
                    </h2>
                </div>
                <div class="book-table-wrap3 book-table-inner mx-auto">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 mb-xxl-4 mb-3">
                        <h4 class="text-white heading-font-edensor">Pesan meja</h4>
                        <h4 class="theme-clr heading-font-edensor">Pesan meja</h4>
                    </div>
                    <div class="row g-xl-4 g-3 justify-content-center">
                        <div class="col-sm-12">
                            <input type="text" placeholder="Nama Anda">
                        </div>
                        <div class="col-sm-6">
                            <input type="text" placeholder="Email Anda">
                        </div>
                        <div class="col-sm-6">
                            <select name="book">
                                <option value="1">
                                    1 Orang
                                </option>
                                <option value="2">
                                    2 Orang
                                </option>
                                <option value="3">
                                    3 Orang
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <select name="book">
                                <option value="1">
                                    dd/mm/yyyy
                                </option>
                                <option value="2">
                                    dd/mm/yyyy
                                </option>
                                <option value="3">
                                    dd/mm/yyyy
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <select name="book">
                                <option value="1">
                                    16.50
                                </option>
                                <option value="2">
                                    16.50
                                </option>
                                <option value="3">
                                    16.50
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-12">
                            <textarea name="message" placeholder="Permintaan Khusus"></textarea>
                        </div>
                        <div class="col-sm-12 mt-4 pt-2 text-center">
                            <a href="{{ route('keranjang.index') }}"
                                class="theme-btn btn-outline--seconday text-white py-2 text-uppercase fs-18 heading-font-afasad">
                                PESAN MEJA
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="client-section z-1 position-relative pb-100 pt-80 fix">
        <div class="container">
            <div class="section-title-style1 mx-auto mb-40 max-w-450 text-center">
                <h3 class="wow fadeInUp text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                    Kata Pelanggan Tentang
                    Layanan Kami
                </h3>
            </div>
            <div class="row g-4 align-items-center">
                <div class="col-lg-9">
                    <div class="testimonial-wrapper1">
                        <img src="{{ asset('landing/assets/img/flow-theme3.png') }}" alt="Gambar Jajanin" class="position-absolute"
                            style="top: -50px; left: -50px;">
                        <div class="swiper testimonial-slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <div class="testimonial-thumb rounded-20 position-relative">
                                            <img src="{{ asset('landing/assets/img/client-admin1.jpg') }}" alt="Gambar Jajanin" class="rounded-20">
                                        </div>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Makanan Enak! Sangat Direkomendasikan!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Makanannya enak, porsinya pas,
                                                dan dikemas rapi. Pengiriman cepat,
                                                pesanan sampai hangat.
                                                Dengan cita rasa rumahan. ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="{{ asset('landing/assets/img/admin1.jpg') }}" alt="Gambar Jajanin"
                                                    class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Annette Black
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Desainer Senior</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ asset('landing/assets/img/quote-white.png') }}" alt="Gambar Jajanin" class="quote-icon">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <div class="testimonial-thumb rounded-20 position-relative">
                                            <img src="{{ asset('landing/assets/img/client-admin1.jpg') }}" alt="Gambar Jajanin" class="rounded-20">
                                        </div>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Makanan Enak! Sangat Direkomendasikan!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Makanannya enak, porsinya pas,
                                                dan dikemas rapi. Pengiriman cepat,
                                                pesanan sampai hangat.
                                                Dengan cita rasa rumahan. ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="{{ asset('landing/assets/img/admin1.jpg') }}" alt="Gambar Jajanin"
                                                    class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Annette Black
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Desainer Senior</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ asset('landing/assets/img/quote-white.png') }}" alt="Gambar Jajanin" class="quote-icon">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <div class="testimonial-thumb rounded-20 position-relative">
                                            <img src="{{ asset('landing/assets/img/client-admin1.jpg') }}" alt="Gambar Jajanin" class="rounded-20">
                                        </div>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Makanan Enak! Sangat Direkomendasikan!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Makanannya enak, porsinya pas,
                                                dan dikemas rapi. Pengiriman cepat,
                                                pesanan sampai hangat.
                                                Dengan cita rasa rumahan. ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="{{ asset('landing/assets/img/admin1.jpg') }}" alt="Gambar Jajanin"
                                                    class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Annette Black
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Desainer Senior</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ asset('landing/assets/img/quote-white.png') }}" alt="Gambar Jajanin" class="quote-icon">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-dot dot-theme3"></div>
                    </div>
                </div>
                <div class="col-lg-3 mt-lg-0 mt-4">
                    <div class="theme3-bg text-center p-30 rounded-12 position-relative">
                        <img src="{{ asset('landing/assets/img/satisfied-like.png') }}" alt="Ikon Jajanin" class="mb-30 pb-1">
                        <h5 class="mb-xl-2 text-white mb-1 fw-500">Pelanggan Puas</h5>
                        <h1 class="text-white fw-semibold">98%</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

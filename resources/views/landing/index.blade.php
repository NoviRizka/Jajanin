@extends('landing.layouts.landing-inner')

@section('title', 'Jajanin')

@section('content')
    <!-- Hero section start -->
    <section class="hero-section fix hero-style1 bg-cover"
        style="background-image: url({{ asset('landing/assets/img/home-1/element/hero-bg1.jpg') }});">
        <div class="container">
            <div class="hero-content1 z-1 pt-100 text-center">
                <p class="fs-20 mb-lg-3 mb-2 text-white heading-font-bhalo wow fadeInUp" data-wow-delay="0.5s">Sistem
                    Pesan Antar Makanan</p>
                <h2 class="mb-sm-4 mb-3 text-white heading-font-bhalo wow fadeInUp" data-wow-delay="0.7s">Pengiriman Cepat.
                    Tanpa Ribet.</h2>
                <div class="search-adjust1 bg-white rounded-pill d-flex align-items-center justify-content-between gap-2 max-w-750 mx-auto p-2 mb-md-5 mb-4 wow fadeInUp"
                    data-wow-delay="0.8s">
                    <form method="GET" action="{{ route('menu.index') }}" id="formCariAlamat" class="gap-2 d-flex align-items-center bg-white rounded-pill ps-4">
                        <i class="fa-solid fa-location-dot"></i>
                        <input class="fs-14 w-100 py-2 px-2 border-0" type="text" name="alamat" id="inputAlamat" placeholder="Masukkan alamat pengiriman" value="{{ old('alamat', request('alamat')) }}">
                    </form>
                    <div class="d-flex align-items-center gap-xl-4 gap-3">
                        <button type="button" id="btnLokasiSaya" class="d-flex align-content-center gap-2 text-title fw-medium cursor-pointer">
                            <i class="fa-solid fa-location-crosshairs"></i> <span
                                class="d-sm-block fs-16 d-none fs-16 fw-medium text-title">Lokasi Saya</span>
                        </button>
                        <button type="submit" form="formCariAlamat"
                            class="theme-btn py-2 px-3 fw-500 text-capitalize d-center gap-2 rounded-pill">
                            <i class="fa-solid fa-magnifying-glass fs-14"></i> <span
                                class="d-sm-block text-capitalize d-none fs-16 fw-semibold text-white">Cari</span>
                        </button>
                    </div>
                </div>
                <div
                    class="hero-menu-wrap flex-wrap max-w-750 mx-auto d-flex justify-content-md-between justify-content-center gap-3 pt-3">
                    @php
                        $ikonKategori = [
                            'landing/assets/img/home-1/menu-l1.png',
                            'landing/assets/img/home-1/menu-l2.png',
                            'landing/assets/img/home-1/menu-l3.png',
                            'landing/assets/img/home-1/menu-l4.png',
                            'landing/assets/img/home-1/menu-l5.png',
                            'landing/assets/img/home-1/menu-l6.png',
                        ];
                    @endphp
                    @foreach ($kategoris as $kategori)
                    <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown"
                        data-wow-delay="0.5s">
                        <a href="{{ route('menu.index', ['kategori' => $kategori->id]) }}"
                            class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                            <img width="60" height="60" src="{{ asset($ikonKategori[$loop->index % count($ikonKategori)]) }}" alt="Ikon menu"
                                class="rounded-3 icon">
                        </a>
                        <h6 class="text-white pt-1"><a href="{{ route('menu.index', ['kategori' => $kategori->id]) }}" class="text-white">{{ $kategori->nama }}</a></h6>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-1/home-shape-start.png') }}" alt="Gambar makanan" class="hero1-shape-start position-absolute">
        <img src="{{ asset('landing/assets/img/home-1/home-shape-end.png') }}" alt="Gambar makanan"
            class="hero1-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Offer Section start -->
    <section class="offer-section position-relative pt-80 pb-80 fix">
        <div class="container">
            <div class="row g-4">
                <a href="{{ route('contact') }}" class="col-sm-6 col-lg-4">
                    <div class="offer-card fix h-100 rounded-20 p-4 bg-cover wow fadeInUp"
                        style="background-image: url({{ asset('landing/assets/img/home-1/offer-bg1.jpg') }});" data-wow-delay="0.7s">
                        <div class="cont p-2">
                            <p
                                class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 text-black fw-semibold mb-3">
                                Diskon 10%: FEASTA10</p>
                            <h3 class="text-uppercase lh-1 fs-30 heading-font-bhalo fw-bold mb-2">
                                Burger <br>
                                Spesial
                            </h3>
                            <img src="{{ asset('landing/assets/img/home-1/offer-burger.png') }}" alt="Gambar makanan"
                                class="position-absolute bottom-0 end-0 float-bob-y me-3">
                            <img src="{{ asset('landing/assets/img/home-1/text-price11.png') }}" alt="Gambar makanan">
                        </div>
                    </div>
                </a>
                <a href="{{ route('contact') }}" class="col-sm-6 col-lg-4">
                    <div class="offer-card fix text-center h-100 rounded-20 p-4 bg-cover wow fadeInUp"
                        style="background-image: url({{ asset('landing/assets/img/home-1/offer-bg2.jpg') }});" data-wow-delay="0.9s">
                        <div class="cont p-2">
                            <p
                                class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 text-black fw-semibold mb-3">
                                Diskon 15%: JAJANIN15</p>
                            <h3 class="text-uppercase lh-1 fs-30 heading-font-bhalo fw-bold mb-2">
                                Pasta Krim
                            </h3>
                            <img src="{{ asset('landing/assets/img/home-1/text-price15.png') }}" alt="Gambar makanan">
                        </div>
                    </div>
                </a>
                <a href="{{ route('contact') }}" class="col-sm-12 col-md-6 col-lg-4">
                    <div class="offer-card z-1 fix h-100 position-relative rounded-20 p-4 bg-cover wow fadeInUp"
                        style="background-image: url({{ asset('landing/assets/img/home-1/offer-bg3.png') }});" data-wow-delay="1s">
                        <div class="cont p-2">
                            <p
                                class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 text-black fw-semibold mb-3">
                                Diskon 12%: FRIE12</p>
                            <h3 class="text-uppercase lh-1 fs-30 heading-font-bhalo fw-bold mb-2">
                                Keju <br>
                                Pizza!
                            </h3>
                            <img src="{{ asset('landing/assets/img/home-1/text-price12.png') }}" alt="Gambar makanan">
                        </div>
                        <img src="{{ asset('landing/assets/img/home-1/offer-pizza.png') }}" alt="Gambar makanan"
                            class="ani-circle position-absolute cir36">
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- restaurant Section start -->
    <section class="restaurant-section position-relative pb-80 fix">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-0 pb-2">
                <div class="section-title-style1 wow fadeInRight" data-wow-delay="0.7s">
                    <div class="d-flex flex-column gap-2">
                        <h3 class="white-clr text-black fs-30 lh-1 fw-semibold">
                            Restoran Paling Populer
                        </h3>
                        <span class="w-32px section-badge1"></span>
                    </div>
                </div>
                <a href="{{ route('toko.index') }}" class="theme-btn btn-outline-blak heading-font">
                    Lihat Semua Restoran <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <div class="row g-4">
                @foreach ($tokos as $toko)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="{{ $toko->gambar ? asset('landing/assets/img/'.$toko->gambar) : asset('landing/assets/img/home-1/restaurant-thumb1.jpg') }}" alt="Gambar makanan" class="w-100">
                            <div
                                class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
                                <img src="{{ asset('landing/assets/img/icons/top-badge.svg') }}" alt="Gambar makanan"> Rating Tertinggi
                            </div>
                        </div>
                        <div
                            class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="{{ asset('landing/assets/img/icons/badge-off.svg') }}" alt="Gambar makanan"> Promo
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i
                                            class="fa-solid fa-star"></i></div><span><span
                                            class="text-black">{{ number_format((float) $toko->rating, 1, ',', '.') }}</span> ({{ $toko->menus_count }})</span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> Estimasi {{ $toko->estimasi_menit }} menit
                                </div>
                            </div>
                            <h6 class="mb-2"><a href="{{ route('toko.show', $toko) }}" class="text-black link-effect">{{ $toko->nama }}</a>
                            </h6>
                            <p class="d-block text-clr fs-15 mb-2 lh-1">{{ $toko->menus_count }} menu tersedia</p>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> {{ $toko->alamat }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- restaurant Section start -->
    <section class="restaurant-section position-relative pb-80 fix">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-0 pb-2">
                <div class="section-title-style1">
                    <div class="d-flex flex-column gap-2">
                        <h3 class="wow fadeInRight white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                            Promo Makan Enak
                        </h3>
                        <span class="w-32px section-badge1"></span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-1">
                    <button type="button" class="theme-btn p-0 w-40px h-40px d-center btn-outline-blak array-prev">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <button type="button" class="theme-btn p-0 w-40px h-40px d-center btn-outline-blak array-next">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>
            <div class="swiper superDeals-slider">
                <div class="swiper-wrapper">
                    @foreach ($menus->skip(4)->take(4) as $menu)
                    <div class="swiper-slide">
                        <div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                            data-wow-delay="0.3s">
                            <div class="thumb rounded-top-3 d-block position-relative">
                                <img src="{{ $menu->gambar_url }}" alt="Gambar makanan" class="w-100">
                                <a href="javascript:void(0)"
                                    class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme-clr fs-14"
                                    data-bs-toggle="modal" data-bs-target="#exampleModal"
                                    data-id="{{ $menu->id }}"
                                    data-nama="{{ $menu->nama }}"
                                    data-deskripsi="{{ $menu->deskripsi }}"
                                    data-harga="{{ (int) $menu->harga }}"
                                    data-gambar="{{ $menu->gambar_url }}">
                                    <i class="fa-solid fa-plus"></i>
                                </a>
                            </div>
                            <div
                                class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                                <img src="{{ asset('landing/assets/img/icons/badge-off.svg') }}" alt="Gambar makanan"> Beli 1 Gratis 1
                            </div>
                            <div class="position-absolute z-1 top-0 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1"
                                style="margin-top: 54px;">
                                <img src="{{ asset('landing/assets/img/icons/badge-off.svg') }}" alt="Gambar makanan"> Diskon 15%
                            </div>
                            <div class="cont py-3 px-xxl-4 px-3">
                                <div class="d-flex gap-2 align-items-center mb-1">
                                    <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                        <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i
                                                class="fa-solid fa-star"></i></div> <span><span
                                                class="text-black">4.8</span> (32)</span>
                                    </div>
                                    <span class=""
                                        style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                    <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                        <i class="fa-regular fa-clock"></i> Estimasi 25 menit
                                    </div>
                                </div>
                                <h6 class="mb-2"><a href="{{ route('menu.show', $menu) }}" class="text-black link-effect">{{ $menu->nama }}</a>
                                </h6>
                                <p class="d-block text-clr fs-15 mb-2 lh-1">{{ $menu->kategori->nama ?? 'Menu' }}</p>
                                <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                    <i class="fa-solid fa-location-dot"></i> Jl. Pandanaran No. 45, Semarang
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Section start -->
    <section class="popular-section position-relative pt-80 pb-80 fix">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-8 col-lg-8">
                    <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-2 pb-2">
                        <div class="section-title-style1">
                            <div class="d-flex flex-column gap-2">
                                <h3 class="wow fadeInUp white-clr text-black fs-30 lh-1 fw-semibold"
                                    data-wow-delay=".3s">
                                    Menu Paling Populer
                                </h3>
                                <span class="w-32px section-badge1"></span>
                            </div>
                        </div>
                        <a href="{{ route('menu.index') }}" class="theme-btn btn-outline-blak heading-font">
                            Lihat Semua Menu <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="row g-3">
                        @foreach ($menus->take(6) as $menu)
                        <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                            <div
                                class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
                                <div class="cont">
                                    <h6 class="mb-lg-1 mb-1"><a href="{{ route('menu.show', $menu) }}"
                                            class="link-effect">{{ $menu->nama }}</a></h6>
                                    <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">{{ $menu->deskripsi }}</p>
                                    <h6 class="theme-clr fs-16 fw-bold">Rp {{ number_format($menu->harga, 0, ',', '.') }}</h6>
                                </div>
                                <div class="thumb rounded-2 position-relative w-90px h-90px">
                                    <img width="90" height="90" src="{{ $menu->gambar_url }}" alt="Gambar makanan"
                                        class="rounded-2">
                                    <a href="javascript:void(0)"
                                        class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme-clr fs-14"
                                        data-bs-toggle="modal" data-bs-target="#exampleModal"
                                        data-id="{{ $menu->id }}"
                                        data-nama="{{ $menu->nama }}"
                                        data-deskripsi="{{ $menu->deskripsi }}"
                                        data-harga="{{ (int) $menu->harga }}"
                                        data-gambar="{{ $menu->gambar_url }}">
                                        <i class="fa-solid fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="popular-thumb-most position-relative rounded-20 overflow-hidden h-100">
                        <img src="{{ asset('landing/assets/img/home-1/popular-price.jpg') }}" alt="Gambar makanan" class="w-100">
                        <div class="price-badge position-absolute top-0 start-0 ms-2 mt-5 pt-5">
                            <img src="{{ asset('landing/assets/img/home-1/price-badge-black.png') }}" alt="Gambar makanan">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- App Section start -->
    <section class="app-section position-relative py-lg-0 py-5 fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/apps-bg.jpg') }});">
        <div class="container position-relative py-lg-5">
            <div class="row g-4 align-items-center justify-content-between py-5">
                <div class="col-lg-5 col-md-6">
                    <h3 class="text-white mb-lg-3 mb-2 fw-semibold wow fadeInUp" data-wow-delay="0.3s">Unduh aplikasinya
                    </h3>
                    <h2 class="text-white mb-30 fw-light wow fadeInUp" data-wow-delay="0.4s">
                        Dapatkan <strong class="fw-bold">Diskon 20%</strong> untuk
                        Pesanan Pertama Anda
                    </h2>
                    <div class="d-flex align-items-center gap-xl-3 gap-2 wow fadeInUp" data-wow-delay="0.5s">
                        <img src="{{ asset('landing/assets/img/google.png') }}" alt="Gambar makanan">
                        <img src="{{ asset('landing/assets/img/app-store.png') }}" alt="Gambar makanan">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="app-thumb1" style="margin-bottom: -140px;">
                        <img src="{{ asset('landing/assets/img/apps.png') }}" alt="Gambar aplikasi Jajanin">
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/fresh-beef.png') }}" alt="Gambar makanan" class="app-buger position-absolute bounce-x">
    </section>

    <div class="client-section z-1 position-relative pb-100 pt-80 fix">
        <div class="container">
            <div class="section-title-style1 mx-auto mb-40 max-w-450 text-center">
                <h3 class="wow fadeInUp text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                    Apa Kata Pelanggan
                    Tentang Layanan Kami
                </h3>
            </div>
            <div class="row g-4 align-items-center">
                <div class="col-lg-9">
                    <div class="testimonial-wrapper1">
                        <img src="{{ asset('landing/assets/img/flower.png') }}" alt="Gambar makanan" class="position-absolute"
                            style="top: -50px; left: -50px;">
                        <div class="swiper testimonial-slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <a href="{{ route('contact') }}" class="testimonial-thumb rounded-20 position-relative">
                                            <img src="{{ asset('landing/assets/img/client-admin1.jpg') }}" alt="Gambar makanan" class="rounded-20">
                                        </a>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Produk Enak! Direkomendasikan!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Makanan enak, pengiriman cepat, dan
                                                packing rapi. Pelayanan ramah,
                                                pesanan sampai tepat waktu.
                                                Pasti pesan lagi! ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="{{ asset('landing/assets/img/admin1.jpg') }}" alt="Gambar makanan"
                                                    class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Ani Putri
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Desainer Senior</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ asset('landing/assets/img/quote.png') }}" alt="Gambar makanan" class="quote-icon">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <a href="{{ route('contact') }}" class="testimonial-thumb rounded-20 position-relative">
                                            <img src="{{ asset('landing/assets/img/client-admin1.jpg') }}" alt="Gambar makanan" class="rounded-20">
                                        </a>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Produk Enak! Direkomendasikan!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Makanan enak, pengiriman cepat, dan
                                                packing rapi. Pelayanan ramah,
                                                pesanan sampai tepat waktu.
                                                Pasti pesan lagi! ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="{{ asset('landing/assets/img/admin1.jpg') }}" alt="Gambar makanan"
                                                    class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Ani Putri
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Desainer Senior</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ asset('landing/assets/img/quote.png') }}" alt="Gambar makanan" class="quote-icon">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <a href="{{ route('contact') }}" class="testimonial-thumb rounded-20 position-relative">
                                            <img src="{{ asset('landing/assets/img/client-admin1.jpg') }}" alt="Gambar makanan" class="rounded-20">
                                        </a>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Produk Enak! Direkomendasikan!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Makanan enak, pengiriman cepat, dan
                                                packing rapi. Pelayanan ramah,
                                                pesanan sampai tepat waktu.
                                                Pasti pesan lagi! ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="{{ asset('landing/assets/img/admin1.jpg') }}" alt="Gambar makanan"
                                                    class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Ani Putri
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Desainer Senior</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ asset('landing/assets/img/quote.png') }}" alt="Gambar makanan" class="quote-icon">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-dot"></div>
                    </div>
                </div>
                <div class="col-lg-3 mt-lg-0 mt-4">
                    <div class="theme-bg text-center p-30 rounded-12 position-relative">
                        <img src="{{ asset('landing/assets/img/satisfied-like.png') }}" alt="Ikon menu" class="mb-30 pb-1 wow fadeInDown"
                            data-wow-delay="0.7s">
                        <h5 class="mb-xl-2 text-white mb-1 fw-500 wow fadeInDown" data-wow-delay="0.5s">Pelanggan
                            Puas</h5>
                        <h1 class="text-white fw-semibold wow fadeInDown" data-wow-delay="0.3s">98%</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Blog section start -->
    <section class="blog-section section-bg2 pt-100 pb-100">
        <div class="container">
            <div class="section-title-style1 mx-auto mb-40 max-w-450 text-center">
                <h3 class="wow fadeInUp mb-sm-3 fw-bold mb-2 white-clr text-black fs-30 lh-1 fw-semibold text-capitalize"
                    data-wow-delay=".3s">
                    Artikel Terbaru
                </h3>
                <p class="fs-16 wow fadeInUp" data-wow-delay="0.5s">Pilih makanan favoritmu, pesan lewat
                    aplikasi,
                    lalu tunggu sampai di antar.</p>
            </div>
            <div class="row g-md-4 g-4">
                <div class="col-sm-6 col-lg-4">
                    <div class="blog-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                        data-wow-delay=".4s">
                        <div class="thumb d-block w-100 overflow-hidden">
                            <img src="{{ asset('landing/assets/img/home-1/blog1.png') }}" alt="Gambar makanan" class="w-100 overflow-hidden">
                        </div>
                        <div class="content position-absolute bottom-0 z-1 bg-white rounded-12 p-lg-4 p-3 mb-3"
                            style="width: 90%; left: 50%; transform: translateX(-50%);">
                            <div class="p-xxl-2">
                                <ul class="blog-admin mb-1 d-flex align-items-center gap-2">
                                    <li class="d-flex align-items-center gap-2 text-clr">
                                        <i class="fa-regular fa-calendar text-clr"></i> 25 Mei 2025 / Makanan
                                    </li>
                                </ul>
                                <h4>
                                    <a href="{{ route('faqs') }}" class="fw-semibold lh-base">
                                        Menu Spesial Koki untuk
                                        Acara Kantor & Keluarga
                                    </a>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="blog-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                        data-wow-delay=".6s">
                        <div class="thumb d-block w-100 overflow-hidden">
                            <img src="{{ asset('landing/assets/img/home-1/blog2.jpg') }}" alt="Gambar makanan" class="w-100 overflow-hidden">
                        </div>
                        <div class="content position-absolute bottom-0 z-1 bg-white rounded-12 p-lg-4 p-3 mb-3"
                            style="width: 90%; left: 50%; transform: translateX(-50%);">
                            <div class="p-xxl-2">
                                <ul class="blog-admin mb-1 d-flex align-items-center gap-2">
                                    <li class="d-flex align-items-center gap-2 text-clr">
                                        <i class="fa-regular fa-calendar text-clr"></i> 25 Mei 2025 / Makanan
                                    </li>
                                </ul>
                                <h4>
                                    <a href="{{ route('faqs') }}" class="fw-semibold lh-base">
                                        Ayam Marinasi Mangga
                                        dengan Bumbu Khas
                                    </a>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="blog-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                        data-wow-delay=".8s">
                        <div class="thumb d-block w-100 overflow-hidden">
                            <img src="{{ asset('landing/assets/img/home-1/blog3.jpg') }}" alt="Gambar makanan" class="w-100 overflow-hidden">
                        </div>
                        <div class="content position-absolute bottom-0 z-1 bg-white rounded-12 p-lg-4 p-3 mb-3"
                            style="width: 90%; left: 50%; transform: translateX(-50%);">
                            <div class="p-xxl-2">
                                <ul class="blog-admin mb-1 d-flex align-items-center gap-2">
                                    <li class="d-flex align-items-center gap-2 text-clr">
                                        <i class="fa-regular fa-calendar text-clr"></i> 25 Mei 2025 / Makanan
                                    </li>
                                </ul>
                                <h4>
                                    <a href="{{ route('faqs') }}" class="fw-semibold lh-base">
                                        Cara Menyiapkan Sayur
                                        dan Karbohidrat Terbaik
                                    </a>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- team partner section start -->
    <section class="team-partner-section position-relative z-1 section-bg2 pb-100">
        <div class="container">
            <div class="row g-md-4 g-4">
                <div class="col-md-6 col-lg-6">
                    <div class="partner-single-item p-lg-4 p-3 bg7 card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                        data-wow-delay=".3s">
                        <div
                            class="d-flex flex-sm-nowrap flex-wrap align-items-xl-center align-items-start gap-xxl-4 gap-xl-3 gap-3 py-xxl-2 px-xxl-3">
                            <div class="thumb min-w-110 d-block max-w-150 overflow-hidden rounded-12">
                                <img src="{{ asset('landing/assets/img/home-1/partner-thum1.png') }}" alt="Gambar makanan"
                                    class="w-100 overflow-hidden rounded-12">
                            </div>
                            <div class="content max-w-350">
                                <div class="p-xxl-2">
                                    <h4 class="mb-1">
                                        <a href="{{ route('pesanan.show', 1) }}" class="fw-semibold lh-base">
                                            Daftarkan Restoranmu
                                        </a>
                                    </h4>
                                    <p class="fs-16 mb-xxl-3 mb-2">Daftarkan warungmu dan mulai terima
                                        pesanan dari pelanggan sekitar.</p>
                                    <a href="{{ route('pesanan.show', 1) }}" class="theme-btn py-2 heading-font">
                                        Jadi Mitra <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="partner-single-item p-lg-4 p-3 bg7 card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                        data-wow-delay=".5s">
                        <div
                            class="d-flex flex-sm-nowrap flex-wrap align-items-xl-center align-items-start gap-xxl-4 gap-xl-3 gap-3 py-xxl-2 px-xxl-3">
                            <div class="thumb min-w-110 d-block max-w-150 overflow-hidden rounded-12">
                                <img src="{{ asset('landing/assets/img/home-1/partner-thum2.png') }}" alt="Gambar makanan"
                                    class="w-100 overflow-hidden rounded-12">
                            </div>
                            <div class="content max-w-350">
                                <div class="p-xxl-2">
                                    <h4 class="mb-1">
                                        <a href="{{ route('pesanan.show', 1) }}" class="fw-semibold lh-base">
                                            Jadi Pahlawan Makanan!
                                        </a>
                                    </h4>
                                    <p class="fs-16 mb-xxl-3 mb-2">Daftarkan warungmu dan mulai terima
                                        pesanan dari pelanggan sekitar.</p>
                                    <a href="{{ route('pesanan.show', 1) }}" class="theme-btn py-2 heading-font">
                                        Jadi Pahlawan <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        <img src="{{ asset('landing/assets/img/icons/f-chef2.png') }}" alt="Gambar makanan">
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <div class="thumb w-100 rounded-4">
                                <img src="{{ asset('landing/assets/img/inner/t-details-1.jpg') }}" alt="Gambar makanan" class="w-100 rounded-4" id="modalMenuImage">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="quick-view-content">
                                <h3 class="mb-2 fw-semibold" id="modalMenuNama">Ayam Masala</h3>
                                <p class="fs-16 text-clr mb-lg-4 mb-3" id="modalMenuDeskripsi">
                                    Ayam masala dengan bumbu rempah pilihan, dimasak sampai matang
sempurna dan disajikan hangat bersama nasi putih.
                                     Nikmati sekarang!
                                </p>
                                <h5 class="fw-500 mb-1 d-none">Ukuran</h5>
                                <div class="d-flex align-items-center gap-2 mb-lg-4 mb-3 d-none">
                                    <div class="size_available active w-40px h-40px rounded-circle d-center">
                                        S
                                    </div>
                                    <div class="size_available w-40px h-40px rounded-circle d-center">
                                        S
                                    </div>
                                    <div class="size_available w-40px h-40px rounded-circle d-center">
                                        S
                                    </div>
                                </div>
                                <div class="d-flex gap-lg-2 gap-1 mb-lg-4 mb-3 d-none">
                                    <div
                                        class="view-new-cart d-flex flex-column align-items-center align-items-center gap-2 py-lg-3 py-2 px-1">
                                        <a href="javascript:void(0)" class="thumb card-effect w-80px h-80px rounded-2">
                                            <img src="{{ asset('landing/assets/img/inner/shop-grilled1.jpg') }}" alt="Gambar makanan"
                                                class="w-100 rounded-2">
                                        </a>
                                        <div class="content">
                                            <a href="javascript:void(0)"
                                                class="fs-14 mb-1 fw-semibold text-black lh-1 d-block">Panggangan
                                                Spesial</a>
                                            <div class="fs-16 theme3-clr fw-bold">Rp 19.000</div>
                                        </div>
                                    </div>
                                    <div
                                        class="view-new-cart d-flex flex-column align-items-center align-items-center gap-2 py-lg-3 py-2 px-1">
                                        <a href="javascript:void(0)" class="thumb card-effect w-80px h-80px rounded-2">
                                            <img src="{{ asset('landing/assets/img/inner/shop-grilled1.jpg') }}" alt="Gambar makanan"
                                                class="w-100 rounded-2">
                                        </a>
                                        <div class="content">
                                            <a href="javascript:void(0)"
                                                class="fs-14 mb-1 fw-semibold text-black lh-1 d-block">Telur
                                                Omelet</a>
                                            <div class="fs-16 theme3-clr fw-bold">Rp 14.000</div>
                                        </div>
                                    </div>
                                    <div
                                        class="view-new-cart d-flex flex-column align-items-center align-items-center gap-2 py-lg-3 py-2 px-1">
                                        <a href="javascript:void(0)" class="thumb card-effect w-80px h-80px rounded-2">
                                            <img src="{{ asset('landing/assets/img/inner/shop-grilled1.jpg') }}" alt="Gambar makanan"
                                                class="w-100 rounded-2">
                                        </a>
                                        <div class="content">
                                            <a href="javascript:void(0)"
                                                class="fs-14 mb-1 fw-semibold text-black lh-1 d-block">Telur
                                                Orak-Arik</a>
                                            <div class="fs-16 theme3-clr fw-bold">Rp 36.000</div>
                                        </div>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('keranjang.store') }}" id="modalKeranjangForm">
                                    @csrf
                                    <input type="hidden" name="menu_id" id="modalMenuId" value="">
                                    <div class="mb-3 d-flex flex-wrap align-items-center gap-xxl-2 gap-1">
                                        <div class="quantity-wrapper d-inline-flex align-items-center">
                                            <button type="button" class="quantityDecrement">-</button>
                                            <input type="text" value="1" readonly name="qty" id="modalMenuQty">
                                            <button type="button" class="quantityIncrement">+</button>
                                        </div>
                                        <button type="submit" class="theme-btn fs-14 px-3 text-nowrap">
                                            Beli Sekarang
                                        </button>
                                        <h3 class="fw-semibold mt-2 text-end px-3" id="modalMenuHarga">Rp 0</h3>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    (function () {
        var input = document.getElementById('inputAlamat');
        var btn = document.getElementById('btnLokasiSaya');
        if (input && btn) {
            btn.addEventListener('click', function () {
                if (!navigator.geolocation) {
                    alert('Lokasi tidak bisa diakses. Aktifkan izin lokasi di browser atau isi alamat manual.');
                    return;
                }
                navigator.geolocation.getCurrentPosition(function (position) {
                    var lat = position.coords.latitude;
                    var lon = position.coords.longitude;
                    fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + lat + '&lon=' + lon + '&accept-language=id')
                        .then(function (res) { return res.json(); })
                        .then(function (data) {
                            if (data && data.display_name) {
                                input.value = data.display_name;
                            } else {
                                input.value = lat.toFixed(5) + ', ' + lon.toFixed(5);
                            }
                        })
                        .catch(function () {
                            input.value = lat.toFixed(5) + ', ' + lon.toFixed(5);
                        });
                }, function () {
                    alert('Lokasi tidak bisa diakses. Aktifkan izin lokasi di browser atau isi alamat manual.');
                }, { enableHighAccuracy: true, timeout: 10000 });
            });
        }

        var modal = document.getElementById('exampleModal');
        if (!modal) {
            return;
        }
        var hargaSatuan = 0;
        var namaEl = document.getElementById('modalMenuNama');
        var deskEl = document.getElementById('modalMenuDeskripsi');
        var imgEl = document.getElementById('modalMenuImage');
        var idEl = document.getElementById('modalMenuId');
        var qtyEl = document.getElementById('modalMenuQty');
        var hargaEl = document.getElementById('modalMenuHarga');

        function formatRp(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
        function updateHarga() {
            var qty = parseInt(qtyEl.value, 10) || 1;
            hargaEl.textContent = formatRp(hargaSatuan * qty);
        }

        modal.addEventListener('show.bs.modal', function (event) {
            var trigger = event.relatedTarget;
            if (!trigger) {
                return;
            }
            hargaSatuan = parseInt(trigger.getAttribute('data-harga'), 10) || 0;
            namaEl.textContent = trigger.getAttribute('data-nama') || '';
            deskEl.textContent = trigger.getAttribute('data-deskripsi') || '';
            imgEl.src = trigger.getAttribute('data-gambar') || '';
            imgEl.alt = trigger.getAttribute('data-nama') || 'Gambar makanan';
            idEl.value = trigger.getAttribute('data-id') || '';
            qtyEl.value = 1;
            updateHarga();
        });

        modal.addEventListener('click', function (event) {
            if (event.target.classList.contains('quantityIncrement') || event.target.classList.contains('quantityDecrement')) {
                setTimeout(updateHarga, 0);
            }
        });
    })();
</script>
@endpush

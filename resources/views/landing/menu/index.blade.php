@extends('landing.layouts.landing-inner')

@section('title', 'Jajanin')

@section('content')


    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Kategori Menu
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
                        Kategori Menu
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-1/home-shape-start.png') }}" alt="Gambar makanan" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/assets/img/home-1/home-shape-end.png') }}" alt="Gambar makanan"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- restaurant Section start -->
    <section class="restaurant-section position-relative section-padding pb-0 fix">
        <div class="container">
            <div class="section-title-style1 mb-40">
                <div class="d-flex flex-column align-items-center text-center gap-2">
                    <h6 class="fs-18 text-uppercase mb-1">Promo Spesial</h6>
                    <h2 class="wow fadeInUp white-clr text-black lh-1 fw-semibold" data-wow-delay=".3s">
                        Promo Makan Enak
                    </h2>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="{{ asset('landing/assets/img/home-1/visit1.jpg') }}" alt="Gambar makanan" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Sementara Tutup</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Buka 26 Mei 2025, pukul 11.00
                                        pagi</h6>
                                    <a href="{{ route('keranjang.index') }}"
                                        class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Pesan Nanti</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="{{ asset('landing/assets/img/icons/offer_2.png') }}" alt="Gambar makanan"> Diskon 15%
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="{{ route('menu.show', 1) }}" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Kafe Timur</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i
                                            class="fa-solid fa-star"></i></div><span><span class="text-black">4.8</span>
                                        (32)</span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> Estimasi 25 menit
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> Jl. Melati No. 8, Surabaya
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.5s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="{{ asset('landing/assets/img/home-1/visit2.jpg') }}" alt="Gambar makanan" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Sementara Tutup</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Buka 26 Mei 2025, pukul 11.00
                                        pagi</h6>
                                    <a href="{{ route('keranjang.index') }}"
                                        class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Pesan Nanti</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="{{ asset('landing/assets/img/icons/offer_2.png') }}" alt="Gambar makanan"> Diskon 15%
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="{{ route('menu.show', 1) }}" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Pizza Mama</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> Estimasi 25 menit
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> Jl. Melati No. 8, Surabaya
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.6s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="{{ asset('landing/assets/img/home-1/visit3.jpg') }}" alt="Gambar makanan" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Sementara Tutup</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Buka 26 Mei 2025, pukul 11.00
                                        pagi</h6>
                                    <a href="{{ route('keranjang.index') }}"
                                        class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Pesan Nanti</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="{{ asset('landing/assets/img/icons/offer_2.png') }}" alt="Gambar makanan"> Diskon 15%
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="{{ route('menu.show', 1) }}" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Ayam Goreng Buket</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> Estimasi 25 menit
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> Jl. Melati No. 8, Surabaya
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.4s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="{{ asset('landing/assets/img/home-1/visit4.jpg') }}" alt="Gambar makanan" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Sementara Tutup</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Buka 26 Mei 2025, pukul 11.00
                                        pagi</h6>
                                    <a href="{{ route('keranjang.index') }}"
                                        class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Pesan Nanti</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                                <img src="{{ asset('landing/assets/img/icons/offer_2.png') }}" alt="Gambar makanan"> Jajanin
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="{{ route('menu.show', 1) }}" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Toko Roti Pak Bimo</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> Estimasi 25 menit
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> Jl. Melati No. 8, Surabaya
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.7s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="{{ asset('landing/assets/img/home-1/visit5.jpg') }}" alt="Gambar makanan" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Sementara Tutup</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Buka 26 Mei 2025, pukul 11.00
                                        pagi</h6>
                                    <a href="{{ route('keranjang.index') }}"
                                        class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Pesan Nanti</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="{{ asset('landing/assets/img/icons/offer_2.png') }}" alt="Gambar makanan"> Diskon 15%
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="{{ route('menu.show', 1) }}" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Warung Jikka</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> Estimasi 25 menit
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> Jl. Melati No. 8, Surabaya
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.4s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="{{ asset('landing/assets/img/home-1/visit6.jpg') }}" alt="Gambar makanan" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Sementara Tutup</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Buka 26 Mei 2025, pukul 11.00
                                        pagi</h6>
                                    <a href="{{ route('keranjang.index') }}"
                                        class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Pesan Nanti</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="{{ asset('landing/assets/img/icons/offer_2.png') }}" alt="Gambar makanan"> Diskon 15%
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="{{ route('menu.show', 1) }}" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Restoran Korea</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> Estimasi 25 menit
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> Jl. Melati No. 8, Surabaya
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="1s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="{{ asset('landing/assets/img/home-1/visit7.jpg') }}" alt="Gambar makanan" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Sementara Tutup</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Buka 26 Mei 2025, pukul 11.00
                                        pagi</h6>
                                    <a href="{{ route('keranjang.index') }}"
                                        class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Pesan Nanti</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="{{ asset('landing/assets/img/icons/offer_2.png') }}" alt="Gambar makanan"> Diskon 15%
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="{{ route('menu.show', 1) }}" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Pizzario</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> Estimasi 25 menit
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> Jl. Melati No. 8, Surabaya
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.5s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="{{ asset('landing/assets/img/home-1/visit8.jpg') }}" alt="Gambar makanan" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Sementara Tutup</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Buka 26 Mei 2025, pukul 11.00
                                        pagi</h6>
                                    <a href="{{ route('keranjang.index') }}"
                                        class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Pesan Nanti</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="{{ asset('landing/assets/img/icons/offer_2.png') }}" alt="Gambar makanan"> Diskon 15%
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="{{ route('menu.show', 1) }}" class="text-black link-effect" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Kafe Mangga</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <span>
                                        <span class="text-black">4.8</span>
                                        (32)
                                    </span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> Estimasi 25 menit
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> Jl. Melati No. 8, Surabaya
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-40">
                <a href="{{ route('menu.index') }}" class="theme-btn py-2 btn-outline-theme heading-font">
                    Lihat Lainnya <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-chess.png') }}" alt="Gambar makanan"
            class="position-absolute top-0 end-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none">
    </section>

    <!-- Popular Section start -->
    <section class="populars-section position-relative pb-80 pt-80 fix wow fadeInDown" data-wow-delay=".4s">
        <div class="container">
            <div class="section-title-style d-flex align-items-center justify-content-between flex-wrap gap-3 mb-40">
                <h2 class="wow fadeInUp white-clr text-black lh-1 fw-semibold" data-wow-delay=".3s">
                    Promo Makan Enak
                </h2>
                <div>
                    <a href="{{ route('menu.index') }}" class="theme-btn py-2 btn-outline-theme heading-font">
                        Lihat Lainnya <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('menu.show', 1) }}" class="link-effect">Sarapan
                                    Panggangan
                                    Spesial</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Isi jamur panggang,
                                telur goreng...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp 15.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/assets/img/home-1/popular-items1.jpg') }}" alt="Gambar makanan"
                                class="rounded-2">
                            <a href="{{ route('menu.show', 1) }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('menu.show', 1) }}"
                                    class="link-effect">Makanan Pembuka</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Isi jamur panggang,
                                telur goreng...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp 19.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/assets/img/home-1/popular-items2.jpg') }}" alt="Gambar makanan"
                                class="rounded-2">
                            <a href="{{ route('menu.show', 1) }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('menu.show', 1) }}" class="link-effect">Ayam
                                    Saus Kecap</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Isi jamur panggang,
                                telur goreng...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp 11.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/assets/img/home-1/popular-items3.jpg') }}" alt="Gambar makanan"
                                class="rounded-2">
                            <a href="{{ route('menu.show', 1) }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('menu.show', 1) }}" class="link-effect">Pedas
                                    Pasta Pedas</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Isi jamur panggang,
                                telur goreng...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp 11.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/assets/img/home-1/popular-items4.jpg') }}" alt="Gambar makanan"
                                class="rounded-2">
                            <a href="{{ route('menu.show', 1) }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-oblet.png') }}" alt="Gambar makanan"
            class="position-absolute top-0 start-0 float-bob-y pt-5 z-n1 d-sm-block d-none">
    </section>

    <!-- Popular Section start -->
    <section class="populars-section position-relative fix wow fadeInDown" data-wow-delay=".5s">
        <div class="container">
            <div class="section-title-style d-flex align-items-center justify-content-center flex-wrap gap-3 mb-40">
                <h2 class="wow fadeInUp white-clr text-black lh-1 fw-semibold" data-wow-delay=".3s">
                    Promo Makan Enak
                </h2>
            </div>
            <div class="row g-3 justify-content-center">
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('menu.show', 1) }}" class="link-effect">Pedas
                                    Pasta Pedas</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Isi jamur panggang,
                                telur goreng...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp 11.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/assets/img/home-1/popular-items4.jpg') }}" alt="Gambar makanan"
                                class="rounded-2">
                            <a href="{{ route('menu.show', 1) }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('menu.show', 1) }}" class="link-effect">Kopi Cokelat
                                    Panas</a>
                            </h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Isi jamur panggang,
                                telur goreng...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp 11.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/assets/img/home-1/popular-items5.jpg') }}" alt="Gambar makanan"
                                class="rounded-2">
                            <a href="#0"
                                class="w-28px h-28px z-1 card-effect position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xxl-4">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('menu.show', 1) }}" class="link-effect">Salad
                                    Buah Campur</a>
                            </h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Isi jamur panggang,
                                telur goreng...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp 11.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/assets/img/home-1/popular-items6.jpg') }}" alt="Gambar makanan"
                                class="rounded-2">
                            <a href="{{ route('menu.show', 1) }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-40">
                <a href="{{ route('menu.index') }}" class="theme-btn py-2 btn-outline-theme heading-font">
                    Lihat Lainnya <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Popular Section start -->
    <section class="populars-section position-relative pb-80 pt-80 fix wow fadeInDown" data-wow-delay=".7s">
        <div class="container">
            <div class="section-title-style d-flex align-items-center justify-content-between flex-wrap gap-3 mb-40">
                <h2 class="wow fadeInUp white-clr text-black lh-1 fw-semibold" data-wow-delay=".3s">
                    Menu Makan Malam
                </h2>
                <div>
                    <a href="{{ route('menu.index') }}" class="theme-btn py-2 btn-outline-theme heading-font">
                        Lihat Lainnya <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('menu.show', 1) }}" class="link-effect">Sarapan
                                    Panggangan
                                    Spesial</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Isi jamur panggang,
                                telur goreng...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp 15.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/assets/img/home-1/popular-items1.jpg') }}" alt="Gambar makanan"
                                class="rounded-2">
                            <a href="{{ route('menu.show', 1) }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('menu.show', 1) }}" class="link-effect">Pedas
                                    Pasta Pedas</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Isi jamur panggang,
                                telur goreng...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp 11.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/assets/img/home-1/popular-items4.jpg') }}" alt="Gambar makanan"
                                class="rounded-2">
                            <a href="{{ route('menu.show', 1) }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('menu.show', 1) }}" class="link-effect">Kopi Cokelat
                                    Panas</a>
                            </h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Isi jamur panggang,
                                telur goreng...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp 11.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/assets/img/home-1/popular-items5.jpg') }}" alt="Gambar makanan"
                                class="rounded-2">
                            <a href="#0"
                                class="w-28px h-28px z-1 card-effect position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('menu.show', 1) }}" class="link-effect">Salad
                                    Buah Campur</a>
                            </h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Isi jamur panggang,
                                telur goreng...</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp 11.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('landing/assets/img/home-1/popular-items6.jpg') }}" alt="Gambar makanan"
                                class="rounded-2">
                            <a href="{{ route('menu.show', 1) }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-pasta.png') }}" alt="Gambar makanan"
            class="position-absolute top-0 end-0 float-bob-y pt-5 z-n1 d-sm-block d-none">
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
                                <img src="{{ asset('landing/assets/img/inner/t-details-1.jpg') }}" alt="Gambar makanan" class="w-100 rounded-4">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="quick-view-content">
                                <h3 class="mb-2 fw-semibold">Ayam Masala</h3>
                                <p class="fs-16 text-clr mb-lg-4 mb-3">
                                    Ayam masala dengan bumbu rempah pilihan, dimasak sampai matang
sempurna dan disajikan hangat bersama nasi putih.
                                     Nikmati sekarang!
                                </p>
                                <h5 class="fw-500 mb-1">Ukuran</h5>
                                <div class="d-flex align-items-center gap-2 mb-lg-4 mb-3">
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
                                <div class="d-flex gap-lg-2 gap-1 mb-lg-4 mb-3">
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
                                <div class="mb-3 d-flex flex-wrap align-items-center gap-xxl-2 gap-1">
                                    <div class="quantity-wrapper d-inline-flex align-items-center">
                                        <button type="button" class="quantityDecrement">-</button>
                                        <input type="text" value="1" readonly>
                                        <button type="button" class="quantityIncrement">+</button>
                                    </div>
                                    <a href="{{ route('keranjang.index') }}" class="theme-btn fs-14 px-3 text-nowrap">
                                        Beli Sekarang
                                    </a>
                                    <h3 class="fw-semibold mt-2 text-end px-3">Rp 541.000</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

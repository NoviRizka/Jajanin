@extends('landing.layouts.landing-inner')

@section('title', 'Jajanin')

@section('content')

    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Detail Menu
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
                        Detail Menu
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-1/home-shape-start.png') }}" alt="Gambar makanan" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/assets/img/home-1/home-shape-end.png') }}" alt="Gambar makanan"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!--- SHop Section -->
    <section class="shop-section position-relative z-1 fix section-padding pb-0">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="shop-big-details me-lg-5 wow fadeInDown" data-wow-delay="0.3s">
                        <div style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff"
                            class="swiper mySwiper2 mb-3">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ $menu->gambar ? asset('landing/assets/img/'.$menu->gambar) : asset('landing/assets/img/inner/shop-slide1.jpg') }}" alt="Gambar makanan">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ $menu->gambar ? asset('landing/assets/img/'.$menu->gambar) : asset('landing/assets/img/inner/shop-slide2.jpg') }}" alt="Gambar makanan">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ $menu->gambar ? asset('landing/assets/img/'.$menu->gambar) : asset('landing/assets/img/inner/shop-slide3.jpg') }}" alt="Gambar makanan">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ $menu->gambar ? asset('landing/assets/img/'.$menu->gambar) : asset('landing/assets/img/inner/shop-slide4.jpg') }}" alt="Gambar makanan">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ $menu->gambar ? asset('landing/assets/img/'.$menu->gambar) : asset('landing/assets/img/inner/shop-slide3.jpg') }}" alt="Gambar makanan">
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                        <div class="swiper mySwiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ $menu->gambar ? asset('landing/assets/img/'.$menu->gambar) : asset('landing/assets/img/inner/shop-slide1.jpg') }}" alt="Gambar makanan">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ $menu->gambar ? asset('landing/assets/img/'.$menu->gambar) : asset('landing/assets/img/inner/shop-slide2.jpg') }}" alt="Gambar makanan">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ $menu->gambar ? asset('landing/assets/img/'.$menu->gambar) : asset('landing/assets/img/inner/shop-slide3.jpg') }}" alt="Gambar makanan">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ $menu->gambar ? asset('landing/assets/img/'.$menu->gambar) : asset('landing/assets/img/inner/shop-slide4.jpg') }}" alt="Gambar makanan">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ $menu->gambar ? asset('landing/assets/img/'.$menu->gambar) : asset('landing/assets/img/inner/shop-slide3.jpg') }}" alt="Gambar makanan">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="shop-details-right">
                        <h4 class="text-black mb-1 wow fadeInUp" data-wow-delay="0.1s">{{ $menu->nama }}</h4>
                        <div class="d-flex align-items-center gap-xl-3 gap-2 flex-wrap mb-3 wow fadeInUp"
                            data-wow-delay="0.2s">
                            <div class="d-flex gap-1">
                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                <i class="fa-solid fa-star fs-16 text3-clr"></i>
                            </div>
                            <span class="fs-14 wow fadeInUp" data-wow-delay="0.3s">(4,8 Ulasan)</span>
                            <span class="fs-14 wow fadeInUp" data-wow-delay="0.4s">Tulis Ulasan</span>
                        </div>
                        <h5 class="theme3-clr mb-2 wow fadeInUp" data-wow-delay="0.1s">Rp {{ number_format($menu->harga, 0, ',', '.') }}</h5>
                        <div class="d-flex align-items-center gap-1 mb-xl-3 mb-2 fs-18 wow fadeInUp"
                            data-wow-delay="0.5s">
                            Ketersediaan: <span class="theme3-clr">{{ $menu->tersedia ? 'Tersedia' : 'Tidak Tersedia' }}</span>
                        </div>
                        @if ($menu->toko)
                        <div class="d-flex align-items-center gap-1 mb-xl-3 mb-2 fs-18 wow fadeInUp" data-wow-delay="0.5s">
                            Toko: <a href="{{ route('toko.show', $menu->toko) }}" class="theme3-clr">{{ $menu->toko->nama }}</a>
                        </div>
                        @endif
                        <p class="text-clr mb-30 fs-16 wow fadeInUp" data-wow-delay="0.6s">{{ $menu->deskripsi }}</p>
                        <!-- Quantity Wrapper -->
                        <form method="POST" action="{{ route('keranjang.store', ['menu_id' => $menu->id]) }}" style="display:inline">
                            @csrf
                        <div class="mb-30 wow fadeInUp" data-wow-delay="0.7s">
                            <h6 class="text-black mb-2">Jumlah</h6>
                            <div class="quantity-wrapper d-inline-flex align-items-center">
                                <button type="button" class="quantityDecrement">-</button>
                                <input type="text" value="1" readonly name="qty">
                                <button type="button" class="quantityIncrement">+</button>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-xl-3 gap-2 flex-wrap mb-40 wow fadeInUp"
                            data-wow-delay="0.8s">
                            <button type="submit" class="theme-btn h-44px">
                                <img src="{{ asset('landing/assets/img/icons/cart.png') }}" alt="Gambar makanan"> Tambah ke Keranjang
                            </button>
                            <a href="{{ route('about') }}"
                                class="theme-btn rounded-1 h-44px fw-semibold theme-opacity-10 text-capitalize fs-14 ">
                                <img src="{{ asset('landing/assets/img/icons/hart.png') }}" alt="Gambar makanan">
                                <span class="theme-clr">Tambah ke Favorit</span>
                            </a>
                        </div>
                        </form>
                        <div class="d-flex align-items-center gap-3 flex-wrap wow fadeInUp" data-wow-delay="0.9s">
                            <h6 class="text-black mb-2">Bagikan:</h6>
                            <div class="soical-gray d-flex align-items-center gap-2">
                                <a href="javascript:void(0)" class="social">
                                    <i class="fa-brands fa-facebook-f fs-18"></i>
                                </a>
                                <a href="javascript:void(0)" class="social">
                                    <i class="fa-brands fa-twitter fs-18"></i>
                                </a>
                                <a href="javascript:void(0)" class="social">
                                    <i class="fa-brands fa-instagram fs-18"></i>
                                </a>
                                <a href="javascript:void(0)" class="social">
                                    <i class="fa-brands fa-pinterest-p fs-18"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-pasta.png') }}" alt="Gambar makanan"
            class="position-absolute top-0 end-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none">
    </section>

    <!--- Shop Description Section -->
    <section class="shop-description-section fix section-padding pt-0">
        <div class="container pt-100">
            <div class="shop-description_inner">
                <ul class="nav d-flex flex-wrap align-items-center nav-tabs border-0 mb-4" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link p-0 active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                            type="button" role="tab" aria-controls="home" aria-selected="true">
                            Deskripsi Produk
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link p-0" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                            type="button" role="tab" aria-controls="profile" aria-selected="false">
                            Spesifikasi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link p-0" id="profile-tab01" data-bs-toggle="tab" data-bs-target="#profile01"
                            type="button" role="tab" aria-controls="profile01" aria-selected="false">
                            (4) Ulasan
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <p class="fs-16 heading-font mb-sm-3 mb-2">{{ $menu->deskripsi }}</p>
                        <h4 class="mb-1 text-black">Keunggulan</h4>
                        <ul class="d-flex flex-column before-list">
                            <li class="position-relative fs-16 text-black d-flex align-items-center"> Penuh dengan jamur segar,
                                ditumis</li>
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Dengan cabe
                                untuk rasa pedas</li>
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Dibumbui
                                bawang putih dan rempah</li>
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Saus kental
                                dan krim membungkus pasta</li>
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Ramah vegetarian
                                dan penuh cita rasa</li>
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Cocok untuk makan siang atau
                                makan malam dengan rasa pedas</li>
                        </ul>
                    </div>
                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <p class="fs-16 heading-font mb-sm-3 mb-2">
                            Nikmati cita rasa Pasta Jamur Pedas kami — perpaduan pedas dan
                            krim yang pas. Jamur segar
                            ditumis dengan bawang putih,
                            cabe, dan rempah, lalu dijadikan saus pedas kental yang membungkus setiap helai
                            pasta. Cocok untuk Anda yang
                            suka sensasi pedas di setiap suapan,
                            hidangan ini hangat, nyaman, dan enak dalam satu mangkuk.
                        </p>
                    </div>
                    <div class="tab-pane fade" id="profile01" role="tabpanel" aria-labelledby="profile-tab01">
                        <p class="fs-16 heading-font mb-sm-3 mb-2">
                            Nikmati cita rasa Pasta Jamur Pedas kami — perpaduan pedas dan
                            krim yang pas. Jamur segar
                            ditumis dengan bawang putih,
                            cabe, dan rempah, lalu dijadikan saus pedas kental yang membungkus setiap helai
                            pasta. Cocok untuk Anda yang
                            suka sensasi pedas di setiap suapan,
                            hidangan ini hangat, nyaman, dan enak dalam satu mangkuk.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

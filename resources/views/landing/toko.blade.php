@extends('landing.layouts.app')

@section('title', 'Jajanin')

@section('content')


    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Daftar Toko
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
                        Daftar Toko
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-1/home-shape-start.png') }}" alt="Gambar makanan" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/assets/img/home-1/home-shape-end.png') }}" alt="Gambar makanan"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- restaurant Section start -->
    <section class="restaurant-section position-relative section-padding fix">
        <div class="container">
            <div class="section-title-style1 mb-40">
                <div class="d-flex flex-column align-items-center text-center gap-2">
                    <h6 class="fs-18 text-uppercase mb-1">Pilih Toko Favorit</h6>
                    <h2 class="wow fadeInUp white-clr text-black lh-1 fw-semibold" data-wow-delay=".3s">
                        Toko Pilihan di Semarang
                    </h2>
                </div>
            </div>
            @if ($kategoriAktif)
            <div class="d-flex flex-wrap align-items-center justify-content-center gap-3 mb-40">
                <span class="fs-18 text-black">Menampilkan toko dengan menu <strong class="theme-clr">{{ $kategoriAktif->nama }}</strong></span>
                <a href="{{ route('toko.index') }}" class="theme-btn py-2 px-3">
                    <i class="fa-solid fa-xmark"></i> Tampilkan semua toko
                </a>
            </div>
            @endif
            <div class="row g-4">
                @forelse ($tokos as $toko)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="{{ $toko->gambar_url ?? asset('landing/assets/img/home-1/visit1.jpg') }}" alt="Gambar makanan" class="w-100">
                            <div class="restaurant-order-text position-absolute text-center">
                                <div class="pt-lg-4 pt-3">
                                    <h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Buka {{ $toko->jam_buka }} - {{ $toko->jam_tutup }}</h6>
                                    <h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">{{ $toko->menus_count }} menu tersedia</h6>
                                    <a href="{{ route('toko.show', array_filter(['toko' => $toko, 'kategori' => $kategoriAktif?->id])) }}"
                                        class="theme-btn border bg-white rounded py-2 px-3 theme3-clr">
                                        <span class="theme3-clr">Lihat Menu</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                            <img src="{{ asset('landing/assets/img/icons/offer_2.png') }}" alt="Gambar makanan"> Rating {{ number_format((float) $toko->rating, 1, ',', '.') }}
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <h6 class="mb-2">
                                <a href="{{ route('toko.show', array_filter(['toko' => $toko, 'kategori' => $kategoriAktif?->id])) }}" class="text-black link-effect">{{ $toko->nama }}</a>
                            </h6>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i
                                            class="fa-solid fa-star"></i></div><span><span class="text-black">{{ number_format((float) $toko->rating, 1, ',', '.') }}</span>
                                        ({{ $toko->menus_count }})</span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> Estimasi {{ $toko->estimasi_menit }} menit
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> {{ $toko->alamat }}
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <h5 class="text-black mb-3">
                        @if ($kategoriAktif)
                            Belum ada toko dengan menu {{ $kategoriAktif->nama }} yang tersedia.
                        @else
                            Belum ada toko yang tersedia.
                        @endif
                    </h5>
                    @if ($kategoriAktif)
                    <a href="{{ route('toko.index') }}" class="theme-btn py-2 px-3">Tampilkan semua toko</a>
                    @endif
                </div>
                @endforelse
            </div>
            <div class="mt-40">
                {{ $tokos->links() }}
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-chess.png') }}" alt="Gambar makanan"
            class="position-absolute top-0 end-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none">
    </section>

@endsection

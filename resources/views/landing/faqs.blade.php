@extends('landing.layouts.landing-inner')

@section('title', 'Jajanin')

@section('content')


    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Tanya Jawab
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
                        Tanya Jawab
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-1/home-shape-start.png') }}" alt="Gambar Jajanin" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/assets/img/home-1/home-shape-end.png') }}" alt="Gambar Jajanin"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!--- Faq Section -->
    <section class="faq-section position-relative z-1 fix section-padding">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="accordion accordion-custom-wrapper d-flex flex-column gap-3 me-xl-5"
                        id="accordionExample">
                        <div class="accordion-item bg-transparent wow fadeInUp" data-wow-delay=".3s">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button bg-transparent" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    Bagaimana cara memesan secara online?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="fs-16">
                                        Pilih menu favorit Anda, lalu lanjut ke pembayaran.
                                        Anda bisa memilih pengiriman atau ambil sendiri
                                        sebelum mengonfirmasi pesanan. Setelah dikonfirmasi, Anda akan menerima
                                        notifikasi dengan rincian pesanan
                                        Anda.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item bg-transparent wow fadeInUp" data-wow-delay=".5s">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button bg-transparent collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                    aria-controls="collapseTwo">
                                    Jam berapa pengiriman tersedia?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="fs-16">
                                        Pilih menu favorit Anda, lalu lanjut ke pembayaran.
                                        Anda bisa memilih pengiriman atau ambil sendiri
                                        sebelum mengonfirmasi pesanan. Setelah dikonfirmasi, Anda akan menerima
                                        notifikasi dengan rincian pesanan
                                        Anda.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item bg-transparent wow fadeInUp" data-wow-delay=".6s">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button bg-transparent collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                    aria-controls="collapseThree">
                                    Apakah ada pesanan minimum untuk pengiriman?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="fs-16">
                                        Pilih menu favorit Anda, lalu lanjut ke pembayaran.
                                        Anda bisa memilih pengiriman atau ambil sendiri
                                        sebelum mengonfirmasi pesanan. Setelah dikonfirmasi, Anda akan menerima
                                        notifikasi dengan rincian pesanan
                                        Anda.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item bg-transparent wow fadeInUp" data-wow-delay=".7s">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button bg-transparent collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                    aria-controls="collapseFour">
                                    Bisakah saya menyesuaikan pesanan?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="fs-16">
                                        Pilih menu favorit Anda, lalu lanjut ke pembayaran.
                                        Anda bisa memilih pengiriman atau ambil sendiri
                                        sebelum mengonfirmasi pesanan. Setelah dikonfirmasi, Anda akan menerima
                                        notifikasi dengan rincian pesanan
                                        Anda.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item bg-transparent wow fadeInUp" data-wow-delay=".7s">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button bg-transparent collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                    aria-controls="collapseFive">
                                    Metode pembayaran apa saja yang diterima?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="fs-16">
                                        Pilih menu favorit Anda, lalu lanjut ke pembayaran.
                                        Anda bisa memilih
                                        pengiriman atau ambil sendiri
                                        sebelum mengonfirmasi pesanan. Setelah dikonfirmasi, Anda akan menerima
                                        notifikasi dengan
                                        rincian pesanan Anda.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item bg-transparent wow fadeInUp" data-wow-delay=".7s">
                            <h2 class="accordion-header" id="headingSix">
                                <button class="accordion-button bg-transparent collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                    aria-controls="collapseSix">
                                    Bagaimana cara melacak pesanan saya?
                                </button>
                            </h2>
                            <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="fs-16">
                                        Pilih menu favorit Anda, lalu lanjut ke pembayaran.
                                        Anda bisa memilih
                                        pengiriman atau ambil sendiri
                                        sebelum mengonfirmasi pesanan. Setelah dikonfirmasi, Anda akan menerima
                                        notifikasi dengan
                                        rincian pesanan Anda.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item bg-transparent wow fadeInUp" data-wow-delay=".7s">
                            <h2 class="accordion-header" id="headingSeven">
                                <button class="accordion-button bg-transparent collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                    aria-controls="collapseSeven">
                                    Bisakah saya menjadwalkan pesanan terlebih dahulu?
                                </button>
                            </h2>
                            <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="fs-16">
                                        Pilih menu favorit Anda, lalu lanjut ke pembayaran.
                                        Anda bisa memilih
                                        pengiriman atau ambil sendiri
                                        sebelum mengonfirmasi pesanan. Setelah dikonfirmasi, Anda akan menerima
                                        notifikasi dengan
                                        rincian pesanan Anda.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item bg-transparent wow fadeInUp" data-wow-delay=".7s">
                            <h2 class="accordion-header" id="headingEight">
                                <button class="accordion-button bg-transparent collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                    aria-controls="collapseEight">
                                    Apa yang harus saya lakukan jika ada masalah dengan pesanan?
                                </button>
                            </h2>
                            <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="fs-16">
                                        Pilih menu favorit Anda, lalu lanjut ke pembayaran.
                                        Anda bisa memilih
                                        pengiriman atau ambil sendiri
                                        sebelum mengonfirmasi pesanan. Setelah dikonfirmasi, Anda akan menerima
                                        notifikasi dengan
                                        rincian pesanan Anda.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="faq-quote-wrap wow fadeInDown" data-wow-delay=".4s">
                        <h4 class="mb-3 wow fadeInUp" data-wow-delay="0.2s">Minta Penawaran</h4>
                        <div class="d-flex flex-column gap-4">
                            <input type="text" placeholder="Nama Anda">
                            <input type="text" placeholder="Email">
                            <textarea name="message" rows="3" placeholder="Pesan"></textarea>
                            <div>
                                <button type="button" class="theme-btn fs-14 text-white fw-semibold text-uppercase">Minta
                                    Penawaran</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-chess.png') }}" alt="Gambar Jajanin"
            class="position-absolute top-0 end-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none">
    </section>

@endsection

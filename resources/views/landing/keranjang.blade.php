@extends('landing.layouts.landing-inner')

@section('title', 'Jajanin')

@section('content')


    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Halaman Keranjang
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
                        Halaman Keranjang
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-1/home-shape-start.png') }}" alt="Gambar Jajanin" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/assets/img/home-1/home-shape-end.png') }}" alt="Gambar Jajanin"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!--- SHop Section -->
    <section class="shop-section position-relative z-1 fix section-padding">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-9">
                    <div class="table-cart-inner p-xxl-4 p-xl-4 p-3">
                        <div class="table-responsive">
                            <table class="table m-0 align-middle table-borderless">
                                <thead>
                                    <tr>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Menu</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Harga</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Jumlah</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Subtotal</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Hapus</div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border overflow-hidden rounded">
                                        <td class="p-3">
                                            <a href="{{ route('checkout.index') }}" class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('landing/assets/img/home-1/popular-items1.jpg') }}" alt="Gambar Nasi Goreng Spesial"
                                                    class="border rounded-2">
                                                <h5 class="text-black max-w-180 fw-500">Nasi Goreng Spesial</h5>
                                            </a>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="theme-clr fw-500">Rp 25.000</h5>
                                        </td>
                                        <td class="p-3">
                                            <div class="wow fadeInUp" data-wow-delay="0.7s">
                                                <div class="quantity-wrapper d-inline-flex align-items-center">
                                                    <button type="button" class="quantityDecrement">-</button>
                                                    <input type="text" value="1" readonly>
                                                    <button type="button" class="quantityIncrement">+</button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="p-3 theme-clr fw-500">Rp 25.000</h5>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="text-center btn p-0 border-0"><i
                                                    class="fa-solid fa-xmark"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="border overflow-hidden rounded">
                                        <td class="p-3">
                                            <a href="{{ route('checkout.index') }}" class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('landing/assets/img/home-1/popular-items3.jpg') }}" alt="Gambar Ayam Geprek"
                                                    class="border rounded-2">
                                                <h5 class="text-black max-w-180 fw-500">Ayam Geprek</h5>
                                            </a>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="theme-clr fw-500">Rp 18.000</h5>
                                        </td>
                                        <td class="p-3">
                                            <div class="wow fadeInUp" data-wow-delay="0.7s">
                                                <div class="quantity-wrapper d-inline-flex align-items-center">
                                                    <button type="button" class="quantityDecrement">-</button>
                                                    <input type="text" value="2" readonly>
                                                    <button type="button" class="quantityIncrement">+</button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="p-3 theme-clr fw-500">Rp 36.000</h5>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="text-center btn p-0 border-0"><i
                                                    class="fa-solid fa-xmark"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="border overflow-hidden rounded">
                                        <td class="p-3">
                                            <a href="{{ route('checkout.index') }}" class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('landing/assets/img/home-1/popular-items4.jpg') }}" alt="Gambar Mie Ayam Bakso"
                                                    class="border rounded-2">
                                                <h5 class="text-black max-w-180 fw-500">Mie Ayam Bakso</h5>
                                            </a>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="theme-clr fw-500">Rp 20.000</h5>
                                        </td>
                                        <td class="p-3">
                                            <div class="wow fadeInUp" data-wow-delay="0.7s">
                                                <div class="quantity-wrapper d-inline-flex align-items-center">
                                                    <button type="button" class="quantityDecrement">-</button>
                                                    <input type="text" value="1" readonly>
                                                    <button type="button" class="quantityIncrement">+</button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="p-3 theme-clr fw-500">Rp 20.000</h5>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="text-center btn p-0 border-0"><i
                                                    class="fa-solid fa-xmark"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="border overflow-hidden rounded">
                                        <td class="p-3">
                                            <a href="{{ route('checkout.index') }}" class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('landing/assets/img/home-1/popular-items5.jpg') }}" alt="Gambar Es Teh Jumbo"
                                                    class="border rounded-2">
                                                <h5 class="text-black max-w-180 fw-500">Es Teh Jumbo</h5>
                                            </a>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="theme-clr fw-500">Rp 8.000</h5>
                                        </td>
                                        <td class="p-3">
                                            <div class="wow fadeInUp" data-wow-delay="0.7s">
                                                <div class="quantity-wrapper d-inline-flex align-items-center">
                                                    <button type="button" class="quantityDecrement">-</button>
                                                    <input type="text" value="3" readonly>
                                                    <button type="button" class="quantityIncrement">+</button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="p-3 theme-clr fw-500">Rp 24.000</h5>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="text-center btn p-0 border-0"><i
                                                    class="fa-solid fa-xmark"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="border overflow-hidden rounded">
                                        <td class="p-3">
                                            <a href="{{ route('checkout.index') }}" class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('landing/assets/img/home-1/popular-items6.jpg') }}" alt="Gambar Martabak Manis"
                                                    class="border rounded-2">
                                                <h5 class="text-black max-w-180 fw-500">Martabak Manis</h5>
                                            </a>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="theme-clr fw-500">Rp 30.000</h5>
                                        </td>
                                        <td class="p-3">
                                            <div class="wow fadeInUp" data-wow-delay="0.7s">
                                                <div class="quantity-wrapper d-inline-flex align-items-center">
                                                    <button type="button" class="quantityDecrement">-</button>
                                                    <input type="text" value="1" readonly>
                                                    <button type="button" class="quantityIncrement">+</button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="p-3 theme-clr fw-500">Rp 30.000</h5>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="text-center btn p-0 border-0"><i
                                                    class="fa-solid fa-xmark"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex align-items-center gap-4 mt-4">
                            <a href="{{ route('menu.index') }}">
                                <h6 class="text-black">Kembali</h6>
                            </a>
                            <button type="button" class="theme-btn rounded-2">
                                Batalkan Pesanan
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="d-flex flex-column gap-3">
                        <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white wow fadeInDown"
                            data-wow-delay="4.s">
                            <h5 class="border-bottom pb-2 mb-3">Kode Kupon</h5>
                            <input type="text" placeholder="Masukkan kode kupon" class="mb-3">
                            <button type="button" class="theme-btn justify-content-center w-100 btn-outline-theme">
                                Terapkan Kupon
                            </button>
                        </div>
                        <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white wow fadeInDown"
                            data-wow-delay="6.s">
                            <h5 class="border-bottom pb-2 mb-3">Ringkasan Pesanan</h5>
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Diskon</span>
                                    <span class="fs-16 text-black fw-medium">Rp 20.000</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Pengiriman</span>
                                    <span class="fs-16 text-black fw-medium">Rp 2.000</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Pajak</span>
                                    <span class="fs-16 text-black fw-medium">Rp 2.980</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Total</span>
                                    <span class="fs-16 text-black fw-medium">Rp 119.980</span>
                                </div>
                            </div>
                        </div>
                        <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white wow fadeInDown"
                            data-wow-delay="8.s">
                            <h5 class="border-bottom pb-2 mb-3">Metode Pembayaran</h5>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                <button type="button" class="btn p-0 border rounded-2 w-44px h-40px">
                                    <img width="30" height="30" src="{{ asset('landing/assets/img/icons/payment.png') }}" alt="Metode pembayaran">
                                </button>
                                <button type="button" class="btn p-0 border rounded-2 w-44px h-40px">
                                    <img width="30" height="30" src="{{ asset('landing/assets/img/icons/payment.png') }}" alt="Metode pembayaran">
                                </button>
                                <button type="button" class="btn p-0 border rounded-2 w-44px h-40px">
                                    <img width="30" height="30" src="{{ asset('landing/assets/img/icons/payment.png') }}" alt="Metode pembayaran">
                                </button>
                                <button type="button" class="btn p-0 border rounded-2 w-44px h-40px">
                                    <img width="30" height="30" src="{{ asset('landing/assets/img/icons/payment.png') }}" alt="Metode pembayaran">
                                </button>
                                <button type="button" class="btn p-0 border rounded-2 w-44px h-40px">
                                    <img width="30" height="30" src="{{ asset('landing/assets/img/icons/payment.png') }}" alt="Metode pembayaran">
                                </button>
                            </div>
                            <a href="{{ route('checkout.index') }}" class="theme-btn text-center justify-content-center w-100">
                                Lanjut ke Pembayaran
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-pasta.png') }}" alt="Gambar Jajanin"
            class="position-absolute bottom-0 pb-100 end-0 float-bob-y mt-4 z-n1 d-sm-block d-none">
    </section>


@endsection

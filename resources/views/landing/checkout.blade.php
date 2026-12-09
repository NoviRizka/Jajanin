@extends('landing.layouts.app')

@section('title', 'Checkout | Jajanin')

@section('content')


    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Checkout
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
                        <a href="{{ route('keranjang.index') }}">
                            Keranjang
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        Checkout
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-1/home-shape-start.png') }}" alt="Gambar Jajanin" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/assets/img/home-1/home-shape-end.png') }}" alt="Gambar Jajanin"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <section class="contact-section fix section-padding position-relative">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-7 col-lg-7">
                    <div class="section-title-style mb-30">
                        <h2 class="wow fadeInUp mb-sm-3 fw-bold fs-32 mb-2 white-clr text-black lh-1 fw-semibold text-capitalize"
                            data-wow-delay=".4s">
                            Data Pengiriman
                        </h2>
                        <p class="fs-16 wow fadeInUp" data-wow-delay="0.6s">
                            Lengkapi alamat dan nomor HP untuk menyelesaikan pesanan Anda.
                        </p>
                    </div>
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('pesanan.checkout.store') }}" class="billing-form reservation-form p-0">
                        @csrf
                        <div class="row g-lg-4 g-3">
                            <div class="col-sm-12">
                                <div class="form-group m-0">
                                    <input type="text" name="alamat_kirim" value="{{ old('alamat_kirim', auth()->user()->alamat) }}" placeholder="Alamat pengiriman">
                                </div>
                                @error('alamat_kirim') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group m-0">
                                    <input type="text" name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp) }}" placeholder="Nomor HP">
                                </div>
                                @error('no_hp') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group m-0">
                                    <textarea name="catatan" rows="3" placeholder="Catatan (opsional)">{{ old('catatan') }}</textarea>
                                </div>
                                @error('catatan') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group m-0">
                                    <select name="metode_bayar" class="form-control">
                                        <option value="cod" @selected(old('metode_bayar') === 'cod')>Bayar di Tempat (COD)</option>
                                        <option value="transfer" @selected(old('metode_bayar') === 'transfer')>Transfer Bank</option>
                                    </select>
                                </div>
                                @error('metode_bayar') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-sm-12 mt-4">
                                <button type="submit" class="theme-btn px-4 rounded-2">
                                    Buat Pesanan <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-xl-5 col-lg-5">
                    <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white">
                        <h5 class="border-bottom pb-2 mb-3">Ringkasan Pesanan</h5>
                        <div class="d-flex flex-column gap-2">
                            @foreach ($cartItems as $item)
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fs-16 text-color">{{ $item['menu']->nama }} x{{ $item['qty'] }}</span>
                                <span class="fs-16 text-black fw-medium">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fs-16 text-color">Subtotal</span>
                                <span class="fs-16 text-black fw-medium">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fs-16 text-color">Diskon</span>
                                <span class="fs-16 text-black fw-medium">Rp {{ number_format($discount, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fs-16 text-color">Pengiriman</span>
                                <span class="fs-16 text-black fw-medium">Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fs-16 text-color">Pajak</span>
                                <span class="fs-16 text-black fw-medium">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fs-16 text-color">Total</span>
                                <span class="fs-16 text-black fw-medium">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('keranjang.index') }}" class="theme-btn justify-content-center w-100 btn-outline-theme mt-3">
                        Kembali ke Keranjang
                    </a>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-pasta.png') }}" alt="Gambar Jajanin"
            class="position-absolute bottom-0 pb-100 end-0 float-bob-y mt-4 z-n1 d-sm-block d-none">
    </section>


@endsection

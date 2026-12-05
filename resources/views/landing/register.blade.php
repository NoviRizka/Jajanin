@extends('landing.layouts.landing-inner')

@section('title', 'Daftar | Jajanin')

@section('content')

    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Daftar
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
                        Daftar
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-1/home-shape-start.png') }}" alt="Gambar Jajanin" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/assets/img/home-1/home-shape-end.png') }}" alt="Gambar Jajanin"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- contact hero start -->
    <section class="contact-section fix section-padding position-relative">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-5 col-lg-6">
                    <div class="wow fadeInUp" data-wow-delay="0.9s">
                        <div class="section-title-style mb-30">
                            <h2 class="wow fadeInUp mb-sm-3 fw-bold fs-32 mb-2 white-clr text-black lh-1 fw-semibold text-capitalize text-capitalize"
                                data-wow-delay=".4s">
                                Daftar
                            </h2>
                            <p class="fs-16 wow fadeInUp" data-wow-delay="0.6s">
                                Buat akun Jajanin untuk mulai memesan makanan favoritmu.
                            </p>
                        </div>
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif
                        <form method="POST" action="{{ route('register.store') }}" class="billing-form reservation-form p-0">
                            @csrf
                            <div class="row g-lg-4 g-3">
                                <div class="col-sm-12">
                                    <div class="form-group m-0">
                                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap">
                                    </div>
                                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group m-0">
                                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email">
                                    </div>
                                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group m-0">
                                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Nomor HP">
                                    </div>
                                    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group m-0">
                                        <input type="password" name="password" placeholder="Kata sandi">
                                    </div>
                                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group m-0">
                                        <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi">
                                    </div>
                                    @error('password_confirmation') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-sm-12 mt-4">
                                    <button type="submit" class="theme-btn px-4 rounded-2">
                                        Daftar <i class="fa-solid fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                        <p class="fs-16 mt-4">
                            Sudah punya akun? <a href="{{ route('login') }}" class="theme-clr">Masuk</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-pasta.png') }}" alt="Gambar Jajanin"
            class="position-absolute top-40 end-0 float-bob-y z-n1 d-sm-block d-none">
        <img src="{{ asset('landing/assets/img/inner-global-left.png') }}" alt="Gambar Jajanin"
            class="position-absolute bottom-0 start-0 float-bob-y pt-5 z-n1 d-sm-block d-none">
    </section>

@endsection

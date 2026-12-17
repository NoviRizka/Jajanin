@extends('landing.layouts.app')

@section('title', 'Pesanan Saya | Jajanin')

@section('content')


    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Pesanan Saya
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
                        Pesanan Saya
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
                <div class="col-lg-12">
                    <div class="table-cart-inner p-xxl-4 p-xl-4 p-3">
                        <div class="table-responsive">
                            <table class="table m-0 align-middle table-borderless">
                                <thead>
                                    <tr>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Kode Pesanan</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Toko</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Tanggal</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Total</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Status</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Aksi</div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pesanans as $pesanan)
                                    <tr class="border overflow-hidden rounded">
                                        <td class="p-3">
                                            <h5 class="text-black max-w-180 fw-500">{{ $pesanan->kode_pesanan }}</h5>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="text-black fw-500">{{ $pesanan->toko->nama ?? '-' }}</h5>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="text-black fw-500">{{ $pesanan->created_at->format('d/m/Y H:i') }}</h5>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="theme-clr fw-500">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</h5>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="theme-clr fw-500 text-capitalize">{{ $pesanan->status }}</h5>
                                        </td>
                                        <td class="p-3">
                                            <a href="{{ route('pesanan.show', $pesanan->id) }}" class="theme-btn py-2 px-3">
                                                Detail
                                            </a>
                                            @if ($pesanan->status !== 'dibatalkan')
                                            <a href="{{ route('pesanan.show', $pesanan->id) }}?struk=1" class="theme-btn py-2 px-3">
                                                Struk
                                            </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="6" class="text-center py-4">Belum ada pesanan.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $pesanans->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-pasta.png') }}" alt="Gambar Jajanin"
            class="position-absolute bottom-0 pb-100 end-0 float-bob-y mt-4 z-n1 d-sm-block d-none">
    </section>


@endsection

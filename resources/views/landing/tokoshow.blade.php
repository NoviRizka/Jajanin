@extends('landing.layouts.app')

@section('title', 'Jajanin')

@section('content')


    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    {{ $toko->nama }}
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
                        <a href="{{ route('toko.index') }}">
                            Daftar Toko
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        {{ $toko->nama }}
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-1/home-shape-start.png') }}" alt="Gambar makanan" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/assets/img/home-1/home-shape-end.png') }}" alt="Gambar makanan"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Toko Detail Section start -->
    <section class="restaurant-section position-relative section-padding fix">
        <div class="container">
            <div class="row g-4 align-items-center mb-40">
                <div class="col-lg-5">
                    <div class="thumb rounded-12 position-relative">
                        <img src="{{ $toko->gambar_url ?? asset('landing/assets/img/home-1/restaurant-thumb1.jpg') }}" alt="Gambar makanan" class="w-100 rounded-12">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="cont">
                        <h3 class="mb-2 text-black fw-semibold">{{ $toko->nama }}</h3>
                        <p class="fs-16 text-clr mb-3">{{ $toko->deskripsi }}</p>
                        <div class="d-flex gap-2 align-items-center mb-2">
                            <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i
                                        class="fa-solid fa-star"></i></div><span><span class="text-black">{{ number_format((float) $toko->rating, 1, ',', '.') }}</span>
                                    ({{ $toko->menus->count() }} menu)</span>
                            </div>
                            <span class=""
                                style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                            <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                <i class="fa-regular fa-clock"></i> Estimasi {{ $toko->estimasi_menit }} menit
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 fs-14 text-clr mb-2">
                            <i class="fa-solid fa-location-dot"></i> {{ $toko->alamat }}
                        </div>
                        <div class="d-flex align-items-center gap-2 fs-14 text-clr mb-2">
                            <i class="fa-regular fa-clock"></i> Buka {{ $toko->jam_buka }} - {{ $toko->jam_tutup }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-title-style1 mb-40">
                <div class="d-flex flex-column gap-2">
                    <h3 class="wow fadeInUp white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                        Menu dari {{ $toko->nama }}
                    </h3>
                    <span class="w-32px section-badge1"></span>
                </div>
            </div>
            @if ($kategoriAktif)
            <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                <span class="fs-18 text-black">Kategori: <strong class="theme-clr">{{ $kategoriAktif->nama }}</strong></span>
                <a href="{{ route('toko.show', $toko) }}" class="theme-btn py-2 px-3">
                    <i class="fa-solid fa-xmark"></i> Tampilkan semua menu
                </a>
            </div>
            @endif
            <div class="row g-4">
                @forelse ($toko->menus as $menu)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="thumb rounded-top-3 d-block position-relative">
                            <img src="{{ $menu->gambar_url }}" alt="Gambar makanan" class="w-100"
                                data-bs-toggle="modal" data-bs-target="#exampleModal"
                                data-id="{{ $menu->id }}"
                                data-nama="{{ $menu->nama }}"
                                data-deskripsi="{{ $menu->deskripsi }}"
                                data-harga="{{ (int) $menu->harga }}"
                                data-gambar="{{ $menu->gambar_url }}">
                        </div>
                        <div class="cont py-3 px-xxl-4 px-3">
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i
                                            class="fa-solid fa-star"></i></div><span><span
                                            class="text-black">{{ number_format((float) $toko->rating, 1, ',', '.') }}</span></span>
                                </div>
                                <span class=""
                                    style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                    <i class="fa-regular fa-clock"></i> {{ $menu->kategori->nama ?? 'Menu' }}
                                </div>
                            </div>
                            <h6 class="mb-2"><a href="#" class="text-black link-effect"
                                    data-bs-toggle="modal" data-bs-target="#exampleModal"
                                    data-id="{{ $menu->id }}"
                                    data-nama="{{ $menu->nama }}"
                                    data-deskripsi="{{ $menu->deskripsi }}"
                                    data-harga="{{ (int) $menu->harga }}"
                                    data-gambar="{{ $menu->gambar_url }}">{{ $menu->nama }}</a>
                            </h6>
                            <p class="d-block text-clr fs-15 mb-2 lh-1">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                            <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                <i class="fa-solid fa-location-dot"></i> {{ $toko->alamat }}
                            </div>
                            <button type="button" class="theme-btn py-2 px-3 mt-3"
                                data-bs-toggle="modal" data-bs-target="#exampleModal"
                                data-id="{{ $menu->id }}"
                                data-nama="{{ $menu->nama }}"
                                data-deskripsi="{{ $menu->deskripsi }}"
                                data-harga="{{ (int) $menu->harga }}"
                                data-gambar="{{ $menu->gambar_url }}">
                                <i class="fa-solid fa-plus"></i> Tambah
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <p class="text-center py-4">Menu belum tersedia.</p>
                </div>
                @endforelse
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-pasta.png') }}" alt="Gambar makanan"
            class="position-absolute top-0 end-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none">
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
                                <h3 class="mb-2 fw-semibold" id="modalMenuNama">Menu</h3>
                                <p class="fs-16 text-clr mb-lg-4 mb-3" id="modalMenuDeskripsi"></p>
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

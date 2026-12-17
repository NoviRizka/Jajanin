@extends('landing.layouts.app')

@section('title', 'Detail Pesanan | Jajanin')

@if ($pesanan->metode_bayar === 'midtrans' && $pesanan->status === 'menunggu')
    @push('scripts')
        <script
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('services.midtrans.client_key') }}"
        ></script>
    @endpush
@endif

@section('content')


    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Detail Pesanan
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
                        <a href="{{ route('pesanan.index') }}">
                            Pesanan Saya
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        {{ $pesanan->kode_pesanan }}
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
                <div class="col-lg-8">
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
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pesanan->details as $detail)
                                    <tr class="border overflow-hidden rounded">
                                        <td class="p-3">
                                            <h5 class="text-black max-w-180 fw-500">{{ $detail->menu->nama ?? '-' }}</h5>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="theme-clr fw-500">Rp {{ number_format($detail->harga, 0, ',', '.') }}</h5>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="text-black fw-500">{{ $detail->jumlah }}</h5>
                                        </td>
                                        <td class="p-3">
                                            <h5 class="theme-clr fw-500">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</h5>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="4" class="text-center py-4">Belum ada detail menu.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex align-items-center gap-4 mt-4">
                            <a href="{{ route('pesanan.index') }}">
                                <h6 class="text-black">Kembali</h6>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex flex-column gap-3">
                        <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white">
                            <h5 class="border-bottom pb-2 mb-3">Informasi Pesanan</h5>
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Kode</span>
                                    <span class="fs-16 text-black fw-medium">{{ $pesanan->kode_pesanan }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Toko</span>
                                    <span class="fs-16 text-black fw-medium">{{ $pesanan->toko->nama ?? '-' }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Status</span>
                                    <span class="fs-16 text-black fw-medium text-capitalize">{{ $pesanan->status }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Metode Bayar</span>
                                    <span class="fs-16 text-black fw-medium text-uppercase">{{ $pesanan->metode_bayar }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Total</span>
                                    <span class="fs-16 text-black fw-medium">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span>
                                </div>
                                @if ($pesanan->metode_bayar === 'midtrans' && $pesanan->status === 'menunggu')
                                <button type="button" id="bayar-sekarang-btn" class="theme-btn justify-content-center w-100 mt-2">
                                    Bayar Sekarang
                                </button>
                                <button type="button" id="cek-status-btn" class="theme-btn justify-content-center w-100 mt-2">
                                    Cek Status Pembayaran
                                </button>
                                <div id="cek-status-message" class="fs-14 text-danger mt-1 d-none"></div>
                                @endif
                                @if ($pesanan->status !== 'dibatalkan')
                                <button type="button" id="btn-lihat-struk" class="theme-btn justify-content-center w-100 mt-2"
                                    data-bs-toggle="modal" data-bs-target="#modalStruk">
                                    Lihat Struk
                                </button>
                                @endif
                            </div>
                        </div>
                        <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white">
                            <h5 class="border-bottom pb-2 mb-3">Alamat Kirim</h5>
                            <p class="fs-16 text-color mb-2">{{ $pesanan->alamat_kirim }}</p>
                            <p class="fs-16 text-color mb-0">HP: {{ $pesanan->no_hp }}</p>
                            @if ($pesanan->catatan)
                            <p class="fs-16 text-color mb-0 mt-2">Catatan: {{ $pesanan->catatan }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-pasta.png') }}" alt="Gambar Jajanin"
            class="position-absolute bottom-0 pb-100 end-0 float-bob-y mt-4 z-n1 d-sm-block d-none">
    </section>

    @if ($pesanan->status !== 'dibatalkan')
        @include('partials.struk-modal', ['pesanan' => $pesanan, 'tema' => 'landing'])
    @endif

@endsection

@push('scripts')
@if ($pesanan->metode_bayar === 'midtrans' && $pesanan->status === 'menunggu')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const payBtn = document.getElementById('bayar-sekarang-btn');
    const checkBtn = document.getElementById('cek-status-btn');
    const checkMessage = document.getElementById('cek-status-message');

    if (!payBtn && !checkBtn) {
        return;
    }

    const pesananId = {{ (int) $pesanan->id }};
    const csrfToken = @json(csrf_token());
    const detailUrl = @json(route('pesanan.show', $pesanan->id));

    function showCheckMessage(message) {
        if (!checkMessage) {
            return;
        }

        checkMessage.textContent = message;
        checkMessage.classList.remove('d-none');
    }

    async function syncMidtransStatus(triggerBtn) {
        if (triggerBtn) {
            triggerBtn.disabled = true;
        }

        if (checkMessage) {
            checkMessage.classList.add('d-none');
        }

        try {
            const response = await fetch(@json(route('checkout.midtrans-status')), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    pesanan_id: pesananId,
                }),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Gagal memeriksa status pembayaran.');
            }

            window.location.href = data.redirect_url || detailUrl;
        } catch (err) {
            console.error('Gagal sinkronisasi status Midtrans:', err);

            if (triggerBtn) {
                showCheckMessage(err.message || 'Gagal memeriksa status pembayaran.');
                triggerBtn.disabled = false;
            } else {
                window.location.href = detailUrl;
            }
        }
    }

    if (checkBtn) {
        checkBtn.addEventListener('click', function () {
            syncMidtransStatus(checkBtn);
        });
    }

    if (!payBtn) {
        return;
    }

    payBtn.addEventListener('click', async function () {
        payBtn.disabled = true;

        try {
            const response = await fetch(@json(route('checkout.snap-token')), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                },
                body: new URLSearchParams({
                    pesanan_id: String(pesananId),
                }).toString(),
            });

            const data = await response.json();

            if (!response.ok || !data.token) {
                throw new Error(data.message || 'Gagal mengambil Snap token dari server.');
            }

            window.snap.pay(data.token, {
                onSuccess: function (result) {
                    console.log('Midtrans Success:', result);
                    syncMidtransStatus();
                },
                onPending: function (result) {
                    console.log('Midtrans Pending:', result);
                    syncMidtransStatus();
                },
                onError: function (result) {
                    console.error('Midtrans Error:', result);
                    popup.alert('Pembayaran gagal diproses. Silakan coba lagi.', 'error', 'Pembayaran Gagal');
                    payBtn.disabled = false;
                },
                onClose: function () {
                    payBtn.disabled = false;
                },
            });
        } catch (err) {
            console.error(err);
            popup.alert(err.message || 'Terjadi kesalahan saat memproses pembayaran.', 'error', 'Pembayaran Gagal');
            payBtn.disabled = false;
        }
    });
});
</script>
@endif
@endpush

@extends('landing.layouts.app')

@section('title', 'Checkout | Jajanin')

@push('scripts')
    <script
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}"
    ></script>
@endpush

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
                    <form id="checkout-form" method="POST" action="{{ route('pesanan.checkout.store') }}" class="billing-form reservation-form p-0">
                        @csrf
                        <input type="hidden" name="items" id="midtrans-items">
                        <input type="hidden" name="total" id="midtrans-total" value="{{ (int) $total }}">

                        <div class="row g-lg-4 g-3">
                            <div class="col-sm-12">
                                <div class="form-group m-0">
                                    <input type="text" id="alamat_kirim" name="alamat_kirim" value="{{ old('alamat_kirim', auth()->user()->alamat) }}" placeholder="Alamat pengiriman">
                                </div>
                                @error('alamat_kirim') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group m-0">
                                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp) }}" placeholder="Nomor HP">
                                </div>
                                @error('no_hp') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group m-0">
                                    <textarea id="catatan" name="catatan" rows="3" placeholder="Catatan (opsional)">{{ old('catatan') }}</textarea>
                                </div>
                                @error('catatan') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group m-0">
                                    <select id="metode_bayar" name="metode_bayar" class="form-control">
                                        <option value="midtrans" @selected(old('metode_bayar', 'midtrans') === 'midtrans')>Bayar Online (Midtrans Snap)</option>
                                        <option value="cod" @selected(old('metode_bayar') === 'cod')>Bayar di Tempat (COD)</option>
                                        <option value="transfer" @selected(old('metode_bayar') === 'transfer')>Transfer Bank</option>
                                    </select>
                                </div>
                                @error('metode_bayar') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-sm-12 mt-4">
                                <button type="submit" id="checkout-submit-btn" class="theme-btn px-4 rounded-2">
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('checkout-form');
    const submitBtn = document.getElementById('checkout-submit-btn');
    const metodeSelect = document.getElementById('metode_bayar');

    @php
        $formattedItems = collect($cartItems ?? [])->map(function ($item, $idx) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $price = isset($item['menu']->harga)
                ? (int) $item['menu']->harga
                : (int) round(((int) ($item['subtotal'] ?? 0)) / $qty);

            return [
                'id' => (string) ($item['menu']->id ?? ('MENU-' . ($idx + 1))),
                'price' => $price,
                'quantity' => $qty,
                'name' => (string) ($item['menu']->nama ?? 'Menu Jajanin'),
            ];
        })->values();

        $extraCharge = (int) ($shipping ?? 0) + (int) ($tax ?? 0) - (int) ($discount ?? 0);
        if ($extraCharge !== 0) {
            $formattedItems->push([
                'id' => $extraCharge > 0 ? 'FEE-ONGKIR-PAJAK' : 'DISKON',
                'price' => $extraCharge,
                'quantity' => 1,
                'name' => $extraCharge > 0 ? 'Ongkir & Pajak' : 'Potongan Diskon',
            ]);
        }
    @endphp

    const midtransItems = @json($formattedItems);
    const midtransTotal = {{ (int) ($total ?? 0) }};

    document.getElementById('midtrans-items').value = JSON.stringify(midtransItems);
    document.getElementById('midtrans-total').value = midtransTotal;

    async function saveOrderBeforeSnap() {
        const formData = new URLSearchParams({
            _token: @json(csrf_token()),
            alamat_kirim: document.getElementById('alamat_kirim').value.trim(),
            no_hp: document.getElementById('no_hp').value.trim(),
            catatan: document.getElementById('catatan').value.trim(),
            metode_bayar: 'midtrans',
        });

        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': @json(csrf_token()),
                'Accept': 'application/json, text/html',
                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
            },
            body: formData.toString(),
        });

        if (!response.ok) {
            throw new Error('Gagal menyimpan pesanan ke database. Periksa alamat dan nomor HP.');
        }
    }

    async function syncMidtransStatus(result) {
        try {
            const response = await fetch(@json(route('checkout.midtrans-status')), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': @json(csrf_token()),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    order_id: result.order_id ?? null,
                    transaction_status: result.transaction_status ?? 'pending',
                }),
            });

            const data = await response.json();
            window.location.href = data.redirect_url || @json(route('pesanan.index'));
        } catch (err) {
            console.error('Gagal sinkronisasi status Midtrans:', err);
            window.location.href = @json(route('pesanan.index'));
        }
    }

    form.addEventListener('submit', async function (e) {
        if (metodeSelect.value !== 'midtrans') {
            return;
        }

        e.preventDefault();

        const alamatInput = document.getElementById('alamat_kirim').value.trim();
        const phoneInput = document.getElementById('no_hp').value.trim();

        if (!alamatInput) {
            alert('Alamat pengiriman wajib diisi.');
            return;
        }

        if (!phoneInput) {
            alert('Nomor HP wajib diisi untuk pembayaran Midtrans.');
            return;
        }

        submitBtn.disabled = true;

        try {
            await saveOrderBeforeSnap();

            const payload = new URLSearchParams({
                name: @json(auth()->user()->name ?? auth()->user()->nama ?? 'Pelanggan Jajanin'),
                email: @json(auth()->user()->email ?? 'pelanggan@example.com'),
                phone: phoneInput,
                total: String(midtransTotal),
                items: JSON.stringify(midtransItems),
            });

            const response = await fetch(@json(route('checkout.snap-token')), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': @json(csrf_token()),
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                },
                body: payload.toString(),
            });

            const data = await response.json();

            if (!response.ok || !data.token) {
                throw new Error(data.message || 'Gagal mengambil Snap token dari server.');
            }

            window.snap.pay(data.token, {
                onSuccess: async function (result) {
                    console.log('Midtrans Success:', result);
                    submitBtn.disabled = false;
                    await syncMidtransStatus(result);
                },
                onPending: async function (result) {
                    console.log('Midtrans Pending:', result);
                    submitBtn.disabled = false;
                    await syncMidtransStatus(result);
                },
                onError: function (result) {
                    console.error('Midtrans Error:', result);
                    alert('Pembayaran gagal diproses. Silakan coba lagi.');
                    submitBtn.disabled = false;
                },
                onClose: function () {
                    submitBtn.disabled = false;
                },
            });
        } catch (err) {
            console.error(err);
            alert(err.message || 'Terjadi kesalahan saat memproses pembayaran.');
            submitBtn.disabled = false;
        }
    });
});
</script>
@endpush
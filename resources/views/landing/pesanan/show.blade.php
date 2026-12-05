@extends('landing.layouts.landing-inner')

@section('title', 'Jajanin')

@section('content')

    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h3 class="white-clr fs-1 fw-semibold text-center heading-font mb-2">
                    Lacak Pesanan
                </h3>
                <p class="fs-16 text-white text-center mb-xxl-4 mb-3">
                    Pantau status pengiriman secara langsung
                </p>
                <div
                    class="search-adjust1 bg-white rounded-pill d-flex align-items-center justify-content-between gap-2 max-w-750 mx-auto p-2 mb-md-5 mb-4">
                    <form method="GET" action="{{ route('menu.index') }}" id="formCariAlamat" class="gap-2 d-flex align-items-center bg-white rounded-pill ps-4">
                        <input class="fs-14 w-100 py-2 px-2 border-0" type="text" name="alamat" id="inputAlamat"
                            placeholder="Masukkan nomor pesanan atau nomor telepon">
                    </form>
                    <div class="d-flex align-items-center gap-xl-4 gap-3">

                        <button type="submit" form="formCariAlamat"
                            class="theme-btn py-2 px-3 fw-500 text-capitalize d-center gap-2 rounded-pill">
                            <i class="fa-solid fa-magnifying-glass fs-14"></i> <span
                                class="d-sm-block text-capitalize d-none fs-16 fw-semibold text-white">Cari</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-1/home-shape-start.png') }}" alt="Gambar makanan" class="bread-shape-start position-absolute">
        <img src="{{ asset('landing/assets/img/home-1/home-shape-end.png') }}" alt="Gambar makanan"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Traking order start -->
    <section class="reservation-section fix section-padding position-relative">
        <div class="container">
            <div class="shadow-cus p-lg-5 p-sm-4 p-3">
                <div class="d-flex justify-content-between flex-wrap gap-2 mb-xxl-5 mb-xl-4 mb-3">
                    <div>
                        <h4 class="text-black mb-1 lh-1">Pesanan #JAJANIN896</h4>
                        <span class="text-clr fs-16">Dipesan: 12 Juni 2025 pukul 16.24</span>
                    </div>
                    <div>
                        <h4 class="text-black mb-1 lh-1 fs-20">Estimasi Pengiriman</h4>
                        <span class="text-clr fs-16">12 Juni 2025 pukul 17.13.</span>
                    </div>
                </div>
                <div class="progress-area mb-xxl-5 mb-xl-4 mb-3">
                    <div class="d-flex align-items-end justify-content-between gap-2 mb-2">
                        <h4 class="text-black fw-500 text-capitalize">Progres Pengiriman</h4>
                        <h4 class="text-black fw-500 text-capitalize">34%</h4>
                    </div>
                    <div class="progress">
                        <div class="progress-bar w-50" role="progressbar" aria-valuenow="75" aria-valuemin="0"
                            aria-valuemax="100"></div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 bg-gray-10 rounded py-2 px-3 mb-40">
                    <img src="{{ asset('landing/assets/img/icons/pre-icon.png') }}" alt="Gambar makanan">
                    <div>
                        <h6 class="fw-500 text-black lh-1">Sedang Disiapkan</h6>
                        <span class="fs-14 text-clr">Pesananmu sedang disiapkan.</span>
                    </div>
                </div>
                <h4 class="text-black mb-lg-4 mb-sm-3 mb-2">Riwayat Pesanan</h4>
                <ul class="preparetion-traking">
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 active">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Pesanan Dibuat</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">Pesananmu sudah diterima sistem kami</p>
                            <p class="text-black fs-14 m-0">12 Juni, 16.24</p>
                        </div>
                    </li>
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 active">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Pesanan Dikonfirmasi</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">Kami sudah mengonfirmasi pesanan ke restoran.</p>
                            <p class="text-black fs-14 m-0">12 Juni, 16.24</p>
                        </div>
                    </li>
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 active">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Makanan Disiapkan</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">Restoran sedang menyiapkan makananmu.</p>
                            <p class="text-black fs-14 m-0">12 Juni, 16.24</p>
                        </div>
                    </li>
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Siap Diambil</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">Pesananmu siap diambil kurir.
                            </p>
                            <p class="text-black fs-14 m-0">12 Juni, 16.24</p>
                        </div>
                    </li>
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Sudah Diambil</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">Kurir kami sedang menuju dari restoran.
                            </p>
                            <p class="text-black fs-14 m-0">12 Juni, 16.24</p>
                        </div>
                    </li>
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Sedang Diantar</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">Pesananmu sedang menuju alamatmu.</p>
                            <p class="text-black fs-14 m-0">12 Juni, 16.24</p>
                        </div>
                    </li>
                    <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2">
                        <i class="fa-solid fa-circle fs-20 text-clr"></i>
                        <div>
                            <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Terkirim</h5>
                            <p class="fs-14 text-clr mb-1 lh-1">Pesananmu sudah sampai. Selamat makan!</p>
                            <p class="text-black fs-14 m-0">12 Juni, 16.24</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="traking-order mb-60">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="delivery-box-indetails h-100 shadow-cus rounded wow fadeInUp" data-wow-delay="0.4s">
                            <h5 class="fs-20 text-black fw-semibold mb-xl-3 mb-2">Detail Pengiriman</h5>
                            <div class="d-flex align-items-center gap-2 mb-xl-4 mb-3">
                                <img width="40" height="40" src="{{ asset('landing/assets/img/inner/delivery-thumb01.png') }}" alt="Gambar makanan"
                                    class="rounded-circle">
                                <div>
                                    <h5 class="text-black lh-1 fs-16">Rizky Pratama</h5>
                                    <div class="d-flex align-items-center gap-1 fs-14">
                                        ⭐ 4.6 (50 pengiriman)
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-10 fs-16 text-black rounded py-2 px-3 mb-3">
                                Tugas Saat Ini
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="bg-gray-10 py-2 px-3 rounded w-100">
                                    <span class="fs-14 text-clr d-block lh-1 mb-1">Estimasi Tiba</span>
                                    <span class="text-black fs-16 fw-semibold d-block">Rute</span>
                                </div>
                                <div class="bg-gray-10 py-2 px-3 rounded w-100">
                                    <span class="fs-14 text-clr d-block lh-1 mb-1">Jarak Saat Ini</span>
                                    <span class="text-black fs-16 fw-semibold d-block">Perkiraan</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('contact') }}"
                                    class="h-40px w-100 shadow-cus text-center py-1 px-2 text-black fs-16 fw-500">
                                    Telepon
                                </a>
                                <a href="{{ route('contact') }}"
                                    class="theme-btn w-100 justify-content-center fs-16 fw-500 h-40px">
                                    Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="delivery-box-indetails h-100 shadow-cus rounded wow fadeInUp" data-wow-delay="0.6s">
                            <h5 class="fs-20 text-black fw-semibold mb-xl-3 mb-2">Restoran</h5>
                            <div class="d-flex align-items-center gap-2 mb-xl-4 mb-3">
                                <img width="40" height="40" src="{{ asset('landing/assets/img/inner/delivery-thumb02.png') }}" alt="Gambar makanan"
                                    class="rounded-circle">
                                <div>
                                    <h5 class="text-black lh-1 fs-16">Warung Makan Bu Sari</h5>
                                    <div class="d-flex align-items-center gap-1 fs-14">
                                        ⭐ 4.8 (Rating Tertinggi)
                                    </div>
                                </div>
                            </div>
                            <ul class="bg-gray-10 gap-2 d-flex flex-column fs-16 text-black rounded p-xxl-4 p-3">
                                <li class="d-flex align-items-center gap-1 fs-16 text-black">
                                    <i class="fa-solid fa-circle text-clr"></i> Jl. Gajah Mada No. 12, Semarang
                                </li>
                                <li class="d-flex align-items-center gap-1 fs-16 text-black">
                                    <i class="fa-solid fa-circle text-clr"></i> (217) 555-0113
                                </li>
                                <li class="d-flex align-items-center gap-1 fs-16 text-black">
                                    <i class="fa-solid fa-circle text-clr"></i> Senin sampai Minggu 09.00 sampai 23.00
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="shadow-cus p-lg-5 p-sm-4 p-3">
                <ul class="d-flex flex-column gap-xl-3 gap-2">
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Ringkasan Pesanan
                        <div class="theme-btn rounded-1 h-44px fw-semibold theme-opacity-10 text-capitalize fs-14">
                            <span class="theme-clr">Diproses</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        ID Pesanan:
                        <span>ORD-87494762</span>
                    </li>
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Pembayaran:
                        <span class="text-clr">Dibayar online</span>
                    </li>
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Estimasi pengiriman:
                        <span class="text-clr">2025-07-11 | 19:57 pm</span>
                    </li>
                </ul>
                <div class="border-bottom my-xl-5 my-4"></div>
                <ul class="d-flex flex-column gap-xl-3 gap-2">
                    <li class="d-flex align-items-center justify-content-between fs-20 fw-semibold text-black">
                        Item:
                    </li>
                    <li
                        class="d-flex flex-wrap gap-1 align-items-center justify-content-between fs-16 fw-semibold text-black">
                        <div class="d-flex gap-2">
                            <img width="24" height="24" src="{{ asset('landing/assets/img/inner/traking-item1.png') }}" alt="Gambar makanan"
                                class="rounded-circle">
                            <div>
                                <span class="fs-16 fw-semibold text-black mb-1">Biaya Pengiriman:</span>
                                <span class="fs-14 text-black fw-normal d-block">(1 x Rp 12.500)</span>
                            </div>
                        </div>
                        <span>Rp 12.500</span>
                    </li>
                    <li
                        class="d-flex flex-wrap gap-1 align-items-center justify-content-between fs-16 fw-semibold text-black">
                        <div class="d-flex gap-2">
                            <img width="24" height="24" src="{{ asset('landing/assets/img/inner/traking-item2.png') }}" alt="Gambar makanan"
                                class="rounded-circle">
                            <div>
                                <span class="fs-16 fw-semibold text-black mb-1">Cheeseburger Klasik</span>
                                <span class="fs-14 text-black fw-normal d-block">(2 x Rp 7.990)</span>
                            </div>
                        </div>
                        <span>Rp 12.500</span>
                    </li>
                    <li
                        class="d-flex flex-wrap gap-1 align-items-center justify-content-between fs-16 fw-semibold text-black">
                        <div class="d-flex gap-2">
                            <img width="24" height="24" src="{{ asset('landing/assets/img/inner/traking-item3.png') }}" alt="Gambar makanan"
                                class="rounded-circle">
                            <div>
                                <span class="fs-16 fw-semibold text-black mb-1">Sundae Cokelat Brownie</span>
                                <span class="fs-14 text-black fw-normal d-block">(1 x Rp 3.490)</span>
                            </div>
                        </div>
                        <span>Rp 12.500</span>
                    </li>
                </ul>
                <div class="border-bottom my-xl-5 my-4"></div>
                <ul class="d-flex flex-column gap-xl-3 gap-2">
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Subtotal:
                    </li>
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Biaya Pengiriman:
                        <span>Rp 31.970</span>
                    </li>
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Pajak:
                        <span>Rp 3.000</span>
                    </li>
                    <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Total:
                        <span>Rp 34.970</span>
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/inner-global-pasta.png') }}" alt="Gambar makanan"
            class="position-absolute top-40 end-0 float-bob-y z-n1 d-sm-block d-none">
    </section>

@endsection

@push('scripts')
<script>
        // 📅 Select the DOM elements for calendar dates container, title, and navigation buttons
        const dates = document.querySelector(".dates");
        const header = document.querySelector(".title");
        const nav = document.querySelectorAll("#prev, #next");

        // 🗓️ Array of month names to display in header
        const months = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember",
        ];

        // 📌 Initialize current date information
        let date = new Date();           // Today's full date
        let month = date.getMonth();     // Current month (0-11)
        let year = date.getFullYear();   // Current year (e.g. 2025)

        /**
         * 🛠️ Function to generate and render the calendar for the current month and year
         */
        function renderCalendar() {
            // 🔢 Get the weekday index of the 1st day of the month (0 = Sunday)
            const start = new Date(year, month, 1).getDay();

            // 🔚 Get the last date of the current month (e.g., 31, 30, 28)
            const endDate = new Date(year, month + 1, 0).getDate();

            // 🔚 Get the weekday index of the last date of the month
            const end = new Date(year, month, endDate).getDay();

            // 📆 Get the last date of the previous month
            const endDatePrev = new Date(year, month, 0).getDate();

            // 🧩 Placeholder for the HTML string of date elements
            let datesHtml = "";

            // ◀️ Fill in last few days of the previous month (gray out)
            for (let i = start; i > 0; i--) {
                datesHtml += `<li class="old"><span>${endDatePrev - i + 1}</span></li>`;
            }

            // 🔁 Loop through current month's dates
            for (let i = 1; i <= endDate; i++) {
                // ✅ Highlight today's date
                let className =
                    i === date.getDate() &&
                        month === new Date().getMonth() &&
                        year === new Date().getFullYear()
                        ? ' class="today"'
                        : "";
                datesHtml += `<li${className}><span>${i}</span></li>`;
            }

            // ▶️ Fill in the beginning of the next month (gray out)
            for (let i = end; i < 6; i++) {
                datesHtml += `<li class="old"><span>${i - end + 1}</span></li>`;
            }

            // 🖋️ Inject the generated calendar HTML and header text
            dates.innerHTML = datesHtml;
            header.textContent = `${months[month]} ${year}`;
        }

        /**
         * ⏮️⏭️ Add click event listeners to the Previous and Next buttons
         */
        nav.forEach(nav => {
            nav.addEventListener("click", e => {
                const btnId = e.target.id; // Get the ID of the clicked button

                // ⬅️ If "prev" button clicked and current month is January
                if (btnId === 'prev' && month === 0) {
                    year--;       // Go to previous year
                    month = 11;   // Set month to December
                }
                // ➡️ If "next" button clicked and current month is December
                else if (btnId === 'next' && month === 11) {
                    year++;       // Go to next year
                    month = 0;    // Set month to January
                }
                // 🔁 In all other cases, simply increase or decrease the month
                else {
                    month = (btnId === 'next') ? month + 1 : month - 1;
                }

                // 🧠 Update the `date` object and re-render calendar
                date = new Date(year, month, new Date().getDate());
                year = date.getFullYear();
                month = date.getMonth();

                renderCalendar();
            });
        });

        // 🚀 Initial calendar rendering on page load
        renderCalendar();
    </script>
@endpush

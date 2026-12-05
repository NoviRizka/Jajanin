@extends('landing.layouts.landing-inner')

@section('title', 'Jajanin')

@section('content')

    <!-- Hero section start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('landing/assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Halaman Kontak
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
                        Halaman Kontak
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
                                Hubungi Kami
                            </h2>
                            <p class="fs-16 wow fadeInUp" data-wow-delay="0.6s">
                                Ada pertanyaan, permintaan khusus, atau ingin memesan?
                            </p>
                        </div>
                        <form action="#0" class="billing-form reservation-form p-0">
                            <div class="row g-lg-4 g-3">
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Nama Anda">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Email Anda">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Situs web">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Subjek">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group m-0">
                                        <textarea name="message" rows="4" placeholder="Pesan"></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-12 mt-4">
                                    <button type="button" class="theme-btn px-4 rounded-2">
                                        Kirim Pesan <i class="fa-solid fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6">
                    <div class="ps-xl-4 d-flex flex-column gap-lg-4 gap-3">
                        <div class="card-effect contact-office-item d-flex align-items-sm-center align-items-start wow fadeInUp"
                            data-wow-delay="0.3s">
                            <div class="thumb w-100">
                                <img src="{{ asset('landing/assets/img/inner/contact-office1.jpg') }}" alt="Gambar Jajanin" class="w-100">
                            </div>
                            <div class="content py-2 px-2">
                                <h4 class="text-black fw-semibold mb-1">Kantor Pusat</h4>
                                <p class="fs-16 mb-md-3 mb-2">Jl. Pandanaran No. 45, Semarang, Jawa Tengah 50134</p>
                                <a href="{{ route('contact') }}"
                                    class="text-black fs-18 fw-semibold text-decoration-underline d-block mb-1">
                                    Lihat di peta
                                </a>
                                <a href="javascript:void(0)"
                                    class="d-flex text-call fs-16 fw-500 align-items-center gap-1">
                                    <i class="fa-solid fa-phone"></i> +62 812 3456 7890
                                </a>
                            </div>
                        </div>
                        <div class="card-effect contact-office-item d-flex align-items-sm-center align-items-start wow fadeInUp"
                            data-wow-delay="0.5s">
                            <div class="thumb w-100">
                                <img src="{{ asset('landing/assets/img/inner/contact-office2.png') }}" alt="Gambar Jajanin" class="w-100">
                            </div>
                            <div class="content py-2 px-2">
                                <h4 class="text-black fw-semibold mb-1">Kantor Cabang</h4>
                                <p class="fs-16 mb-md-3 mb-2">Jl. Pasar No. 12, Yogyakarta 55271</p>
                                <a href="{{ route('contact') }}"
                                    class="text-black fs-18 fw-semibold text-decoration-underline d-block mb-1">
                                    Lihat di peta
                                </a>
                                <a href="javascript:void(0)"
                                    class="d-flex text-call fs-16 fw-500 align-items-center gap-1">
                                    <i class="fa-solid fa-phone"></i> +62 812 3456 7890
                                </a>
                            </div>
                        </div>
                        <div class="card-effect contact-office-item d-flex align-items-sm-center align-items-start wow fadeInUp"
                            data-wow-delay="0.9s">
                            <div class="thumb w-100">
                                <img src="{{ asset('landing/assets/img/inner/contact-office3.png') }}" alt="Gambar Jajanin" class="w-100">
                            </div>
                            <div class="content py-2 px-2">
                                <h4 class="text-black fw-semibold mb-1">Kantor Wilayah</h4>
                                <p class="fs-16 mb-md-3 mb-2">Jl. Pemuda No. 88, Semarang, Jawa Tengah 50132</p>
                                <a href="{{ route('contact') }}"
                                    class="text-black fs-18 fw-semibold text-decoration-underline d-block mb-1">
                                    Lihat di peta
                                </a>
                                <a href="javascript:void(0)"
                                    class="d-flex text-call fs-16 fw-500 align-items-center gap-1">
                                    <i class="fa-solid fa-phone"></i> +62 812 3456 7890
                                </a>
                            </div>
                        </div>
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

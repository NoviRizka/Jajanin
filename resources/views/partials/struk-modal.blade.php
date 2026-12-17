{{--
    Modal struk / bukti pesanan, dipakai di halaman detail pesanan (pelanggan dan admin).
    Pemakaian: @include('partials.struk-modal', ['pesanan' => $pesanan, 'tema' => 'landing' | 'admin'])
    Tombol pembuka: data-bs-toggle="modal" data-bs-target="#modalStruk" (id tombol: btn-lihat-struk)
--}}
@php
    $rincian = $pesanan->rincianBiaya();
    [$labelBayar, $lunas] = $pesanan->statusPembayaran();
    $dibatalkan = $pesanan->status === 'dibatalkan';
    $judul = $lunas ? 'Struk Pembayaran' : 'Bukti Pemesanan';
    $waktuPesan = $pesanan->created_at->copy()->timezone('Asia/Jakarta');
    $totalItem = (int) $pesanan->details->sum('jumlah');
    $badge = $dibatalkan ? 'bg-danger' : ($lunas ? 'bg-success' : 'bg-warning text-dark');
    $admin = ($tema ?? 'landing') === 'admin';
    $warnaAngka = $admin ? 'text-primary' : 'theme-clr';
    $tombolUtama = $admin ? 'btn btn-primary' : 'theme-btn';
    $tombolLain = $admin ? 'btn btn-light' : 'btn btn-outline-secondary';
@endphp

<div class="modal fade" id="modalStruk" tabindex="-1" aria-labelledby="modalStrukLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalStrukLabel">{{ $judul }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body py-4">
                <div id="strukCetak" data-judul="{{ $judul }} {{ $pesanan->kode_pesanan }}">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h4 class="mb-1 text-black">{{ $pesanan->toko->nama ?? 'Jajanin' }}</h4>
                            @if ($pesanan->toko?->alamat)
                                <div class="text-muted">{{ $pesanan->toko->alamat }}</div>
                            @endif
                        </div>
                        <span class="badge {{ $badge }} fs-6 fw-medium px-3 py-2">{{ $labelBayar }}</span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="text-muted">Kode Pesanan</div>
                            <div class="fw-semibold text-black">{{ $pesanan->kode_pesanan }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Tanggal Pesan</div>
                            <div class="fw-semibold text-black">{{ $waktuPesan->format('d/m/Y H:i') }} WIB</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Pelanggan</div>
                            <div class="fw-semibold text-black">{{ $pesanan->user->name ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">No. HP</div>
                            <div class="fw-semibold text-black">{{ $pesanan->no_hp }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Metode Bayar</div>
                            <div class="fw-semibold text-black">{{ $pesanan->metode_bayar_label }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Status Pesanan</div>
                            <div class="fw-semibold text-black text-capitalize">{{ $pesanan->status }}</div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pesanan->details as $detail)
                                    <tr>
                                        <td>{{ $detail->menu->nama ?? 'Menu dihapus' }}</td>
                                        <td class="text-center">{{ $detail->jumlah }}</td>
                                        <td class="text-end">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Belum ada detail menu.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="ms-auto mt-3" style="max-width: 320px;">
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Subtotal ({{ $totalItem }} item)</span>
                            <span>Rp {{ number_format($rincian['subtotal'], 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Ongkos Kirim</span>
                            <span>Rp {{ number_format($rincian['ongkir'], 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Pajak ({{ round(\App\Http\Controllers\KeranjangController::TAX_RATE * 100) }}%)</span>
                            <span>Rp {{ number_format($rincian['pajak'], 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between border-top mt-2 pt-2">
                            <span class="fw-bold text-black">Total</span>
                            <span class="fw-bold fs-5 {{ $warnaAngka }}">Rp {{ number_format($rincian['total'], 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="bg-light rounded-3 p-3 mt-4">
                        <div class="fw-semibold text-black mb-1">Alamat Pengiriman</div>
                        <div>{{ $pesanan->alamat_kirim }}</div>
                        @if ($pesanan->catatan)
                            <div class="text-muted mt-2">Catatan: {{ $pesanan->catatan }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="{{ $tombolLain }}" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="{{ $tombolUtama }}" id="struk-cetak-btn">Cetak / Simpan PDF</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    var area = document.getElementById('strukCetak');
    var tombolCetak = document.getElementById('struk-cetak-btn');

    // Cetak hanya isi struk: disalin ke iframe tersembunyi dengan CSS template yang sama.
    if (area && tombolCetak) {
        tombolCetak.addEventListener('click', function () {
            var frame = document.createElement('iframe');
            frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
            document.body.appendChild(frame);

            var css = Array.prototype.map.call(
                document.querySelectorAll('link[rel="stylesheet"]'),
                function (l) { return '<link rel="stylesheet" href="' + l.href + '">'; }
            ).join('');

            var doc = frame.contentWindow.document;
            doc.open();
            doc.write('<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title></title>' + css +
                '<style>body{background:#fff !important;padding:16px;} @page{margin:12mm;}</style></head><body>' +
                area.innerHTML + '</body></html>');
            doc.close();
            doc.title = area.getAttribute('data-judul') || document.title;

            var tunggu = Array.prototype.map.call(doc.querySelectorAll('link'), function (l) {
                return new Promise(function (selesai) { l.onload = selesai; l.onerror = selesai; });
            });

            Promise.race([
                Promise.all(tunggu),
                new Promise(function (selesai) { setTimeout(selesai, 2000); })
            ]).then(function () {
                frame.contentWindow.onafterprint = function () { frame.remove(); };
                frame.contentWindow.focus();
                frame.contentWindow.print();
            });
        });
    }

    // Link dari daftar pesanan (?struk=1) langsung membuka modal.
    if (new URLSearchParams(window.location.search).get('struk') === '1') {
        window.addEventListener('load', function () {
            setTimeout(function () {
                var pembuka = document.getElementById('btn-lihat-struk');
                if (pembuka) { pembuka.click(); }
            }, 300);
        });
    }
})();
</script>
@endpush

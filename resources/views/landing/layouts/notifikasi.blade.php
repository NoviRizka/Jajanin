{{--
    Mengubah pesan flash (session success / error) dan error validasi menjadi pop-up.
    Dipasang di layout, setelah script popup.js dimuat.
--}}
@php
    $pesanSukses = session('success');
    $pesanError = session('error');
    $daftarError = isset($errors) ? $errors->all() : [];
@endphp

@if ($pesanSukses || $pesanError || count($daftarError))
<script>
window.addEventListener('load', function () {
    // jeda singkat agar preloader halaman selesai dulu
    setTimeout(function () {
        var sukses = @json($pesanSukses);
        var error = @json($pesanError);
        var daftar = @json($daftarError);

        if (error) { daftar.unshift(error); }

        if (daftar.length) {
            popup.daftar(daftar, error ? 'error' : 'warning', error ? 'Terjadi Kesalahan' : 'Periksa Kembali');
        } else if (sukses) {
            popup.sukses(sukses);
        }
    }, 350);
});
</script>
@endif

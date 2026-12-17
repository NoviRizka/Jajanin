/*
 * Pop-up Jajanin (pengganti alert/confirm bawaan browser dan banner notifikasi).
 * Memakai SweetAlert2 yang sudah ada di template admin:
 *   public/admin-assets/vendor/sweetalert2/dist/
 *
 * Pemakaian:
 *   popup.sukses('Menu ditambahkan ke keranjang.');           // tertutup sendiri
 *   popup.alert('Pesan', 'error', 'Judul');                   // tipe: success | error | warning | info
 *   popup.daftar(['Pesan 1', 'Pesan 2'], 'warning', 'Judul'); // beberapa pesan sekaligus
 *   popup.confirm('Hapus menu ini?').then(function (ya) { if (ya) { ... } });
 *   <form data-konfirmasi="Hapus menu ini?"> ... </form>      // konfirmasi sebelum submit
 */
(function () {
    function warna() {
        var css = getComputedStyle(document.documentElement);
        return (css.getPropertyValue('--theme') || css.getPropertyValue('--primary') || '').trim() || '#3085d6';
    }

    function escapeHtml(teks) {
        var el = document.createElement('div');
        el.textContent = String(teks);
        return el.innerHTML;
    }

    var judulDefault = {
        success: 'Berhasil',
        error: 'Terjadi Kesalahan',
        warning: 'Perhatian',
        info: 'Informasi'
    };

    var dasar = {
        heightAuto: false,
        customClass: { popup: 'popup-jajanin' }
    };

    function tampil(opsi) {
        return Swal.fire(Object.assign({}, dasar, opsi));
    }

    window.popup = {
        alert: function (pesan, tipe, judul) {
            tipe = tipe || 'info';

            return tampil({
                icon: tipe,
                title: judul || judulDefault[tipe] || 'Informasi',
                text: pesan,
                confirmButtonText: 'OK',
                confirmButtonColor: warna()
            });
        },

        // Notifikasi berhasil: tertutup sendiri setelah beberapa detik, bisa ditutup dengan klik.
        sukses: function (pesan, judul) {
            return tampil({
                icon: 'success',
                title: judul || judulDefault.success,
                text: pesan,
                timer: 2500,
                timerProgressBar: true,
                showConfirmButton: false
            });
        },

        // Beberapa pesan sekaligus (mis. daftar kesalahan validasi form).
        daftar: function (pesanPesan, tipe, judul) {
            tipe = tipe || 'warning';

            if (pesanPesan.length === 1) {
                return window.popup.alert(pesanPesan[0], tipe, judul);
            }

            var isi = '<ul style="text-align:left;margin:0;padding-left:1.2rem;">' +
                pesanPesan.map(function (p) { return '<li>' + escapeHtml(p) + '</li>'; }).join('') +
                '</ul>';

            return tampil({
                icon: tipe,
                title: judul || judulDefault[tipe] || 'Informasi',
                html: isi,
                confirmButtonText: 'OK',
                confirmButtonColor: warna()
            });
        },

        confirm: function (pesan, judul) {
            return tampil({
                icon: 'warning',
                title: judul || 'Konfirmasi',
                text: pesan,
                showCancelButton: true,
                confirmButtonText: 'Ya, lanjutkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: warna(),
                cancelButtonColor: '#6c757d',
                reverseButtons: true
            }).then(function (hasil) {
                return hasil.isConfirmed;
            });
        }
    };

    // Form dengan atribut data-konfirmasi="..." meminta konfirmasi dulu sebelum dikirim.
    document.addEventListener('submit', function (e) {
        var form = e.target;

        if (!form.dataset || !form.dataset.konfirmasi) {
            return;
        }

        e.preventDefault();

        window.popup.confirm(form.dataset.konfirmasi).then(function (ya) {
            if (ya) {
                form.submit(); // submit() tidak memicu event ini lagi
            }
        });
    });
})();

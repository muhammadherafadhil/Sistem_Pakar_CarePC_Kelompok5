// Interaksi halaman form diagnosis:
// 1. Penghitung gejala yang dipilih
// 2. Bar aksi yang muncul saat ada gejala dipilih
// 3. Pencarian gejala secara langsung
// 4. Tombol "Hapus pilihan"
// 5. Keadaan "memuat" saat form dikirim
(function () {
    'use strict';

    var form = document.getElementById('form-diagnosis');
    if (!form) { return; }

    var kotak  = form.querySelectorAll('input[name="gejala[]"]');
    var chips  = document.querySelectorAll('.chip');
    var grup   = document.querySelectorAll('.grup');
    var cari   = document.getElementById('cari');
    var kosong = document.getElementById('kosong');
    var jumlah = document.getElementById('jumlah');
    var bar    = document.getElementById('aksi-bar');
    var kirim  = document.getElementById('kirim');
    var hapus  = document.getElementById('hapus');

    var info = document.getElementById('batas-info');

    // Aturan pemilihan dibaca dari atribut form (diisi dari config/carepc.php)
    var batas = parseInt(form.dataset.batas, 10) || 6;
    var kodeTunggal = form.dataset.tunggal;
    var kotakTunggal = kodeTunggal
        ? form.querySelector('input[data-kode="' + kodeTunggal + '"]')
        : null;

    var teksTombol = kirim.textContent;

    // Tombol hanya berguna kalau JavaScript aktif, jadi baru ditampilkan di sini
    hapus.hidden = false;

    function perbarui() {
        var n = form.querySelectorAll('input[name="gejala[]"]:checked').length;
        var tunggalDipilih = !!(kotakTunggal && kotakTunggal.checked);

        jumlah.textContent = n;
        kirim.disabled = (n === 0);
        bar.classList.toggle('terlihat', n > 0);

        // Aturan pemilihan:
        // 1. Paling banyak "batas" gejala.
        // 2. Gejala tunggal hanya boleh dipilih sendiri.
        kotak.forEach(function (k) {
            if (k.checked) {
                k.disabled = false;
            } else if (k === kotakTunggal) {
                k.disabled = (n > 0);
            } else {
                k.disabled = tunggalDipilih || n >= batas;
            }
        });

        // Keterangan untuk pengguna
        var pesan = '';
        if (tunggalDipilih) {
            pesan = 'Gejala ini hanya bisa dipilih sendiri. Hapus pilihan untuk memilih gejala lain.';
        } else if (n >= batas) {
            pesan = 'Batas ' + batas + ' gejala tercapai. Hapus satu untuk memilih yang lain.';
        }
        info.textContent = pesan;
        info.hidden = (pesan === '');
    }

    function saring() {
        var kata = cari.value.trim().toLowerCase();
        var adaYangCocok = false;

        chips.forEach(function (chip) {
            var cocok = chip.dataset.teks.indexOf(kata) !== -1;
            chip.hidden = !cocok;
            if (cocok) { adaYangCocok = true; }
        });

        // Sembunyikan judul kelompok yang semua gejalanya tersaring
        grup.forEach(function (g) {
            g.hidden = g.querySelectorAll('.chip:not([hidden])').length === 0;
        });

        kosong.hidden = adaYangCocok;
    }

    kotak.forEach(function (k) {
        k.addEventListener('change', perbarui);
    });

    cari.addEventListener('input', saring);
    cari.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            cari.value = '';
            saring();
        }
    });

    hapus.addEventListener('click', function () {
        kotak.forEach(function (k) { k.checked = false; });
        perbarui();
        cari.focus();
    });

    form.addEventListener('submit', function () {
        kirim.classList.add('memuat');
        kirim.textContent = 'Menganalisis...';
    });

    // Saat pengguna kembali lewat tombol Back, kembalikan tampilan seperti semula
    window.addEventListener('pageshow', function () {
        kirim.classList.remove('memuat');
        kirim.textContent = teksTombol;
        perbarui();
        saring();
    });

    perbarui();
})();

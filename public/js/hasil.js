// Animasi halaman hasil:
// 1. Kartu muncul satu per satu
// 2. Bar keyakinan terisi
// 3. Angka persen naik dari 0 ke nilai akhir
// Dilewati kalau pengguna meminta animasi dikurangi (prefers-reduced-motion).
(function () {
    'use strict';

    var kurangGerak = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    var kartu = document.querySelectorAll('.reveal');
    var bar   = document.querySelectorAll('.bar-isi');
    var angka = document.querySelectorAll('.persen[data-target]');

    function hitungNaik(el) {
        var target = parseInt(el.dataset.target, 10);
        if (isNaN(target)) { return; }

        if (kurangGerak) {
            el.textContent = target + '%';
            return;
        }

        var durasi = 900;
        var mulai = null;

        function langkah(waktu) {
            if (mulai === null) { mulai = waktu; }
            var t = Math.min((waktu - mulai) / durasi, 1);
            var halus = 1 - Math.pow(1 - t, 3); // melambat di akhir
            el.textContent = Math.round(target * halus) + '%';
            if (t < 1) { requestAnimationFrame(langkah); }
        }

        requestAnimationFrame(langkah);
    }

    angka.forEach(function (el) { el.textContent = '0%'; });

    requestAnimationFrame(function () {
        kartu.forEach(function (el, i) {
            el.style.setProperty('--tunda', (i * 110) + 'ms');
            el.classList.add('tampil');
        });

        bar.forEach(function (el, i) {
            setTimeout(function () { el.classList.add('terisi'); }, kurangGerak ? 0 : 250 + i * 110);
        });

        angka.forEach(function (el, i) {
            setTimeout(function () { hitungNaik(el); }, kurangGerak ? 0 : 250 + i * 110);
        });
    });
})();

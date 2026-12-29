// Karusel Visual 360°: desktop 3 kartu per tampilan; tablet 2; HP 1 (bisa digeser dengan jari). Tombol kiri/kanan dan titik tetap berfungsi.
(function () {
  var track = document.querySelector('.vt-track');
  if (!track) return;
  var jendela = track.parentNode, panggung = document.querySelector('.b-visual__stage');
  var kiri = document.querySelector('.vt-panah--kiri'), kanan = document.querySelector('.vt-panah--kanan');
  var n = track.children.length, pos = 0, tampil = 3, maks = 0, langkah = 356, titik = [], wadah = document.querySelector('.vt-titik');

  function hitung() {
    var w = window.innerWidth;
    tampil = w > 1180 ? 3 : (w >= 640 ? 2 : 1);
    jendela.style.setProperty('--vt-tampil', tampil);
    maks = Math.max(0, n - tampil);
    var celah = parseFloat(getComputedStyle(track).columnGap) || 0;
    langkah = track.children[0].offsetWidth + celah;       // desktop: 317 + 39 = 356
  }
  function bangunTitik() {
    if (!wadah && maks > 0 && window.innerWidth <= 1180) { wadah = document.createElement('div'); wadah.className = 'vt-titik'; panggung.appendChild(wadah); }
    if (!wadah) return;
    wadah.innerHTML = ''; titik = [];
    if (maks === 0) return;
    for (var i = 0; i <= maks; i++) {
      (function (k) {
        var b = document.createElement('button');
        b.type = 'button'; b.setAttribute('aria-label', 'Geser ke posisi ' + (k + 1));
        b.addEventListener('click', function () { pergi(k); });
        wadah.appendChild(b); titik.push(b);
      })(i);
    }
  }
  function pergi(p) {
    pos = Math.min(Math.max(p, 0), maks);
    track.style.transform = 'translateX(' + (-pos * langkah) + 'px)';
    if (kiri) kiri.disabled = pos === 0;
    if (kanan) kanan.disabled = pos === maks;
    titik.forEach(function (b, k) { b.classList.toggle('is-on', k === pos); });
  }
  function atur() { hitung(); bangunTitik(); pergi(pos); }

  if (kiri) kiri.addEventListener('click', function () { pergi(pos - 1); });
  if (kanan) kanan.addEventListener('click', function () { pergi(pos + 1); });
  var x0 = null;
  jendela.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
  jendela.addEventListener('touchend', function (e) {
    if (x0 === null) return;
    var dx = e.changedTouches[0].clientX - x0; x0 = null;
    if (Math.abs(dx) > 40) pergi(pos + (dx < 0 ? 1 : -1));
  });
  window.addEventListener('resize', atur);
  atur();
})();

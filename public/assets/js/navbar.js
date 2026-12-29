// Dropdown navbar pengunjung: klik membuka, klik lagi / klik di luar / Esc menutup.
(function () {
  var items = document.querySelectorAll('.nav-item');

  function tutupSemua(kecuali) {
    items.forEach(function (it) {
      if (it === kecuali) return;
      it.classList.remove('is-buka');
      var b = it.querySelector('button.nav-item__btn');
      if (b) b.setAttribute('aria-expanded', 'false');
    });
  }

  items.forEach(function (it) {
    var btn = it.querySelector('button.nav-item__btn');
    if (!btn) return;
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var buka = !it.classList.contains('is-buka');
      tutupSemua(it);
      it.classList.toggle('is-buka', buka);
      btn.setAttribute('aria-expanded', buka ? 'true' : 'false');
    });
  });

  document.addEventListener('click', function () { tutupSemua(null); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutupSemua(null); });
})();

// Toggle ID / EN: pil emas bergeser halus. (Isi bahasa EN belum tersedia, ini baru tampilannya.)
(function () {
  var t = document.querySelector('.navbar__bahasa');
  if (!t) return;
  var id = t.querySelector('.is-id'), en = t.querySelector('.is-en');
  function atur(keEn) {
    t.classList.toggle('is-en-aktif', keEn);
    id.setAttribute('aria-pressed', keEn ? 'false' : 'true');
    en.setAttribute('aria-pressed', keEn ? 'true' : 'false');
  }
  id.addEventListener('click', function () { atur(false); });
  en.addEventListener('click', function () { atur(true); });
})();

// Efek kaca: navbar sedikit transparan saat di-scroll, kembali solid saat di paling atas.
(function () {
  var nav = document.querySelector('.navbar');
  if (!nav) return;
  function cek() { nav.classList.toggle('is-kaca', window.scrollY > 8); }
  window.addEventListener('scroll', cek, { passive: true });
  cek();
})();

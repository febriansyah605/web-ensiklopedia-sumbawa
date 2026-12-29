// Tombol hamburger navbar (dibuat lewat JS supaya file blade tidak perlu diubah). Aktif hanya saat CSS responsif aktif.
(function () {
  var nav = document.querySelector('.navbar');
  var inner = nav && nav.querySelector('.navbar__inner');
  if (!inner) return;
  var b = document.createElement('button');
  b.type = 'button'; b.className = 'navbar__burger';
  b.setAttribute('aria-label', 'Buka menu'); b.setAttribute('aria-expanded', 'false');
  b.innerHTML = '<span></span><span></span><span></span>';
  inner.appendChild(b);
  function atur(buka) {
    nav.classList.toggle('is-menu', buka);
    b.setAttribute('aria-expanded', buka ? 'true' : 'false');
    b.setAttribute('aria-label', buka ? 'Tutup menu' : 'Buka menu');
  }
  b.addEventListener('click', function (e) { e.stopPropagation(); atur(!nav.classList.contains('is-menu')); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') atur(false); });
  window.addEventListener('resize', function () { if (window.innerWidth > 1180) atur(false); });
})();

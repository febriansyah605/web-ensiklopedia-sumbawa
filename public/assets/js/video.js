// Popup pemutar YouTube: klik "Tonton Sekarang" membuka pemutar di atas halaman.
(function () {
  var pop = document.getElementById('vpop');
  if (!pop) return;
  var frame = document.getElementById('vpop-frame');
  var judul = document.getElementById('vpop-judul');

  function buka(id, teks) {
    judul.textContent = teks || '';
    frame.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0';
    pop.hidden = false;
    document.body.style.overflow = 'hidden';
  }
  function tutup() {
    pop.hidden = true;
    frame.src = '';           // hentikan video
    document.body.style.overflow = '';
  }

  document.querySelectorAll('.vcard__tonton').forEach(function (btn) {
    btn.addEventListener('click', function () { buka(btn.dataset.yt, btn.dataset.judul); });
  });
  document.getElementById('vpop-tutup').addEventListener('click', tutup);
  pop.addEventListener('click', function (e) { if (e.target === pop || e.target.classList.contains('vpop__layar')) tutup(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !pop.hidden) tutup(); });
})();

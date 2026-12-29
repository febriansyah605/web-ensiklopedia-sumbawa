// Kunjungan artikel baru dihitung setelah pengunjung bertahan 6 detik (waktu saat tab disembunyikan tidak dihitung).
(function () {
  var url = window.KUNJUNGAN_URL;
  if (!url) return;
  var BATAS = 6000, terkumpul = 0, mulai = document.hidden ? null : Date.now(), selesai = false, timer = null;
  function jadwal() {
    clearTimeout(timer);
    if (selesai || mulai === null) return;
    timer = setTimeout(kirim, Math.max(0, BATAS - terkumpul - (Date.now() - mulai)));
  }
  function kirim() {
    if (selesai) return;
    selesai = true;
    var t = document.querySelector('meta[name="csrf-token"]');
    fetch(url, { method: 'POST', keepalive: true, headers: { 'X-CSRF-TOKEN': t ? t.content : '', 'X-Requested-With': 'XMLHttpRequest' } }).catch(function () {});
  }
  document.addEventListener('visibilitychange', function () {
    if (document.hidden) { if (mulai !== null) { terkumpul += Date.now() - mulai; mulai = null; } clearTimeout(timer); }
    else { mulai = Date.now(); jadwal(); }
  });
  jadwal();
})();

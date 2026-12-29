// Lihat lebih banyak: tampilkan 3 artikel berikutnya.
document.getElementById('lagi')?.addEventListener('click', function () {
  [...document.querySelectorAll('.daftar-item[hidden]')].slice(0, 3).forEach(el => el.hidden = false);
  if (!document.querySelector('.daftar-item[hidden]')) this.remove();
});
// Bagikan: menu berbagi bawaan, atau salin tautan.
document.querySelectorAll('.art__bagi').forEach(btn => btn.addEventListener('click', async () => {
  const url = btn.dataset.url;
  if (navigator.share) return navigator.share({ url }).catch(() => {});
  try { await navigator.clipboard.writeText(url); alert('Tautan disalin.'); }
  catch { prompt('Salin tautan ini:', url); }
}));

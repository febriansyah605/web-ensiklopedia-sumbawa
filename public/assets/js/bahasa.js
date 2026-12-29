// Tombol ID / EN memakai Google Translate (hanya halaman pengunjung). Pilihan bahasa diingat lewat cookie "googtrans".
(function () {
  var t = document.querySelector('.navbar__bahasa');
  if (!t) return;
  var id = t.querySelector('.is-id'), en = t.querySelector('.is-en');
  t.classList.add('notranslate'); t.setAttribute('translate', 'no');
  var inggris = /(?:^|;\s*)googtrans=\/id\/en/.test(document.cookie);

  function tampil(keEn) {
    t.classList.toggle('is-en-aktif', keEn);
    id.setAttribute('aria-pressed', keEn ? 'false' : 'true');
    en.setAttribute('aria-pressed', keEn ? 'true' : 'false');
  }
  function simpan(keEn) {
    var host = location.hostname, kedaluwarsa = 'expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
    document.cookie = 'googtrans=; ' + kedaluwarsa;
    document.cookie = 'googtrans=; ' + kedaluwarsa + '; domain=' + host;
    if (keEn) document.cookie = 'googtrans=/id/en; path=/';
    location.reload();
  }
  tampil(inggris);
  id.addEventListener('click', function () { if (inggris) simpan(false); });
  en.addEventListener('click', function () { if (!inggris) simpan(true); });

  if (!inggris) return;
  document.documentElement.lang = 'en';
  var st = document.createElement('style');
  st.textContent = '.goog-te-banner-frame,.skiptranslate iframe,#goog-gt-tt,.goog-te-balloon-frame{display:none!important}body{top:0!important}.goog-text-highlight{background:none!important;box-shadow:none!important}';
  document.head.appendChild(st);
  var box = document.createElement('div');
  box.id = 'google_translate_element'; box.style.display = 'none';
  document.body.appendChild(box);
  window.googleTranslateElementInit = function () {
    new google.translate.TranslateElement({ pageLanguage: 'id', includedLanguages: 'en,id', autoDisplay: false }, 'google_translate_element');
  };
  var s = document.createElement('script');
  s.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
  document.body.appendChild(s);
})();

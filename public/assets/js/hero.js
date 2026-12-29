// Slideshow hero: tiap gambar tampil 1,5 detik, lalu dissolve 0,3 detik (ease-out), berulang selamanya.
(function () {
  var slides = document.querySelectorAll('.hero__slide');
  if (slides.length < 2) return;
  // decode semua gambar dulu supaya tidak ada kedipan saat pertama kali tampil
  var siap = Array.prototype.map.call(slides, function (s) { return s.decode ? s.decode().catch(function () {}) : Promise.resolve(); });
  Promise.all(siap).then(function () {
    var i = 0;
    setInterval(function () {
      var prev = slides[i];
      i = (i + 1) % slides.length;
      slides.forEach(function (s) { s.classList.remove('is-prev'); });
      prev.classList.remove('is-on');
      prev.classList.add('is-prev');
      slides[i].classList.add('is-on');
    }, 1800);
  });
})();

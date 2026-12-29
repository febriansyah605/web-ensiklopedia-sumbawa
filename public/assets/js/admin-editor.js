// Dipakai semua form admin: shortcut Cmd/Ctrl + B, I, U di editor, dan drag & drop gambar ke kotak unggah.
(function () {
  var ed = document.getElementById('editor');
  if (ed) {
    ed.addEventListener('keydown', function (e) {
      if (!(e.metaKey || e.ctrlKey) || e.altKey) return;
      var k = e.key.toLowerCase(), cmd = { b: 'bold', i: 'italic', u: 'underline' }[k];
      if (e.shiftKey && k === 'z') cmd = 'redo';
      if (!cmd) return;
      e.preventDefault();
      document.execCommand(cmd);
      ed.dispatchEvent(new Event('input'));
    });
  }
  // cegah browser membuka gambar bila dilepas di luar kotak
  ['dragover', 'drop'].forEach(function (n) { window.addEventListener(n, function (e) { e.preventDefault(); }); });
  document.querySelectorAll('label.unggah').forEach(function (box) {
    var input = box.querySelector('input[type=file]');
    if (!input) return;
    ['dragenter', 'dragover'].forEach(function (n) { box.addEventListener(n, function () { box.classList.add('is-seret'); }); });
    ['dragleave', 'drop'].forEach(function (n) { box.addEventListener(n, function () { box.classList.remove('is-seret'); }); });
    box.addEventListener('drop', function (e) {
      var f = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
      if (!f || f.type.indexOf('image/') !== 0) return;
      var dt = new DataTransfer(); dt.items.add(f);
      input.files = dt.files;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  });
})();

// Editor Virtual Tour admin: kanvas Pannellum, media pool, hotspot, pratinjau, simpan.
(function () {
  var root = document.getElementById('te'); if (!root) return;
  var D = JSON.parse(root.dataset.awal), $ = function (id) { return document.getElementById(id); };
  var S = { tourId: D.id, scenes: D.scenes, hs: D.hotspots, awal: D.awal, cur: null, mode: 'edit', pend: null, sel: null };
  var viewer = null, kanvas = $('te-kanvas'), pool = $('te-pool'), ph = $('te-ph'), modal = $('te-modal');

  function ada(id) { return S.scenes.filter(function (s) { return s.id == id; })[0]; }
  function api(url, opt) {
    opt = opt || {}; opt.headers = Object.assign({ 'X-CSRF-TOKEN': root.dataset.token, 'Accept': 'application/json' }, opt.headers || {});
    return fetch(url, opt).then(function (r) { return r.json().then(function (j) { if (!r.ok) throw new Error(j.message || (j.errors && Object.values(j.errors)[0][0]) || 'Terjadi kesalahan.'); return j; }); });
  }

  // ---------- kanvas ----------
  function hsCfg(h) {
    return { pitch: h.pitch, yaw: h.yaw, type: 'info', cssClass: 'pnlm-hotspot pnlm-sprite pnlm-scene te-hs te-arrow', text: '→ ' + ((ada(h.target_scene_id) || {}).nama || ''),
      clickHandlerFunc: function () {
        if (S.mode === 'edit') { buka(h.target_scene_id); return; }       // EDIT: pindah ke gambar tujuan
        if (confirm('Hapus titik hotspot ini?')) { S.hs = S.hs.filter(function (x) { return x !== h; }); buka(S.cur, true); }  // HOTSPOT: hapus
      } };
  }
  function buka(id, jaga) {
    var v = null;
    if (jaga && viewer && S.cur == id) { try { v = { yaw: viewer.getYaw(), pitch: viewer.getPitch(), hfov: viewer.getHfov() }; } catch (e) {} }
    if (viewer) { viewer.destroy(); viewer = null; }
    S.cur = ada(id) ? id : null; S.pend = null; S.kunci = false; ph.hidden = !!S.cur;
    if (S.cur) {
      viewer = pannellum.viewer('te-pano', { type: 'equirectangular', panorama: ada(id).url, autoLoad: true, showControls: false, compass: false,
        hfov: v ? v.hfov : 100, yaw: v ? v.yaw : 0, pitch: v ? v.pitch : 0,
        hotSpots: S.hs.filter(function (h) { return h.scene_id == id; }).map(hsCfg) });
    }
    gambarPool();
  }
  (function putar() { if (viewer) { try { $('te-jarum').style.transform = 'rotate(' + (-viewer.getYaw()) + 'deg)'; } catch (e) {} } requestAnimationFrame(putar); })();
  $('te-plus').onclick = function () { if (viewer) viewer.setHfov(viewer.getHfov() - 12, 250); };
  $('te-min').onclick = function () { if (viewer) viewer.setHfov(viewer.getHfov() + 12, 250); };
  $('te-komp').onclick = function () { if (viewer) { viewer.setYaw(0, 400); viewer.setPitch(0, 400); viewer.setHfov(100, 400); } };

  // mode edit / hotspot
  function mode(m) {
    S.mode = m; $('te-hs').classList.toggle('on', m === 'hotspot'); $('te-ed').classList.toggle('on', m === 'edit');
    kanvas.classList.toggle('is-hs', m === 'hotspot');
    if (m === 'edit' && S.pend && !S.kunci) { buka(S.cur, true); }
  }
  $('te-hs').onclick = function () { if (!S.cur) return alert('Seret satu gambar ke kanvas dulu.'); mode('hotspot'); };
  $('te-ed').onclick = function () { mode('edit'); };
  var dn = null;
  $('te-pano').addEventListener('mousedown', function (e) { dn = [e.clientX, e.clientY]; });
  $('te-pano').addEventListener('mouseup', function (e) {
    if (S.mode !== 'hotspot' || !viewer || !dn || Math.hypot(e.clientX - dn[0], e.clientY - dn[1]) > 5) return;
    if (e.target.closest && e.target.closest('.te-hs')) return;
    var c = viewer.mouseEventToCoords(e);
    try { viewer.removeHotSpot('pend'); } catch (x) {}
    S.pend = { scene_id: S.cur, pitch: c[0], yaw: c[1] };
    viewer.addHotSpot({ id: 'pend', pitch: c[0], yaw: c[1], type: 'info', cssClass: 'pnlm-hotspot te-hs te-dot', text: 'Centang gambar tujuan di media pool' });
    gambarPool();
  });

  // seret dari pool ke kanvas
  kanvas.addEventListener('dragover', function (e) { e.preventDefault(); kanvas.classList.add('is-seret'); });
  kanvas.addEventListener('dragleave', function () { kanvas.classList.remove('is-seret'); });
  kanvas.addEventListener('drop', function (e) {
    e.preventDefault(); kanvas.classList.remove('is-seret');
    var id = e.dataTransfer.getData('text/plain'); if (!ada(id)) return;
    if (!S.awal) S.awal = +id;
    buka(+id);
  });

  // ---------- media pool ----------
  function gambarPool() {
    pool.innerHTML = '';
    if (!S.scenes.length) { pool.innerHTML = '<div class="te__kosong">Belum ada gambar. Klik "+ Add 360° Scene" atau seret gambar dari komputer ke sini.</div>'; return; }
    S.scenes.forEach(function (s) {
      var k = document.createElement('div'); k.className = 'te-kartu' + (s.id == S.cur ? ' on-kanvas' : '') + (s.id == S.sel ? ' dipilih' : '');
      k.style.backgroundImage = 'url("' + s.url + '")'; k.draggable = true;
      var lab = document.createElement('label'); lab.className = 'te-cb';
      var cb = document.createElement('input'); cb.type = 'checkbox'; cb.disabled = !S.pend || s.id == S.cur;
      lab.onclick = function (e) { e.stopPropagation(); };
      cb.onchange = function () {
        if (!S.pend || S.kunci || !cb.checked) { cb.checked = false; return; }
        S.kunci = true; lab.classList.add('centang');
        var h = { scene_id: S.pend.scene_id, target_scene_id: s.id, yaw: S.pend.yaw, pitch: S.pend.pitch };
        S.hs.push(h); S.pend = null;
        try { viewer.removeHotSpot('pend'); } catch (x) {}
        viewer.addHotSpot(hsCfg(h));                               // panah langsung muncul di titik yang diklik
        mode('edit');                                              // dan serentak geser ke EDIT
        setTimeout(function () { S.kunci = false; gambarPool(); }, 450);   // kotak centang sempat beranimasi
      };
      lab.append(cb, Object.assign(document.createElementNS('http://www.w3.org/2000/svg', 'svg'), {}));
      lab.lastChild.setAttribute('viewBox', '0 0 20 20');
      lab.lastChild.innerHTML = '<path d="M5 10.5l3.4 3.4L15 6.8"/>';
      var n = document.createElement('span'); n.textContent = s.nama;
      k.append(lab, n);
      k.onclick = function () { S.sel = S.sel == s.id ? null : s.id; gambarPool(); };
      k.ondblclick = function () { if (!S.awal) S.awal = s.id; buka(s.id); };
      k.ondragstart = function (e) { e.dataTransfer.setData('text/plain', s.id); };
      pool.appendChild(k);
    });
  }
  $('te-view').onclick = function () { this.classList.toggle('is-list'); pool.classList.toggle('list'); };

  function unggahFile(files) {
    var i = 0;
    (function next() {
      if (i >= files.length) return;
      var f = files[i++]; if (f.type.indexOf('image/') !== 0) return next();
      var fd = new FormData(); fd.append('file', f); if (S.tourId) fd.append('tour_id', S.tourId);
      api(root.dataset.media, { method: 'POST', body: fd }).then(function (j) {
        S.tourId = j.tour_id; S.scenes.push(j.scene); gambarPool(); next();
      }).catch(function (e) { alert('Gagal mengunggah "' + f.name + '": ' + e.message); next(); });
    })();
  }
  $('te-file').onchange = function () { unggahFile(Array.prototype.slice.call(this.files)); this.value = ''; };
  ['dragover', 'drop'].forEach(function (n) {
    pool.addEventListener(n, function (e) {
      if (!e.dataTransfer || !e.dataTransfer.types || e.dataTransfer.types.indexOf('Files') < 0) return;
      e.preventDefault(); pool.classList.toggle('is-seret', n === 'dragover');
      if (n === 'drop') unggahFile(Array.prototype.slice.call(e.dataTransfer.files));
    });
  });
  pool.addEventListener('dragleave', function () { pool.classList.remove('is-seret'); });

  // ---------- popup ----------
  function tutupModal() { if (modal._v) { try { modal._v.destroy(); } catch (e) {} modal._v = null; } modal.hidden = true; modal.innerHTML = ''; }
  modal.addEventListener('mousedown', function (e) { if (e.target === modal) tutupModal(); });
  $('te-hapus').onclick = function () {
    var s = ada(S.sel); if (!s) return alert('Klik dulu satu gambar di media pool yang ingin dihapus.');
    modal.innerHTML = '<div class="te-peringatan"><h3>⚠ Hapus gambar ini?</h3><p>"' + s.nama.replace(/[<&]/g, '') + '" akan dihapus permanen dari media pool, dan semua titik hotspot yang terhubung dengannya ikut terhapus.</p><button type="button" id="te-batal">BATAL</button><button type="button" class="bahaya" id="te-ya">HAPUS</button></div>';
    modal.hidden = false; $('te-batal').onclick = tutupModal;
    $('te-ya').onclick = function () {
      api(root.dataset.scene + '/' + s.id, { method: 'DELETE' }).then(function () {
        S.scenes = S.scenes.filter(function (x) { return x.id != s.id; });
        S.hs = S.hs.filter(function (h) { return h.scene_id != s.id && h.target_scene_id != s.id; });
        if (S.awal == s.id) S.awal = null; S.sel = null; tutupModal();
        buka(S.cur == s.id ? null : S.cur);
      }).catch(function (e) { alert(e.message); });
    };
  };
  function konfig() {
    var sc = {};
    S.scenes.forEach(function (s) {
      sc['s' + s.id] = { type: 'equirectangular', panorama: s.url, hotSpots: S.hs.filter(function (h) { return h.scene_id == s.id && h.target_scene_id; })
        .map(function (h) { return { pitch: h.pitch, yaw: h.yaw, type: 'scene', sceneId: 's' + h.target_scene_id, text: (ada(h.target_scene_id) || {}).nama }; }) };
    });
    return { default: { firstScene: 's' + (S.awal || S.cur || S.scenes[0].id), sceneFadeDuration: 700, autoLoad: true, showFullscreenCtrl: false, compass: false }, scenes: sc };
  }
  $('te-mata').onclick = function () {
    if (!S.scenes.length) return alert('Tambahkan gambar ke media pool dulu.');
    modal.innerHTML = '<div class="te-hp"><button type="button" class="tutup" id="te-x">✕</button><div id="te-prev"></div></div>';
    modal.hidden = false; $('te-x').onclick = tutupModal;
    modal._v = pannellum.viewer('te-prev', konfig());
  };

  // ---------- simpan ----------
  function simpan(aksi) {
    var nama = $('te-nama').value.trim();
    if (aksi === 'terbit' && !nama) return alert('Isi nama virtual tour dulu sebelum diunggah.');
    if (aksi === 'terbit' && !S.awal) return alert('Seret minimal satu gambar ke kanvas sebagai titik awal.');
    var url = root.dataset.simpan + (S.tourId ? '/' + S.tourId : '');
    api(url, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ nama: nama, aksi: aksi, awal: S.awal, hotspots: S.hs }) })
      .then(function (j) { location.href = j.redirect; }).catch(function (e) { alert(e.message); });
  }
  $('te-draft').onclick = function () { simpan('draft'); };
  $('te-unggah').onclick = function () { simpan('terbit'); };

  buka(S.awal && ada(S.awal) ? S.awal : null);
})();

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil Mahasiswa</title>
  <link rel="stylesheet" href="style.css?v=3">
</head>
<body class="profil">
  <div class="bar"><span id="bar_nama"></span><span aria-hidden="true">● ● ●</span></div>
  <header>
    <img id="logo" alt="Foto profil">
    <div><h1 id="judul"></h1><p id="pemilik"></p></div>
  </header>
  <nav id="menu" aria-label="Menu profil"></nav>
  <section id="isi">Memuat data...</section>
  <aside><h2>Hobi</h2><ul id="hobi"></ul></aside>
  <footer>
    <address id="sosmed"></address>
    <p id="hak"></p>
    <div class="merek"><strong id="nama_web"></strong><span id="slogan"></span></div>
  </footer>
<script>
const $ = id => document.getElementById(id);
function buat(tag, teks, induk) {
  const el = document.createElement(tag);
  el.textContent = teks;
  induk.appendChild(el);
  return el;
}
function tampil(data, m, link) {
  document.querySelectorAll('nav a').forEach(a => a.classList.toggle('aktif', a === link));
  $('isi').innerHTML = '';
  buat('h2', m.label, $('isi'));
  const daftar = data[m.target] || [];
  if (!daftar.length) buat('p', 'Belum ada data. Tambahkan lewat halaman admin.', $('isi'));
  for (const baris of daftar) {
    const dl = buat('dl', '', $('isi'));
    for (const [k, v] of Object.entries(baris)) {
      if (k === 'id') continue;
      buat('dt', k.replace('_', ' '), dl);
      const isi = k === 'tanggal_lahir'
        ? new Date(v).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : v;
      buat('dd', isi, dl);
    }
  }
}
fetch('api.php').then(r => r.json()).then(data => {
  const w = data.web[0] || {};
  $('logo').src = w.logo;
  $('logo').onerror = () => $('logo').hidden = true;
  $('bar_nama').textContent = $('nama_web').textContent = w.nama_web;
  $('judul').textContent = w.judul;
  $('pemilik').textContent = data.biodata[0]?.nama || '';
  $('slogan').textContent = w.slogan;
  $('hak').textContent = `© ${new Date().getFullYear()} ${w.nama_web}. All Rights Reserved`;
  for (const [nama, k] of [['Twitter','twitter'], ['FB','facebook'], ['Instagram','instagram']])
    buat('div', `${nama}: ${w[k]}`, $('sosmed'));
  data.hobi.forEach(h => buat('li', h.nama, $('hobi')));
  data.menu.forEach((m, i) => {
    const a = buat('a', m.label, $('menu'));
    a.href = '#' + m.target;
    a.onclick = () => tampil(data, m, a);
    if (i === 0) tampil(data, m, a);
  });
}).catch(() => $('isi').textContent = 'Gagal memuat data. Cek Apache dan MySQL.');
</script>
</body>
</html>
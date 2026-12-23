<?php
require 'koneksi.php';

$tabel = 'biodata';
$pk    = 'nim';
$kolom = ['nim'=>['NIM','text'], 'nama'=>['Nama','text'], 'agama'=>['Agama','text'],
          'tanggal_lahir'=>['Tanggal Lahir','date'], 'tempat_lahir'=>['Tempat Lahir','text']];

function e($v) { return htmlspecialchars((string)$v); }
function jalankan($db, $sql, $data = []) {
    $s = $db->prepare($sql);
    if ($data) $s->bind_param(str_repeat('s', count($data)), ...$data);
    $s->execute();
    return $s;
}
$halaman = strtok($_SERVER['REQUEST_URI'], '?');
$ubah = $_GET['ubah'] ?? null;
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['hapus'])) {                
            jalankan($koneksi, "DELETE FROM $tabel WHERE $pk=?", [$_POST['hapus']]);
        } else {
            $nilai = [];
            foreach ($kolom as $k => $info) $nilai[] = trim($_POST[$k]);
            $nama = array_keys($kolom);
            if ($ubah !== null) {                    
                $set = implode(',', array_map(fn($k) => "$k=?", $nama));
                $nilai[] = $ubah;
                jalankan($koneksi, "UPDATE $tabel SET $set WHERE $pk=?", $nilai);
            } else {                               
                $tanya = implode(',', array_fill(0, count($nama), '?'));
                jalankan($koneksi, "INSERT INTO $tabel (" . implode(',', $nama) . ") VALUES ($tanya)", $nilai);
            }
        }
        header("Location: $halaman");
        exit;
    } catch (mysqli_sql_exception $x) {
        $pesan = 'Gagal menyimpan: ' . $x->getMessage();
    }
}

$lama = [];
if ($ubah !== null)
    $lama = jalankan($koneksi, "SELECT * FROM $tabel WHERE $pk=?", [$ubah])->get_result()->fetch_assoc() ?? [];
$hasil = $koneksi->query("SELECT * FROM $tabel");  

?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin <?= e($tabel) ?></title><link rel="stylesheet" href="style.css"></head>
<body class="admin">
<p>
<?php foreach (['Web','Menu','Biodata','Pendidikan','Pengalaman','Keahlian','Publikasi','Hobi'] as $m): ?>
  <a href="admin<?= $m ?>.php"><?= $m ?></a>
<?php endforeach; ?>
  <a href="index.html">Lihat profil</a>
</p>
<h3>FORM <?= $ubah !== null ? 'UBAH' : 'TAMBAH' ?> DATA <?= e(strtoupper($tabel)) ?></h3>
<p><?= e($pesan) ?></p>
<form method="post">
<?php foreach ($kolom as $k => [$label, $tipe]): ?>
  <label><?= $label ?> : <input type="<?= $tipe ?>" name="<?= $k ?>" value="<?= e($lama[$k] ?? '') ?>"
    required <?= $ubah !== null && $k === $pk ? 'readonly' : '' ?>></label>
<?php endforeach; ?>
  <?php if ($ubah !== null): ?><a href="<?= e($halaman) ?>">BATAL</a><?php endif; ?>
  <button><?= $ubah !== null ? 'UBAH' : 'SIMPAN' ?></button>
</form>
<div class="geser"><table>
<tr><th>NO</th><?php foreach ($kolom as [$label]) echo "<th>$label</th>"; ?><th>KELOLA</th></tr>
<?php $no = 1; foreach ($hasil as $b): ?>
<tr>
  <td><?= $no++ ?></td>
  <?php foreach ($kolom as $k => $info): ?><td><?= e($b[$k]) ?></td><?php endforeach; ?>
  <td>
    <form method="get"><button name="ubah" value="<?= e($b[$pk]) ?>">UBAH</button></form>
    <form method="post" onsubmit="return confirm('Hapus data ini?')"><button name="hapus" value="<?= e($b[$pk]) ?>">HAPUS</button></form>
  </td>
</tr>
<?php endforeach; ?>
</table></div>
</body></html>
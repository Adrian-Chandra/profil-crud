<?php
require 'koneksi.php';
header('Content-Type: application/json');
$data = [];
foreach (['web','menu','biodata','pendidikan','pengalaman','keahlian','publikasi','hobi'] as $t) {
    $data[$t] = $koneksi->query("SELECT * FROM $t")->fetch_all(MYSQLI_ASSOC);
}
echo json_encode($data);
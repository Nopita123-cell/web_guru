<?php
include '../koneksi.php';

$id = $_POST['id_guru'];
$nip = $_POST['nip'];
$nama = $_POST['nama_guru'];
$mapel = $_POST['mapel'];
$hp = $_POST['no_hp'];

mysqli_query($conn, "UPDATE guru SET
nip='$nip',
nama_guru='$nama',
mapel='$mapel',
no_hp='$hp'
WHERE id_guru='$id'");

header("Location: data_guru.php");
?>
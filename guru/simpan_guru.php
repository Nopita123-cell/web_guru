<?php
include '../koneksi.php';

$nip = $_POST['nip'];
$nama_guru = $_POST['nama_guru'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];
$mapel = $_POST['mapel'];
$no_hp = $_POST['no_hp'];

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp, '../upload/'.$foto);

mysqli_query($conn, "INSERT INTO guru VALUES(
'',
'$nip',
'$nama_guru',
'$jenis_kelamin',
'$alamat',
'$mapel',
'$no_hp',
'$foto'
)");

header("Location: data_guru.php");
?>
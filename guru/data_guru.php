<?php
session_start();
include '../koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM guru");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h2>Data Guru</h2>

        <div>
            <a href="tambah_guru.php" class="btn btn-primary btn-custom">
                Tambah Guru
            </a>

            <a href="../dashboard.php" class="btn btn-secondary btn-custom">
                Dashboard
            </a>
        </div>
    </div>

    <table class="table table-bordered table-hover">
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Mapel</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while($row = mysqli_fetch_assoc($data)){
        ?>

        <tr>
            <td><?php echo $no++; ?></td>

            <td>
                <img src="../upload/<?php echo $row['foto']; ?>"
                width="80">
            </td>

            <td><?php echo $row['nip']; ?></td>
            <td><?php echo $row['nama_guru']; ?></td>
            <td><?php echo $row['mapel']; ?></td>
            <td><?php echo $row['no_hp']; ?></td>

            <td>
                <a href="edit_guru.php?id=<?php echo $row['id_guru']; ?>"
                class="btn btn-warning btn-sm">
                Edit
                </a>

                <a href="hapus_guru.php?id=<?php echo $row['id_guru']; ?>"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin hapus data?')">
                Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
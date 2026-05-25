<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
}

$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM guru"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">Web Data Guru</a>

        <div>
            <a href="guru/data_guru.php" class="nav-link d-inline">Data Guru</a>
            <a href="logout.php" class="nav-link d-inline">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <div class="card card-custom p-4">
        <h2>Dashboard Admin</h2>
        <hr>

        <h4>Total Guru :</h4>
        <h1><?php echo $total; ?></h1>
    </div>

</div>

</body>
</html>
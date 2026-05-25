<?php

<!DOCTYPE html>
<html>
<head>
    <title>Edit Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<div class="card p-4">

<h2>Edit Guru</h2>
<hr>

<form action="update_guru.php" method="POST">

<input type="hidden" name="id_guru" value="<?php echo $row['id_guru']; ?>">

<div class="mb-3">
<label>NIP</label>
<input type="text" name="nip" class="form-control"
value="<?php echo $row['nip']; ?>">
</div>

<div class="mb-3">
<label>Nama Guru</label>
<input type="text" name="nama_guru" class="form-control"
value="<?php echo $row['nama_guru']; ?>">
</div>

<div class="mb-3">
<label>Mata Pelajaran</label>
<input type="text" name="mapel" class="form-control"
value="<?php echo $row['mapel']; ?>">
</div>

<div class="mb-3">
<label>No HP</label>
<input type="text" name="no_hp" class="form-control"
value="<?php echo $row['no_hp']; ?>">
</div>

<button type="submit" class="btn btn-success">
Update
</button>

</form>

</div>

</div>

</body>
</html>
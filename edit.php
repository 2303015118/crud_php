<?php
include 'db.php';

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
  $data = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $nama = $_POST['nama'];
  $nim = $_POST['nim'];
  $jurusan = $_POST['jurusan'];

  mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama', nim='$nim', jurusan='$jurusan' WHERE id=$id");
  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Edit Mahasiswa</h1>
    <form method="POST">
      <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
      <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>
      <input type="text" name="nim" value="<?php echo $data['nim']; ?>" required>
      <input type="text" name="jurusan" value="<?php echo $data['jurusan']; ?>" required>
      <button type="submit" name="update">Simpan Perubahan</button>
    </form>
  </div>
</body>
</html>

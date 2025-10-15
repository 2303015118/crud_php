<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>CRUD Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>
  <div class="container">
    <h1>Manajemen Data Mahasiswa</h1>

    <!-- Form Tambah Data -->
    <form id="formTambah" method="POST" action="add.php">
      <input type="text" name="nama" placeholder="Nama" required>
      <input type="text" name="nim" placeholder="NIM" required>
      <input type="text" name="jurusan" placeholder="Jurusan" required>
      <button type="submit">Tambah</button>
    </form>

    <hr>

    <!-- Tabel Data -->
    <h2>Daftar Mahasiswa</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
        <th>Aksi</th>
      </tr>

      <?php
      $result = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nama']}</td>
                <td>{$row['nim']}</td>
                <td>{$row['jurusan']}</td>
                <td>
                  <a href='edit.php?id={$row['id']}'>Edit</a> |
                  <a href='delete.php?id={$row['id']}' onclick='return confirmDelete()'>Hapus</a>
                </td>
              </tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>

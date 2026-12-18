
<?php include "koneksi.php";

$keyword = isset($_GET["cari"]) ? $_GET["cari"] : "";

$result = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nama LIKE '%$keyword%' ORDER BY id DESC"); ?>
<!DOCTYPE html>
<html><head><title>Data Mahasiswa</title>
<style>
  body {
    font-family: Arial;
  }

  table {
    border-collapse: collapse;
  }

  th, td {
    border: 1px solid #333;
    padding: 6px;
  }

  th {
    background-color: #ddd;
  }

  input, button {
    padding: 5px;
  }

  .btn-edit {
    background-color: #2859a7;
    color: white;
    padding: 5px 10px;
    text-decoration: none;
    border-radius: 3px; 
  }
</style>
</head><body>
<h2>Daftar Mahasiswa</h2>
<?php if (isset($_GET["status"])) echo "<p>Data berhasil disimpan.</p>"; ?>

<form method="GET">
  <input type="text" name="cari" placeholder="Cari berdasarkan nama"
  value="<?php echo htmlspecialchars($keyword); ?>">
  <button type="submit">Cari</button>
</form>

<br>

<table>
  <tr>
    <th>No</th>
    <th>NIM</th>
    <th>Nama</th>
    <th>Jurusan</th>
    <th>Angkatan</th>
    <th>Aksi</th>
  </tr>
  <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
  <tr><td><?php echo $no++; ?></td>
      <td><?php echo htmlspecialchars($row["nim"]); ?></td>
      <td><?php echo htmlspecialchars($row["nama"]); ?></td>
      <td><?php echo htmlspecialchars($row["jurusan"]); ?></td>
      <td><?php echo $row["angkatan"]; ?></td>
      <td><a class="btn-edit" href="form_ubah.php?id=<?php echo $row["id"];?>">Edit</a></td>
  </tr>
  <?php } ?>
</table>
<p><a href="form_tambah.php">Tambah data</a></p>
</body>
</html>

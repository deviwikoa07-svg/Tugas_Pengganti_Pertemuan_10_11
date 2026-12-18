<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
  <style>
  body {
    font-family: Arial;
  }

  form {
    line-height: 2.2;
  }

  input, select {
  width: 180px;
  height: 28px;
  box-sizing: border-box;
  margin: 5px;
  }

  button {
    padding: 5px 12px;
  }
</style>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>
    <form action ="proses_tambah.php"method="POST">
        <p>NIM <input type="text" name="nim" maxlegth="10" required></p>
        <p>Nama <input type="text" name="nama" maxlegth="50" required></p>
        <p>Jurusan
            <select name="jurusan" required>
                <option>--Pilih--</option>
                <option >Informatika</option>
                <option >Sistem Informasi</option>
                <option >Teknik Komputer</option>
            </select>
        </p>
    <p>Angkatan <input type="number" name="angkatan" min="2000" max="2099" required></p>
    <!-- <p>Tanggal Lahir <input type="date" name="tanggal_lahir" required></p> -->
    <button type="submit">Simpan</button>
</form>
<p><a href="tampil.php">Lihat data mahasiswa</a></p>
</body>
</html>
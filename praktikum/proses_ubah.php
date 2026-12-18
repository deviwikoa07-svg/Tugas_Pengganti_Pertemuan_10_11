
<?php
include "koneksi.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location:tampil.php");
    exit;
}
$id = (int)$_POST["id"];
$nim = trim($_POST["nim"]);
$nama = trim($_POST["nama"]);
$jurusan = trim($_POST["jurusan"]);
$angkatan = (int)($_POST["angkatan"]);


if ($id == 0 || $nim == "" || $nama == "" || $jurusan == "" || $angkatan == 0 ) {
    die("Semua kolom wajib diisi. <a href='tampil.php'>Kembali</a>");
}
$cek = mysqli_prepare($koneksi,
    "SELECT id FROM mahasiswa WHERE nim = ? AND id != ?");
mysqli_stmt_bind_param($cek, "si", $nim, $id);
mysqli_stmt_execute($cek);
$hasil = mysqli_stmt_get_result($cek);
if (mysqli_num_rows($hasil) > 0) {
    die("NIM sudah dipakai mahasiswa lain.
    <a href='form_ubah.php?id=$id'>Kembali</a>");
}
$sql = "UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ?, angkatan = ? WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "sssii",
    $nim,
    $nama,
    $jurusan,
    $angkatan,
    $id
);
try {
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) == 0) {
        echo "Tidak ada perubahan data.";
        echo "<a href='form_ubah.php?id=$id'>Kembali</a>";
        exit;
    }

    header("Location: tampil.php?status=diubah");
    exit;

} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo "NIM sudah dipakai mahasiswa lain.";
    } else {
        echo "Gagal mengubah data.";
    }

    echo "<a href='form_ubah.php?id=$id'>Kembali</a>";
}
?>

<?php
include 'koneksi.php';

// 1. Validasi ID di URL
if (!isset($_GET['id_alumni']) || !is_numeric($_GET['id_alumni'])) {
    die("ID tidak valid. <a href='index.php'>Kembali</a>");
}

$id = intval($_GET['id_alumni']);

// 2. Ambil data lama untuk ditampilkan di form
$query = "SELECT * FROM alumni WHERE id_alumni = $id";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan. <a href='index.php'>Kembali</a>");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Alumni</title>
    <link rel="stylesheet" href="style.css"> 
</head>

<body>
    <h2>Edit Data Alumni</h2>
    <form method="POST">
        <input type="hidden" name="id_alumni" value="<?= $data['id_alumni'] ?>">
        
        <label>Nama Lengkap:</label>
        <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required>
        
        <label>Tahun Lulus:</label>
        <input type="number" name="tahun_lulus" value="<?= htmlspecialchars($data['tahun_lulus']) ?>" required>
        
        <label>Jurusan:</label>
        <select name="jurusan" required>
            <option value="">Pilih Jurusan</option>
            <option value="RPL" <?= $data['jurusan'] == 'RPL' ? 'selected' : '' ?>>RPL</option>
            <option value="TKJ" <?= $data['jurusan'] == 'TKJ' ? 'selected' : '' ?>>TKJ</option>
            <option value="TJAT" <?= $data['jurusan'] == 'TJAT' ? 'selected' : '' ?>>TJAT</option>
            <option value="ANIMASI" <?= $data['jurusan'] == 'ANIMASI' ? 'selected' : '' ?>>ANIMASI</option>
        </select>
        
        <label>Pekerjaan Saat Ini:</label>
        <input type="text" name="pekerjaan_saat_ini" value="<?= htmlspecialchars($data['pekerjaan_saat_ini']) ?>" required>
        
        <label>Nomor Telepon:</label>
        <input type="text" name="nomor_telepon" value="<?= htmlspecialchars($data['nomor_telepon']) ?>" required>
        
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>

        <label>Alamat:</label>
        <textarea name="alamat" required><?= htmlspecialchars($data['alamat']) ?></textarea>
        
        <br>
        <button type="submit" name="submit">Update Data</button>
        <a href="index.php" style="text-decoration:none; margin-left:10px;">Batal</a>
    </form>

<?php
// 3. Proses Update Data
// Cek apakah tombol dengan name="submit" ditekan
if (isset($_POST['submit'])) {
    $id_update = intval($_POST['id_alumni']);
    $nama_lengkap = htmlspecialchars($_POST['nama_lengkap']);
    $tahun_lulus = htmlspecialchars($_POST['tahun_lulus']);
    $jurusan = htmlspecialchars($_POST['jurusan']);
    $pekerjaan_saat_ini = htmlspecialchars($_POST['pekerjaan_saat_ini']);
    $nomor_telepon = htmlspecialchars($_POST['nomor_telepon']);
    $email = htmlspecialchars($_POST['email']);
    $alamat = htmlspecialchars($_POST['alamat']);

    $sql = "UPDATE alumni SET 
            nama_lengkap='$nama_lengkap',
            tahun_lulus='$tahun_lulus',
            jurusan='$jurusan',
            pekerjaan_saat_ini='$pekerjaan_saat_ini',
            nomor_telepon='$nomor_telepon',
            email='$email',
            alamat='$alamat'
            WHERE id_alumni=$id_update";

    if (mysqli_query($conn, $sql)) {
        // Redirect ke index.php jika berhasil
        echo "<script>alert('Data berhasil diupdate!'); window.location.href='index.php';</script>";
    } else {
        echo "<p style='color:red;'>Gagal mengupdate data: " . mysqli_error($conn) . "</p>";
    }
}
?>

</body>
<footer>
    &copy; <?= date('Y') ?> UKK LV3 — SMK TELKOM LAMPUNG 2025
</footer>
</html>
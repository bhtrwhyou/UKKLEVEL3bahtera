<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Tambah Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Tambah Data Alumni</h2>
    <form method="POST">
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
        
        <input type="number" name="tahun_lulus" placeholder="Tahun Lulus" required>
        
        <select name="jurusan" required>
            <option value="">Pilih Jurusan</option>
            <option value="RPL">RPL</option>
            <option value="TKJ">TKJ</option>
            <option value="TJAT">TJAT</option>
            <option value="ANIMASI">ANIMASI</option>
        </select>

        <input type="text" name="pekerjaan_saat_ini" placeholder="Pekerjaan Saat Ini" required>

        <input type="text" name="nomor_telepon" placeholder="Nomor Telepon" required>

        <input type="email" name="email" placeholder="Email" required>

        <textarea name="alamat" placeholder="Alamat" required></textarea>

        <button type="submit" name="submit">Simpan</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        // Ambil data dari form
        $nama_lengkap = $_POST['nama_lengkap'];
        $tahun_lulus = $_POST['tahun_lulus'];
        $jurusan = $_POST['jurusan'];
        $pekerjaan_saat_ini = $_POST['pekerjaan_saat_ini'];
        $nomor_telepon = $_POST['nomor_telepon'];
        $email = $_POST['email'];
        $alamat = $_POST['alamat'];

        // Query Insert sesuai struktur tabel di screenshot
        $sql = "INSERT INTO alumni (nama_lengkap, tahun_lulus, jurusan, pekerjaan_saat_ini, nomor_telepon, email, alamat)
                VALUES ('$nama_lengkap', '$tahun_lulus', '$jurusan', '$pekerjaan_saat_ini', '$nomor_telepon', '$email', '$alamat')";

        if (mysqli_query($conn, $sql)) {
            echo "<p style='color:green;'>✅ Data berhasil disimpan! <a href='index.php'>kembali</a></a></p>";
            // Redirect agar tidak resubmit saat refresh (opsional, aktifkan jika perlu)
            // header("Location: index.php"); 
        } else {
            echo "<p style='color:red;'>Gagal menyimpan data: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>

</body>
<footer>
    &copy; <?= date('Y') ?> UKK LV3 — SMK TELKOM LAMPUNG 2025
</footer>

</html>
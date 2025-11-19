<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Alumni</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

    <div class="container-nav">
        <div class="nav">
            <h1>Data Alumni SMK TELKOM LAMPUNG</h1>
            <a href="tambah.php" id="tambahdata">+ Tambah Data Alumni</a>
        </div>
    </div>

    <div class="container-pencarian">
        <form method="GET" style="margin-bottom: 20px;">
            <input type="text" name="cari" placeholder="Cari berdasarkan nama..." value="<?php if (isset($_GET['cari'])) { echo $_GET['cari']; } ?>">
            <button type="submit">Cari</button>
        </form>
    </div>

   <table>
        <tr>
            <th>No</th>
            <th>Nama lengkap</th>
            <th>Tahun Lulus</th>
            <th>Jurusan</th>
            <th>Pekerjaan Saat Ini</th>
            <th>Nomor Telepon</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php
        // LOGIKA PENCARIAN
        if (isset($_GET['cari'])) {
            $cari = $_GET['cari'];
            // Pastikan nama kolom di database sesuai (biasanya huruf kecil semua di database)
            $result = mysqli_query($conn, "SELECT * FROM alumni 
                WHERE nama_lengkap LIKE '%$cari%' 
                OR jurusan LIKE '%$cari%' 
                OR pekerjaan_saat_ini LIKE '%$cari%' 
                OR tahun_lulus LIKE '%$cari%' ");
        } else {
            $result = mysqli_query($conn, "SELECT * FROM alumni");
        }

        // TAMPILKAN DATA
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['id_alumni']}</td>
                <td>{$row['nama_lengkap']}</td>
                <td>{$row['tahun_lulus']}</td>
                <td>{$row['jurusan']}</td>
                <td>{$row['pekerjaan_saat_ini']}</td>
                <td>{$row['nomor_telepon']}</td>
                <td>{$row['email']}</td>
                <td>{$row['alamat']}</td>
                <td>
                    <a href='edit.php?id_alumni={$row['id_alumni']}'>Edit</a> |
                    
                    <a href='hapus.php?id_alumni={$row['id_alumni']}' onclick=\"return confirm('Yakin ingin menghapus?')\">Hapus</a>
                </td>
            </tr>";
        }
        ?>
    </table>

    <div class="footer">© <?= date('Y') ?> UKK LV3 — SMK TELKOM LAMPUNG</div>     

</body>
</html>
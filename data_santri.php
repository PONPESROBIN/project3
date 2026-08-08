<?php
require_once 'config.php';

// Tambah data santri
if (isset($_POST['tambah'])) {
    $nis = clean_input($_POST['nis']);
    $nm_santri = clean_input($_POST['nm_santri']);
    $tgl_lahir = clean_input($_POST['tgl_lahir']);
    $gender = clean_input($_POST['gender']);
    $usia_masuk = clean_input($_POST['usia_masuk']);
    $asal_sekolah = clean_input($_POST['asal_sekolah']);
    $nm_bpk = clean_input($_POST['nm_bpk']);
    $nm_ibu = clean_input($_POST['nm_ibu']);
    $nm_wali = clean_input($_POST['nm_wali']);
    $alamat = clean_input($_POST['alamat']);
    $kotatinggal = clean_input($_POST['kotatinggal']);
    $pkj_ortu = clean_input($_POST['pkj_ortu']);
    $pkj_wali = clean_input($_POST['pkj_wali']);
    $keterangan = clean_input($_POST['keterangan']);
    
    $sql = "INSERT INTO pri_santri VALUES ('$nis', '$nm_santri', '$tgl_lahir', '$gender', 
            '$usia_masuk', '$asal_sekolah', '$nm_bpk', '$nm_ibu', '$nm_wali', '$alamat', 
            '$kotatinggal', '$pkj_ortu', '$pkj_wali', '$keterangan')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data santri berhasil ditambahkan');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// Hapus data santri
if (isset($_GET['hapus'])) {
    $nis = clean_input($_GET['hapus']);
    $sql = "DELETE FROM pri_santri WHERE NIS='$nis'";
    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Santri</title>
</head>
<body>
    <h2>DATA SANTRI</h2>
    <a href="index.php">Kembali</a>
    
    <h3>Tambah Data Santri</h3>
    <form method="POST" action="">
        <table border="1">
            <tr><td>NIS</td><td><input type="text" name="nis" required></td></tr>
            <tr><td>Nama Santri</td><td><input type="text" name="nm_santri" required></td></tr>
            <tr><td>Tanggal Lahir</td><td><input type="date" name="tgl_lahir"></td></tr>
            <tr><td>Gender</td><td>
                <select name="gender">
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </td></tr>
            <tr><td>Usia Masuk</td><td><input type="number" name="usia_masuk"></td></tr>
            <tr><td>Asal Sekolah</td><td><input type="text" name="asal_sekolah"></td></tr>
            <tr><td>Nama Ayah</td><td><input type="text" name="nm_bpk"></td></tr>
            <tr><td>Nama Ibu</td><td><input type="text" name="nm_ibu"></td></tr>
            <tr><td>Nama Wali</td><td><input type="text" name="nm_wali"></td></tr>
            <tr><td>Alamat</td><td><textarea name="alamat"></textarea></td></tr>
            <tr><td>Kota Tinggal</td><td><input type="text" name="kotatinggal"></td></tr>
            <tr><td>Pekerjaan Ortu</td><td><input type="text" name="pkj_ortu"></td></tr>
            <tr><td>Pekerjaan Wali</td><td><input type="text" name="pkj_wali"></td></tr>
            <tr><td>Keterangan</td><td><textarea name="keterangan"></textarea></td></tr>
            <tr><td colspan="2"><input type="submit" name="tambah" value="Tambah Data"></td></tr>
        </table>
    </form>
    
    <h3>Daftar Santri</h3>
    <table border="1" width="80%">
        <tr>
            <th>NIS</th><th>Nama Santri</th><th>Gender</th><th>Asal Sekolah</th><th>Aksi</th>
        </tr>
        <?php
        $sql = "SELECT * FROM pri_santri ORDER BY Nm_santri";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['NIS'] . "</td>";
            echo "<td>" . $row['Nm_santri'] . "</td>";
            echo "<td>" . ($row['Gender'] == 'L' ? 'Laki-laki' : 'Perempuan') . "</td>";
            echo "<td>" . $row['Asal_sekolah'] . "</td>";
            echo "<td><a href='data_santri.php?hapus=" . $row['NIS'] . "'>Hapus</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
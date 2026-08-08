<?php
// data_tahun_ajar.php
require_once 'config.php';

if (isset($_POST['tambah'])) {
    $angt_thn = clean_input($_POST['angt_thn']);
    $mulai = clean_input($_POST['mulai']);
    $akhir = clean_input($_POST['akhir']);
    $keterangan = clean_input($_POST['keterangan']);
    
    $sql = "INSERT INTO th_ajar (Angt_thn, Mulai, Akhir, Keterangan) 
            VALUES ('$angt_thn', '$mulai', '$akhir', '$keterangan')";
    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Tahun Ajaran</title>
</head>
<body>
    <h2>DATA TAHUN AJARAN</h2>
    <a href="index.php">Kembali</a>
    
    <form method="POST" action="">
        <table border="1">
            <tr><td>Tahun Ajaran</td><td><input type="text" name="angt_thn" placeholder="2023/2024" required></td></tr>
            <tr><td>Mulai</td><td><input type="date" name="mulai"></td></tr>
            <tr><td>Akhir</td><td><input type="date" name="akhir"></td></tr>
            <tr><td>Keterangan</td><td><textarea name="keterangan"></textarea></td></tr>
            <tr><td colspan="2"><input type="submit" name="tambah" value="Tambah Tahun Ajaran"></td></tr>
        </table>
    </form>
    
    <h3>Daftar Tahun Ajaran</h3>
    <table border="1" width="80%">
        <tr><th>ID</th><th>Tahun Ajaran</th><th>Mulai</th><th>Akhir</th><th>Keterangan</th></tr>
        <?php
        $sql = "SELECT * FROM th_ajar ORDER BY Mulai DESC";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['Id_th_ajar'] . "</td>";
            echo "<td>" . $row['Angt_thn'] . "</td>";
            echo "<td>" . $row['Mulai'] . "</td>";
            echo "<td>" . $row['Akhir'] . "</td>";
            echo "<td>" . $row['Keterangan'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
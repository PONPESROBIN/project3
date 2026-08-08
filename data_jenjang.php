<?php
require_once 'config.php';

// Tambah jenjang
if (isset($_POST['tambah'])) {
    $nm_jenjang = clean_input($_POST['nm_jenjang']);
    $keterangan = clean_input($_POST['keterangan']);
    
    $sql = "INSERT INTO jenjang (Nm_jenjang, Keterangan) VALUES ('$nm_jenjang', '$keterangan')";
    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Jenjang</title>
</head>
<body>
    <h2>DATA JENJANG</h2>
    <a href="index.php">Kembali</a>
    
    <h3>Tambah Jenjang</h3>
    <form method="POST" action="">
        <table border="1">
            <tr><td>Nama Jenjang</td><td><input type="text" name="nm_jenjang" required></td></tr>
            <tr><td>Keterangan</td><td><textarea name="keterangan"></textarea></td></tr>
            <tr><td colspan="2"><input type="submit" name="tambah" value="Tambah Jenjang"></td></tr>
        </table>
    </form>
    
    <h3>Daftar Jenjang</h3>
    <table border="1" width="50%">
        <tr><th>ID</th><th>Nama Jenjang</th><th>Keterangan</th></tr>
        <?php
        $sql = "SELECT * FROM jenjang";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['Id_jenjang'] . "</td>";
            echo "<td>" . $row['Nm_jenjang'] . "</td>";
            echo "<td>" . $row['Keterangan'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
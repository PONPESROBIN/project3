<?php
require_once 'config.php';

// Proses pembayaran
if (isset($_POST['bayar'])) {
    $nis = clean_input($_POST['nis']);
    $cr_byr = clean_input($_POST['cr_byr']);
    $tgl_trf = clean_input($_POST['tgl_trf']);
    $tgl_bayar = clean_input($_POST['tgl_bayar']);
    $jumlahbayar = clean_input($_POST['jumlahbayar']);
    $usaku = clean_input($_POST['usaku']);
    $byrlengkap = clean_input($_POST['byrlengkap']);
    $kurangbyr = clean_input($_POST['kurangbyr']);
    $keterangan = clean_input($_POST['keterangan']);
    
    $sql = "INSERT INTO bayar (NIS, Cr_byr, Tgl_trf, Tgl_bayar, Jumlahbayar, 
            Usaku, ByrLengkap, KurangByr, Keterangan) 
            VALUES ('$nis', '$cr_byr', '$tgl_trf', '$tgl_bayar', '$jumlahbayar', 
            '$usaku', '$byrlengkap', '$kurangbyr', '$keterangan')";
    
    if (mysqli_query($conn, $sql)) {
        $last_id = mysqli_insert_id($conn);
        echo "<script>alert('Pembayaran berhasil! ID: $last_id');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran SPP</title>
</head>
<body>
    <h2>PEMBAYARAN SPP</h2>
    <a href="index.php">Kembali</a>
    
    <form method="POST" action="">
        <table border="1">
            <tr><td>NIS Santri</td>
                <td><input type="text" name="nis" required>
                    <?php
                    // Tampilkan dropdown santri
                    echo "<select onchange=\"this.form.nis.value=this.value\">";
                    echo "<option value=''>Pilih Santri</option>";
                    $sql = "SELECT NIS, Nm_santri FROM pri_santri";
                    $result = mysqli_query($conn, $sql);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='" . $row['NIS'] . "'>" . $row['Nm_santri'] . " (" . $row['NIS'] . ")</option>";
                    }
                    echo "</select>";
                    ?>
                </td>
            </tr>
            <tr><td>Cara Bayar</td><td><input type="text" name="cr_byr" placeholder="Transfer/Tunai" required></td></tr>
            <tr><td>Tanggal Transfer</td><td><input type="date" name="tgl_trf"></td></tr>
            <tr><td>Tanggal Bayar</td><td><input type="date" name="tgl_bayar" value="<?php echo date('Y-m-d'); ?>" required></td></tr>
            <tr><td>Jumlah Bayar</td><td><input type="number" name="jumlahbayar" required></td></tr>
            <tr><td>Usaku</td><td><input type="text" name="usaku"></td></tr>
            <tr><td>Bayar Lengkap?</td>
                <td><select name="byrlengkap">
                    <option value="Y">Ya</option>
                    <option value="N" selected>Tidak</option>
                </select></td>
            </tr>
            <tr><td>Kurang Bayar</td><td><input type="number" name="kurangbyr" value="0"></td></tr>
            <tr><td>Keterangan</td><td><textarea name="keterangan"></textarea></td></tr>
            <tr><td colspan="2"><input type="submit" name="bayar" value="Simpan Pembayaran"></td></tr>
        </table>
    </form>
    
    <h3>Riwayat Pembayaran</h3>
    <table border="1" width="100%">
        <tr>
            <th>ID</th><th>NIS</th><th>Tanggal Bayar</th><th>Jumlah</th><th>Status</th>
        </tr>
        <?php
        $sql = "SELECT b.*, p.Nm_santri FROM bayar b 
                LEFT JOIN pri_santri p ON b.NIS = p.NIS 
                ORDER BY b.Tgl_bayar DESC LIMIT 20";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['id_bayar'] . "</td>";
            echo "<td>" . $row['NIS'] . " (" . $row['Nm_santri'] . ")</td>";
            echo "<td>" . $row['Tgl_bayar'] . "</td>";
            echo "<td>" . number_format($row['Jumlahbayar'], 0, ',', '.') . "</td>";
            echo "<td>" . ($row['ByrLengkap'] == 'Y' ? 'Lunas' : 'Belum Lunas') . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
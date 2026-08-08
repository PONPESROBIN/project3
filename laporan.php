<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan</title>
</head>
<body>
    <h2>LAPORAN PEMBAYARAN</h2>
    <a href="index.php">Kembali</a>
    
    <h3>Filter Laporan</h3>
    <form method="GET" action="">
        <table border="1">
            <tr>
                <td>Dari Tanggal:</td>
                <td><input type="date" name="dari_tgl"></td>
            </tr>
            <tr>
                <td>Sampai Tanggal:</td>
                <td><input type="date" name="sampai_tgl"></td>
            </tr>
            <tr>
                <td>Status:</td>
                <td>
                    <select name="status">
                        <option value="">Semua</option>
                        <option value="Y">Lunas</option>
                        <option value="N">Belum Lunas</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="submit" name="filter" value="Tampilkan Laporan">
                    <button onclick="window.print()">Cetak Laporan</button>
                </td>
            </tr>
        </table>
    </form>
    
    <h3>Data Laporan</h3>
    <?php
    // Buat query berdasarkan filter
    $where = "WHERE 1=1";
    
    if (isset($_GET['filter'])) {
        if (!empty($_GET['dari_tgl'])) {
            $dari_tgl = clean_input($_GET['dari_tgl']);
            $where .= " AND b.Tgl_bayar >= '$dari_tgl'";
        }
        
        if (!empty($_GET['sampai_tgl'])) {
            $sampai_tgl = clean_input($_GET['sampai_tgl']);
            $where .= " AND b.Tgl_bayar <= '$sampai_tgl'";
        }
        
        if (!empty($_GET['status'])) {
            $status = clean_input($_GET['status']);
            $where .= " AND b.ByrLengkap = '$status'";
        }
    }
    
    $sql = "SELECT b.*, p.Nm_santri FROM bayar b 
            LEFT JOIN pri_santri p ON b.NIS = p.NIS 
            $where 
            ORDER BY b.Tgl_bayar DESC";
    $result = mysqli_query($conn, $sql);
    
    // Hitung total
    $total = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $total += $row['Jumlahbayar'];
    }
    mysqli_data_seek($result, 0); // Reset pointer result
    ?>
    
    <table border="1" width="100%">
        <tr>
            <th>No</th><th>ID Bayar</th><th>NIS</th><th>Nama Santri</th>
            <th>Tanggal Bayar</th><th>Jumlah Bayar</th><th>Status</th><th>Keterangan</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td align='center'>" . $no++ . "</td>";
            echo "<td>" . $row['id_bayar'] . "</td>";
            echo "<td>" . $row['NIS'] . "</td>";
            echo "<td>" . $row['Nm_santri'] . "</td>";
            echo "<td>" . $row['Tgl_bayar'] . "</td>";
            echo "<td align='right'>" . number_format($row['Jumlahbayar'], 0, ',', '.') . "</td>";
            echo "<td>" . ($row['ByrLengkap'] == 'Y' ? 'Lunas' : 'Belum') . "</td>";
            echo "<td>" . $row['Keterangan'] . "</td>";
            echo "</tr>";
        }
        ?>
        <tr>
            <td colspan="5" align="right"><strong>TOTAL:</strong></td>
            <td align="right"><strong><?php echo number_format($total, 0, ',', '.'); ?></strong></td>
            <td colspan="2"></td>
        </tr>
    </table>
    
    <h3>Query SQL untuk Laporan:</h3>
    <textarea rows="4" cols="100" readonly><?php echo $sql; ?></textarea>
    
    <br><br>
    <form method="POST" action="">
        <input type="submit" name="run_query" value="Jalankan Query Manual">
        <textarea name="custom_query" rows="4" cols="100" placeholder="Masukkan query SQL disini..."></textarea>
    </form>
    
    <?php
    // Jalankan query manual
    if (isset($_POST['run_query']) && !empty($_POST['custom_query'])) {
        $custom_query = $_POST['custom_query'];
        echo "<h4>Hasil Query:</h4>";
        
        $custom_result = mysqli_query($conn, $custom_query);
        if ($custom_result) {
            echo "<table border='1' width='100%'>";
            // Tampilkan header
            $fields = mysqli_fetch_fields($custom_result);
            echo "<tr>";
            foreach ($fields as $field) {
                echo "<th>" . $field->name . "</th>";
            }
            echo "</tr>";
            
            // Tampilkan data
            while ($row = mysqli_fetch_assoc($custom_result)) {
                echo "<tr>";
                foreach ($row as $value) {
                    echo "<td>" . $value . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    ?>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>APLIKASI BAYAR SPP</title>
</head>
<body>
    <?php include 'config.php'; ?>
    <h1>APLIKASI BAYAR SPP</h1>
    <h2>SISTEM PEMBAYARAN SEKOLAH</h2>
    
    <table border="1" width="50%">
        <tr>
            <td width="20%" valign="top">
                <h3>MENU UTAMA</h3>
                <ul>
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="data_santri.php">Data Santri</a></li>
                    <li><a href="data_jenjang.php">Data Jenjang</a></li>
                    <li><a href="data_tahun_ajar.php">Data Tahun Ajaran</a></li>
                    <li><a href="data_tarif.php">Data Tarif</a></li>
                    <li><a href="pembayaran.php">Pembayaran SPP</a></li>
                    <li><a href="cetak_bukti.php">Cetak Bukti</a></li>
                    <li><a href="laporan.php">Laporan</a></li>
                </ul>
            </td>
            <td valign="top">
                <h3>DASHBOARD</h3>
                <p>Selamat datang di aplikasi BAYAR SPP</p>
                <p>Fitur yang tersedia:</p>
                <ol>
                    <li>Manajemen Data Santri</li>
                    <li>Manajemen Jenjang Pendidikan</li>
                    <li>Manajemen Tahun Ajaran</li>
                    <li>Manajemen Tarif Biaya</li>
                    <li>Transaksi Pembayaran</li>
                    <li>Cetak Bukti Pembayaran (PDF)</li>
                    <li>Laporan Keuangan</li>
                </ol>
            </td>
        </tr>
    </table>
</body>
</html>
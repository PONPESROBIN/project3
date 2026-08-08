<?php
require_once('config.php');
require('fpdf/fpdf.php');

// Fungsi untuk membuat PDF
class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'BUKTI PEMBAYARAN SPP', 0, 1, 'C');
        $this->SetFont('Arial', '', 12);
        $this->Cell(0, 10, 'Pondok Pesantren XYZ', 0, 1, 'C');
        $this->Ln(10);
    }
    
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo(), 0, 0, 'C');
    }
}

if (isset($_GET['id'])) {
    $id = clean_input($_GET['id']);
    
    // Ambil data pembayaran
    $sql = "SELECT b.*, p.Nm_santri, p.Nm_Bpk, p.Nm_Ibu, p.Alamat 
            FROM bayar b 
            JOIN pri_santri p ON b.NIS = p.NIS 
            WHERE b.id_bayar = '$id'";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($result);
    
    // Buat PDF
    $pdf = new PDF();
    $pdf->AddPage();
    
    // Data pembayaran
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(40, 10, 'ID Pembayaran:', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, $data['id_bayar'], 0, 1);
    
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(40, 10, 'NIS:', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, $data['NIS'], 0, 1);
    
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(40, 10, 'Nama Santri:', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, $data['Nm_santri'], 0, 1);
    
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(40, 10, 'Tanggal Bayar:', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, $data['Tgl_bayar'], 0, 1);
    
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(40, 10, 'Jumlah Bayar:', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, 'Rp ' . number_format($data['Jumlahbayar'], 0, ',', '.'), 0, 1);
    
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(40, 10, 'Status:', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, ($data['ByrLengkap'] == 'Y' ? 'LUNAS' : 'BELUM LUNAS'), 0, 1);
    
    $pdf->Ln(10);
    
    // Tanda tangan
    $pdf->Cell(0, 10, 'Mengetahui,', 0, 1, 'C');
    $pdf->Ln(20);
    $pdf->Cell(0, 10, '(____________________)', 0, 1, 'C');
    $pdf->Cell(0, 10, 'Bendahara', 0, 1, 'C');
    
    // Output PDF
    $pdf->Output('Bukti_Bayar_' . $data['NIS'] . '.pdf', 'I');
} else {
    echo "ID pembayaran tidak ditemukan.";
}
?>
<?php
// cetak_surat.php
require_once 'koneksi.php';
require_once('fpdf/fpdf.php');
session_start();
if (!isset($_SESSION['user_id'])) {
    die('Akses ditolak');
}
$id_surat = intval($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? '';
if ($role === 'admin' || $role === 'kades') {
    $q = $conn->query("SELECT * FROM pelayanan_surat WHERE id_surat=$id_surat LIMIT 1");
} else {
    $q = $conn->query("SELECT * FROM pelayanan_surat WHERE id_surat=$id_surat AND id_user=$user_id LIMIT 1");
}
if (!$q || $q->num_rows == 0) die('Data surat tidak ditemukan');
$row = $q->fetch_assoc();
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Surat Pengajuan - Desa Linggar',0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Ln(8);
$pdf->Cell(50,8,'Jenis Surat',0,0); $pdf->Cell(80,8,': '.$row['jenis_surat'],0,1);
$pdf->Cell(50,8,'Tanggal Pengajuan',0,0); $pdf->Cell(80,8,': '.$row['tanggal_pengajuan'],0,1);
$pdf->Cell(50,8,'Status',0,0); $pdf->Cell(80,8,': '.$row['status'],0,1);
$pdf->Ln(8);
$pdf->MultiCell(0,8,'Keterangan: '.($row['keterangan'] ?? '-'));
$pdf->Ln(12);
$pdf->SetFont('Arial','I',10);
$pdf->Cell(0,8,'Dicetak otomatis dari website pelayanan desa',0,1,'C');
$pdf->Output('I','Surat_'.$row['id_surat'].'.pdf');
?>
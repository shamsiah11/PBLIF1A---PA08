<?php
// P14: export PDF memakai library FPDF, AddPage(), Cell(), dan Output().
require_once __DIR__ . '/config/laporan_export.php';
require_once __DIR__ . '/fpdf/fpdf.php';
mulai_sesi();

if (!sudah_login() || !adalah_admin()) {
    header('Location: login.php');
    exit;
}

$dari = trim($_GET['dari'] ?? '');
$sampai = trim($_GET['sampai'] ?? '');
if (!tanggal_export_valid($dari) || !tanggal_export_valid($sampai) || ($dari !== '' && $sampai !== '' && $sampai < $dari)) {
    http_response_code(400);
    exit('Periode laporan tidak valid.');
}

$baris = laporan_export_data($dari, $sampai);

class PDFLaporan extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, teks_pdf('Laporan Kegiatan Organisasi'), 0, 1, 'C');
        $this->Ln(3);
        $this->SetFont('Arial', 'B', 8);
        $lebar = [75, 34, 32, 25, 25, 25, 25, 36];
        $judul = ['Kegiatan', 'Tanggal', 'Status', 'Peserta', 'Hadir', 'Izin', 'Alpa', 'Kehadiran'];
        foreach ($judul as $i => $teks) {
            $this->Cell($lebar[$i], 8, teks_pdf($teks), 1, 0, 'C');
        }
        $this->Ln();
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, teks_pdf('Halaman ') . $this->PageNo(), 0, 0, 'C');
    }
}

$pdf = new PDFLaporan('L', 'mm', 'A4');
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(true, 20);
$pdf->AddPage();
$pdf->SetFont('Arial', '', 8);
$lebar = [75, 34, 32, 25, 25, 25, 25, 36];

foreach ($baris as $b) {
    $nilai = [
        $b['nama'], tgl($b['tanggal']), $b['status'],
        $b['jumlah'], $b['hadir'], $b['izin'], $b['alpa'], $b['persen']
    ];
    foreach ($nilai as $i => $teks) {
        $pdf->Cell($lebar[$i], 8, teks_pdf($teks), 1, 0, $i < 3 ? 'L' : 'C');
    }
    $pdf->Ln();
}

if (!$baris) {
    $pdf->Cell(array_sum($lebar), 9, teks_pdf('Tidak ada laporan pada periode ini.'), 1, 1, 'C');
}

$pdf->Output('D', 'Laporan_Kegiatan.pdf');
exit;

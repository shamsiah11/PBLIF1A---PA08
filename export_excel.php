<?php
// P14: export Excel memakai header HTTP dan tabel HTML yang dihasilkan PHP.
require_once __DIR__ . '/config/laporan_export.php';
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
$namaFile = 'Laporan_Kegiatan_' . date('Ymd_His') . '.xls';

header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $namaFile . '"');
header('Cache-Control: max-age=0');
echo "\xEF\xBB\xBF";
?>
<table border="1">
    <thead>
        <tr>
            <th>Kegiatan</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Peserta</th>
            <th>Hadir</th>
            <th>Izin</th>
            <th>Alpa</th>
            <th>Kehadiran</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($baris as $b): ?>
            <tr>
                <td><?= e($b['nama']) ?></td>
                <td><?= e(tgl($b['tanggal'])) ?></td>
                <td><?= e($b['status']) ?></td>
                <td><?= (int) $b['jumlah'] ?></td>
                <td><?= (int) $b['hadir'] ?></td>
                <td><?= (int) $b['izin'] ?></td>
                <td><?= (int) $b['alpa'] ?></td>
                <td><?= e($b['persen']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$baris): ?>
            <tr><td colspan="8">Tidak ada laporan pada periode ini.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
require_once __DIR__ . '/config/fungsi.php';

mulai_sesi();

if (!sudah_login()) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['pengguna']['r'];

$halamanAktif = $_GET['page'] ?? basename($_SERVER['PHP_SELF'], '.php');

if (!adalah_admin() && !in_array($halamanAktif, ['dashboard', 'kegiatan'], true)) {
    header("Location: agendom.php?page=dashboard");
    exit;
}
?>

<?php
// Filter periode dari alamat (?dari=...&sampai=...); perhitungan dikerjakan PHP.
$mulai = nilai_get('dari');
$sampai = nilai_get('sampai');
$pesanPeriode = '';

if ($mulai !== '' && $sampai !== '' && $sampai < $mulai) {
    $pesanPeriode = 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.';
    $sampai = '';
}

$L = [];
foreach (kegiatan_semua() as $k) {
    if ($mulai !== '' && $k['tanggal'] < $mulai) {
        continue;
    }
    if ($sampai !== '' && $k['tanggal'] > $sampai) {
        continue;
    }
    $L[] = $k;
}
usort($L, function ($a, $b) {
    return strcmp($a['tanggal'], $b['tanggal']);
});

$total = ['peserta' => 0, 'Hadir' => 0, 'Izin' => 0, 'Alpa' => 0];
$baris = [];
foreach ($L as $k) {
    $h = hadir_untuk($k['id']);
    $hitung = ['Hadir' => 0, 'Izin' => 0, 'Alpa' => 0];
    foreach ($h as $status) {
        if (isset($hitung[$status])) {
            $hitung[$status]++;
        }
    }
    $jumlah = count($h);

    $persen = '-';
    if ($jumlah > 0) {
        $persen = round($hitung['Hadir'] / $jumlah * 100) . '%';
    }

    $total['peserta'] += $jumlah;
    $total['Hadir'] += $hitung['Hadir'];
    $total['Izin'] += $hitung['Izin'];
    $total['Alpa'] += $hitung['Alpa'];

    $baris[] = [
        'nama' => $k['nama'],
        'tanggal' => $k['tanggal'],
        'status' => $k['status'],
        'jumlah' => $jumlah,
        'Hadir' => $hitung['Hadir'],
        'Izin' => $hitung['Izin'],
        'Alpa' => $hitung['Alpa'],
        'persen' => $persen,
    ];
}
?>

<div class="row">
    <h2 style="margin:0">Laporan</h2>

    <div class="export-menu">
        <button type="button" class="b p" data-toggle="exportOptions">Export ▼</button>

        <div id="exportOptions" class="export-options" hidden>
            <a href="export_pdf.php?dari=<?= urlencode($mulai) ?>&amp;sampai=<?= urlencode($sampai) ?>">Export PDF</a>
            <a href="export_excel.php?dari=<?= urlencode($mulai) ?>&amp;sampai=<?= urlencode($sampai) ?>">Export Excel</a>
        </div>

        <button type="button" class="b" data-cetak>Print</button>
    </div>
</div>

<?php if ($pesanPeriode !== ''): ?>
    <div class="card galat" role="alert"><?= e($pesanPeriode) ?></div>
<?php endif; ?>

<!-- Filter periode -->
<form method="get" action="agendom.php" class="filters" style="margin:15px 0">
    <input type="hidden" name="page" value="laporan">

    <div>
        <label for="lapMulai">Dari tanggal</label>
        <input type="date" id="lapMulai" name="dari" value="<?= e($mulai) ?>" data-auto>
    </div>

    <div>
        <label for="lapSelesai">Sampai tanggal</label>
        <input type="date" id="lapSelesai" name="sampai" value="<?= e($sampai) ?>" data-auto>
    </div>

    <a class="b" href="<?= e(buat_url('laporan')) ?>" style="align-self:flex-end">Reset</a>
</form>

<!-- Ringkasan laporan -->
<div class="stats">
    <div class="card stat">
        <span>Total kegiatan</span>
        <b id="totalKegiatan"><?= count($L) ?></b>
    </div>

    <div class="card stat">
        <span>Total peserta</span>
        <b id="totalPeserta"><?= (int) $total['peserta'] ?></b>
    </div>

    <div class="card stat">
        <span>Total hadir</span>
        <b id="totalHadir"><?= (int) $total['Hadir'] ?></b>
    </div>

    <div class="card stat">
        <span>Total izin</span>
        <b id="totalIzin"><?= (int) $total['Izin'] ?></b>
    </div>

    <div class="card stat">
        <span>Total alpa</span>
        <b id="totalAlpa"><?= (int) $total['Alpa'] ?></b>
    </div>
</div>

<!-- Tabel laporan -->
<div class="card tw" style="padding:0" id="tabelLaporanBox">
    <table id="tabelLaporanTabel">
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

        <tbody id="tabelLaporan">
            <?php foreach ($baris as $b): ?>
                <tr>
                    <td><?= e($b['nama']) ?></td>
                    <td><?= e(tgl($b['tanggal'])) ?></td>
                    <td><span class="tag <?= e($b['status']) ?>"><?= e($b['status']) ?></span></td>
                    <td><?= (int) $b['jumlah'] ?></td>
                    <td><?= (int) $b['Hadir'] ?></td>
                    <td><?= (int) $b['Izin'] ?></td>
                    <td><?= (int) $b['Alpa'] ?></td>
                    <td><?= e($b['persen']) ?></td>
                </tr>
            <?php endforeach; ?>

            <?php if (count($baris) === 0): ?>
                <tr>
                    <td colspan="8" class="empty">Tidak ada laporan pada periode ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

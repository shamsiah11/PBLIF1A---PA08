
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
// Semua angka dihitung di sini (PHP); tidak ada JavaScript yang mengolah data.
$semua = kegiatan_semua();
$hariIni = date('Y-m-d');
$bulanIni = substr($hariIni, 0, 7);

$jumlahBulan = 0;
$jumlahPeserta = 0;
$jumlahSelesai = 0;
$akan = [];

foreach ($semua as $k) {
    if (substr($k['tanggal'], 0, 7) === $bulanIni) {
        $jumlahBulan++;
    }
    $jumlahPeserta += jumlah_peserta($k);
    if ($k['status'] === 'Selesai') {
        $jumlahSelesai++;
    }
    if ($k['tanggal'] >= $hariIni && $k['status'] !== 'Batal') {
        $akan[] = $k;
    }
}

usort($akan, function ($a, $b) {
    return strcmp($a['tanggal'], $b['tanggal']);
});
$akan = array_slice($akan, 0, 5);

$aktivitas = aktivitas_semua();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
</head>
<body>
  
<h2>Dashboard</h2>

<div class="stats">
  <div class="card stat">
    <span>Jumlah kegiatan bulan ini</span>
    <b id="jumlahBulan"><?= (int) $jumlahBulan ?></b>
  </div>
  <div class="card stat">
    <span>Peserta terdaftar</span>
    <b id="jumlahPeserta"><?= (int) $jumlahPeserta ?></b>
  </div>
  <div class="card stat">
    <span>Kegiatan selesai</span>
    <b id="jumlahSelesai"><?= (int) $jumlahSelesai ?></b>
  </div>
</div>

<div class="card">
  <div class="row">
    <h3>Agenda terdekat</h3>
    <a class="b" href="<?= e(buat_url('kegiatan')) ?>">Lihat semua</a>
  </div>

  <div class="tw">
    <table>
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Kegiatan</th>
          <th>Lokasi</th>
        </tr>
      </thead>
      <tbody id="agendaTerdekat">
        <?php foreach ($akan as $k): ?>
          <tr>
            <td><?= e(tgl($k['tanggal'])) ?></td>
            <td><?= e($k['nama']) ?></td>
            <td><?= e($k['lokasi']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php if (count($akan) === 0): ?>
      <div id="agendaKosong" class="empty">
        Belum ada agenda mendatang.
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="card" style="margin-top:16px">
  <div class="row">
    <h3>Aktivitas Terbaru</h3>
    <span class="mu" id="jumlahAktivitas"><?= count($aktivitas) ?> aktivitas</span>
  </div>

  <div id="daftarAktivitas">
    <?php if (count($aktivitas) > 0): ?>
      <div style="max-height:300px;overflow-y:auto">
        <?php foreach ($aktivitas as $a): ?>
          <div style="padding:12px 0;border-bottom:1px solid var(--ln)">
            <b><?= e($a['aksi']) ?></b>
            <div><?= e($a['detail']) ?></div>
            <small class="mu">
              <?= e($a['pelaku']) ?> •
              <?= e(waktu_tampil($a['waktu'])) ?>
            </small>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty">Belum ada aktivitas yang tercatat.</div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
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
// Filter dibaca dari alamat (GET); penyaringan dan pembagian halaman dikerjakan PHP.
$f = [
    'kategori' => nilai_get('kategori'),
    'status' => nilai_get('status'),
    'bulan' => nilai_get('bulan'),
    'pic' => nilai_get('pic'),
    'q' => nilai_get('q'),
];

$semua = kegiatan_semua();

$daftarPic = [];
foreach ($semua as $k) {
    $p = trim($k['pic']);
    if ($p !== '' && !in_array($p, $daftarPic, true)) {
        $daftarPic[] = $p;
    }
}

$q = strtolower($f['q']);
$hasil = [];
foreach ($semua as $k) {
    if ($f['kategori'] !== '' && $k['kategori'] !== $f['kategori']) {
        continue;
    }
    if ($f['status'] !== '' && $k['status'] !== $f['status']) {
        continue;
    }
    if ($f['bulan'] !== '' && substr($k['tanggal'], 0, 7) !== $f['bulan']) {
        continue;
    }
    if ($f['pic'] !== '' && $k['pic'] !== $f['pic']) {
        continue;
    }
    if ($q !== '') {
        $gabung = strtolower($k['nama'] . $k['kategori'] . $k['tanggal'] . $k['pic'] . $k['status']);
        if (strpos($gabung, $q) === false) {
            continue;
        }
    }
    $hasil[] = $k;
}

usort($hasil, function ($a, $b) {
    return strcmp($a['tanggal'], $b['tanggal']);
});

// Pembagian halaman: 5 baris per halaman
$per = 5;
$jumlahHal = max(1, (int) ceil(count($hasil) / $per));
$hal = (int) nilai_get('hal');
if ($hal < 1) {
    $hal = 1;
}
if ($hal > $jumlahHal) {
    $hal = $jumlahHal;
}
$baris = array_slice($hasil, ($hal - 1) * $per, $per);

// Parameter yang dibawa saat pindah halaman
$param = [
    'kategori' => $f['kategori'],
    'status' => $f['status'],
    'bulan' => $f['bulan'],
    'pic' => $f['pic'],
    'q' => $f['q'],
];
?>

<div class="row">
  <h2 style="margin:0">Data Kegiatan</h2>
  <?php if (adalah_admin()): ?>
    <div class="act">
      <a class="b" href="<?= e(buat_url('kategori')) ?>">Kelola Kategori</a>
      <a class="b p" href="<?= e(buat_url('form')) ?>">Tambah Kegiatan</a>
    </div>
  <?php endif; ?>
</div>

<form method="get" action="agendom.php" class="filters" style="margin-bottom:12px">
  <input type="hidden" name="page" value="kegiatan">
  <input type="hidden" name="q" value="<?= e($f['q']) ?>">

  <select name="kategori" id="filterKategori" aria-label="Kategori" data-auto>
    <?= opsi(kategori_semua(), $f['kategori'], 'Kategori') ?>
  </select>

  <select name="status" id="filterStatus" aria-label="Status" data-auto>
    <?= opsi(status_semua(), $f['status'], 'Status') ?>
  </select>

  <input type="month" name="bulan" id="filterBulan" aria-label="Bulan" value="<?= e($f['bulan']) ?>" data-auto>

  <select name="pic" id="filterPIC" aria-label="PIC" data-auto>
    <?= opsi($daftarPic, $f['pic'], 'PIC') ?>
  </select>

  <noscript><button class="b" type="submit">Terapkan</button></noscript>
</form>

<div class="card tw" style="padding:0" id="kegiatanBox">
  <?php if (count($baris) > 0): ?>
    <table id="tabelKegiatan">
      <thead>
        <tr>
          <th>Nama kegiatan</th>
          <th>Kategori</th>
          <th>Tanggal</th>
          <th>Waktu</th>
          <th>Lokasi</th>
          <th>PIC</th>
          <th>Status</th>
          <?php if (adalah_admin()): ?><th>Aksi</th><?php endif; ?>
        </tr>
      </thead>
      <tbody id="daftarKegiatan">
        <?php foreach ($baris as $k): ?>
          <tr>
            <td>
              <button type="button" class="nama-kegiatan" data-buka="detail-<?= (int) $k['id'] ?>">
                <?= e($k['nama']) ?>
              </button>
            </td>
            <td><?= e($k['kategori']) ?></td>
            <td><?= e(tgl($k['tanggal'])) ?></td>
            <td><?= e(tampil($k['jamMulai'])) ?> - <?= e(tampil($k['jamSelesai'])) ?></td>
            <td><?= e($k['lokasi']) ?></td>
            <td><?= e($k['pic']) ?></td>
            <td><span class="tag <?= e($k['status']) ?>"><?= e($k['status']) ?></span></td>
            <?php if (adalah_admin()): ?>
              <td>
                <a class="lk" href="<?= e(buat_url('form', ['id' => $k['id']])) ?>">Edit</a>
                |
                <form class="sebaris" method="post" action="aksi.php?do=kegiatan_hapus"
                      data-konfirmasi="Hapus kegiatan “<?= e($k['nama']) ?>”?">
                  <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
                  <button type="submit" class="lk d">Hapus</button>
                </form>
              </td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div id="kegiatanKosong" class="empty">
      Tidak ada kegiatan yang cocok. Ubah filter untuk melihat kegiatan lain.
    </div>
  <?php endif; ?>
</div>

<!-- Nomor halaman -->
<div class="pg" id="paging">
  <?php if ($hal < 2): ?>
    <span class="b mati">&lt;</span>
  <?php else: ?>
    <a class="b" href="<?= e(buat_url('kegiatan', $param + ['hal' => $hal - 1])) ?>">&lt;</a>
  <?php endif; ?>

  <?php for ($i = 1; $i <= $jumlahHal; $i++): ?>
    <a class="b <?= $i === $hal ? 'on' : '' ?>" href="<?= e(buat_url('kegiatan', $param + ['hal' => $i])) ?>"><?= $i ?></a>
  <?php endfor; ?>

  <?php if ($hal >= $jumlahHal): ?>
    <span class="b mati">&gt;</span>
  <?php else: ?>
    <a class="b" href="<?= e(buat_url('kegiatan', $param + ['hal' => $hal + 1])) ?>">&gt;</a>
  <?php endif; ?>
</div>

<!-- Modal Detail Kegiatan: satu untuk setiap baris, dibuka/ditutup oleh JavaScript -->
<?php foreach ($baris as $k): ?>
  <div class="detail-overlay" id="detail-<?= (int) $k['id'] ?>" hidden>
    <div class="detail-box">
      <div class="detail-header">
        <h2>Detail Kegiatan</h2>
        <button type="button" data-tutup>×</button>
      </div>

      <h3><?= e($k['nama']) ?></h3>

      <div class="detail-status">
        <span class="tag <?= e($k['status']) ?>"><?= e($k['status']) ?></span>
      </div>

      <h4>Deskripsi Kegiatan</h4>
      <p><?= e($k['deskripsi'] !== '' ? $k['deskripsi'] : 'Belum ada deskripsi kegiatan.') ?></p>

      <h4>Informasi Kegiatan</h4>
      <div class="detail-info">
        <p><b>Kategori:</b> <span><?= e($k['kategori']) ?></span></p>
        <p><b>Tanggal:</b> <span><?= e(tgl($k['tanggal'])) ?></span></p>
        <p><b>Lokasi:</b> <span><?= e($k['lokasi']) ?></span></p>
        <p><b>PIC:</b> <span><?= e($k['pic']) ?></span></p>
        <p><b>Jumlah Peserta:</b> <span><?= (int) $k['peserta'] ?></span></p>
      </div>

      <button type="button" class="b p" data-tutup>Tutup</button>
    </div>
  </div>
<?php endforeach; ?>

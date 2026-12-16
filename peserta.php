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
$semuaKegiatan = kegiatan_semua();

// Kegiatan yang dipilih (?pk=...), bawaan: kegiatan pertama
$pk = (int) nilai_get('pk');
$dipilih = null;
foreach ($semuaKegiatan as $k) {
    if ($k['id'] === $pk) {
        $dipilih = $k;
    }
}
if ($dipilih === null && count($semuaKegiatan) > 0) {
    $dipilih = $semuaKegiatan[0];
    $pk = $dipilih['id'];
}

$terdaftar = [];
$belum = [];
$h = [];
$jumlahStatus = ['Hadir' => 0, 'Izin' => 0, 'Alpa' => 0];

if ($dipilih !== null) {
    $h = hadir_untuk($pk);
    foreach (anggota_semua() as $a) {
        if (isset($h[$a['id']])) {
            $terdaftar[] = $a;
            if (isset($jumlahStatus[$h[$a['id']]])) {
                $jumlahStatus[$h[$a['id']]]++;
            }
        } else {
            $belum[] = $a;
        }
    }
}
?>

<div class="row">
    <h2 style="margin:0">Peserta</h2>
</div>

<?php if ($dipilih === null): ?>
    <div class="card empty">Belum ada kegiatan. Tambahkan kegiatan terlebih dahulu.</div>
<?php else: ?>

<div class="row">
    <form method="get" action="agendom.php" style="min-width:240px;flex:1;max-width:440px">
        <input type="hidden" name="page" value="peserta">
        <label for="pk">Kegiatan</label>
        <select id="pk" name="pk" data-auto>
            <?php foreach ($semuaKegiatan as $k): ?>
                <option value="<?= (int) $k['id'] ?>"<?= $k['id'] === $pk ? ' selected' : '' ?>>
                    <?= e($k['nama']) ?> - <?= e(tgl($k['tanggal'])) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <button type="button" class="b p" id="btnTambahPeserta" data-toggle="formPeserta">
        Tambah peserta
    </button>
</div>

<!-- Form tambah peserta: dibuka/ditutup oleh JavaScript -->
<div id="formPeserta" hidden>
    <form class="card" method="post" action="aksi.php?do=peserta_tambah"
          style="margin-bottom:14px;border-style:dashed">
        <input type="hidden" name="kegiatan" value="<?= (int) $pk ?>">
        <h3>Pilih anggota</h3>

        <div id="daftarAnggotaPeserta">
            <?php foreach ($belum as $a): ?>
                <label class="chk">
                    <input type="checkbox" class="pc" name="anggota[]" value="<?= (int) $a['id'] ?>">
                    <?= e($a['nama']) ?>
                    <span class="mu"><?= e($a['nim']) ?></span>
                </label>
            <?php endforeach; ?>

            <?php if (count($belum) === 0): ?>
                <div class="empty">
                    Semua anggota sudah terdaftar di kegiatan ini.
                </div>
            <?php endif; ?>
        </div>

        <div class="act">
            <button type="button" class="b" data-toggle="formPeserta">Batal</button>
            <?php if (count($belum) > 0): ?>
                <button type="submit" class="b p">Tambahkan</button>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="stats" id="statPeserta">
    <div class="card stat">
        <span>Hadir</span>
        <b id="jumlahHadir"><?= (int) $jumlahStatus['Hadir'] ?></b>
    </div>

    <div class="card stat">
        <span>Izin</span>
        <b id="jumlahIzin"><?= (int) $jumlahStatus['Izin'] ?></b>
    </div>

    <div class="card stat">
        <span>Alpa</span>
        <b id="jumlahAlpa"><?= (int) $jumlahStatus['Alpa'] ?></b>
    </div>
</div>

<form method="post" action="aksi.php?do=peserta_simpan">
    <input type="hidden" name="kegiatan" value="<?= (int) $pk ?>">

    <div class="card tw" style="padding:0" id="tabelPeserta">
        <?php if (count($terdaftar) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Jabatan</th>
                        <th>Kehadiran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($terdaftar as $i => $a): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= e($a['nama']) ?></td>
                            <td><?= e($a['nim']) ?></td>
                            <td><?= e($a['jabatan']) ?></td>
                            <td>
                                <select id="s<?= (int) $a['id'] ?>" name="status[<?= (int) $a['id'] ?>]" style="width:auto"
                                        aria-label="Kehadiran <?= e($a['nama']) ?>">
                                    <?= opsi(kehadiran_semua(), $h[$a['id']]) ?>
                                </select>
                            </td>
                            <td>
                                <button type="submit" class="lk d" name="hapus" value="<?= (int) $a['id'] ?>"
                                        formaction="aksi.php?do=peserta_hapus"
                                        data-konfirmasi="Hapus peserta “<?= e($a['nama']) ?>” dari kegiatan ini?">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty">
                Belum ada peserta. Klik Tambah peserta untuk memilih anggota.
            </div>
        <?php endif; ?>
    </div>

    <div class="row" style="margin-top:14px">
        <span class="mu">
            Anggota yang sudah terdaftar tidak muncul lagi di daftar tambah.
        </span>

        <?php if (count($terdaftar) > 0): ?>
            <button type="submit" class="b p">Simpan kehadiran</button>
        <?php endif; ?>
    </div>
</form>

<?php endif; ?>

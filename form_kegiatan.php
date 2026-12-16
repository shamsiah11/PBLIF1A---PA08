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
// Mode tambah (tanpa id) atau ubah (?id=...). Isian dibaca dari PHP.
$id = (int) nilai_get('id');
$ada = null;
if ($id > 0) {
    $ada = kegiatan_cari($id);
}

// Isian awal
$x = [
    'nama' => '',
    'kategori' => 'Rapat',
    'tanggal' => date('Y-m-d'),
    'jamMulai' => '',
    'jamSelesai' => '',
    'lokasi' => '',
    'status' => 'auto',
    'pic' => '',
    'peserta' => '0',
    'deskripsi' => '',
    'kbaru' => '',
];

if ($ada !== null) {
    $x['nama'] = $ada['nama'];
    $x['kategori'] = $ada['kategori'];
    $x['tanggal'] = $ada['tanggal'];
    $x['jamMulai'] = $ada['jamMulai'];
    $x['jamSelesai'] = $ada['jamSelesai'];
    $x['lokasi'] = $ada['lokasi'];
    $x['status'] = ($ada['status'] === 'Batal') ? 'Batal' : 'auto';
    $x['pic'] = $ada['pic'];
    $x['peserta'] = (string) $ada['peserta'];
    $x['deskripsi'] = $ada['deskripsi'];
}

// Jika sebelumnya ada kesalahan isi, tampilkan lagi isian terakhir
$lama = $_SESSION['lama'] ?? null;
unset($_SESSION['lama']);
if (is_array($lama)) {
    foreach ($x as $kunci => $nilai) {
        if (isset($lama[$kunci]) && !is_array($lama[$kunci])) {
            $x[$kunci] = (string) $lama[$kunci];
        }
    }
}

$daftarKategori = kategori_semua();
$tampilKategoriBaru = ($x['kategori'] === '__baru');
?>

<h2 id="judulFormKegiatan"><?= $id > 0 ? 'Edit kegiatan' : 'Tambah kegiatan' ?></h2>

<?php if ($id > 0 && $ada === null): ?>
  <div class="card empty">Kegiatan tidak ditemukan.</div>
  <div class="act">
    <a class="b" href="<?= e(buat_url('kegiatan')) ?>">Kembali</a>
  </div>
<?php else: ?>

<form class="card" method="post" action="aksi.php?do=kegiatan_simpan">
    <input type="hidden" name="id" value="<?= (int) $id ?>">

    <div class="grid" id="f">

        <div>
            <label for="nama">Nama kegiatan</label>
            <input id="nama" name="nama" value="<?= e($x['nama']) ?>">
        </div>

        <div>
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" data-kategori-baru>
                <?= opsi($daftarKategori, $x['kategori']) ?>
            </select>
        </div>

        <div>
            <label for="tanggal">Tanggal</label>
            <input id="tanggal" name="tanggal" type="date" value="<?= e($x['tanggal']) ?>">
        </div>

        <div>
            <label for="jamMulai">Jam Mulai</label>
            <input id="jamMulai" name="jamMulai" type="time" value="<?= e($x['jamMulai']) ?>">
        </div>

        <div>
            <label for="jamSelesai">Jam Selesai</label>
            <input id="jamSelesai" name="jamSelesai" type="time" value="<?= e($x['jamSelesai']) ?>">
        </div>

        <div>
            <label for="lokasi">Lokasi</label>
            <input id="lokasi" name="lokasi" value="<?= e($x['lokasi']) ?>">
        </div>

        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="auto"<?= $x['status'] === 'Batal' ? '' : ' selected' ?>>Otomatis berdasarkan tanggal</option>
                <option value="Batal"<?= $x['status'] === 'Batal' ? ' selected' : '' ?>>Batal</option>
            </select>
        </div>

        <div>
            <label for="pic">PIC Kegiatan</label>
            <select name="id_pic" id="pic" required>
                <option value="">Pilih PIC</option>
                <?php foreach (anggota_semua() as $a): ?>
                    <option value="<?= $a['id'] ?>"
                        <?= (string) ($e['id_pic'] ?? '') === (string) $a['id'] ? 'selected' : '' ?>>
                        <?= e($a['nama']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="peserta">Jumlah peserta</label>
            <input id="peserta" name="peserta" type="number" min="0" value="<?= e($x['peserta']) ?>">
        </div>

        <div class="full">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5"><?= e($x['deskripsi']) ?></textarea>
        </div>

    </div>

    <div class="act">
        <a class="b" href="<?= e(buat_url('kegiatan')) ?>">Batal</a>
        <button type="submit" class="b p">Simpan</button>
    </div>
</form>

<?php endif; ?>

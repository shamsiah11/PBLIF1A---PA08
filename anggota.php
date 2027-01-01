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
$jabatan = [
    'Ketua',
    'Wakil Ketua',
    'Sekretaris',
    'Bendahara',
    'Anggota'
];

$cari = nilai_get('q');
$filterJabatan = nilai_get('jabatan');
$q = strtolower($cari);

$daftar = [];
foreach (anggota_semua() as $a) {
    if ($filterJabatan !== '' && $a['jabatan'] !== $filterJabatan) {
        continue;
    }
    if ($q !== '' && strpos(strtolower($a['nama'] . $a['nim']), $q) === false) {
        continue;
    }
    $daftar[] = $a;
}

// Form tampil jika sedang edit, atau habis ada kesalahan isi anggota baru
$idEdit = (int) nilai_get('edit');
$bukaForm = ($idEdit > 0 || nilai_get('form') === '1');

$e = [
    'nama' => '',
    'nim' => '',
    'jabatan' => '',
    'no_hp' => '',
];
if ($idEdit > 0) {
    $anggotaEdit = anggota_cari($idEdit);
    if ($anggotaEdit !== null) {
        $e['nama'] = $anggotaEdit['nama'];
        $e['nim'] = $anggotaEdit['nim'];
        $e['jabatan'] = $anggotaEdit['jabatan'];
        $e['no_hp'] = $anggotaEdit['no_hp'];
    } else {
        $idEdit = 0;
        $bukaForm = false;
    }
}

$lama = $_SESSION['lama'] ?? null;
unset($_SESSION['lama']);
if (is_array($lama)) {
    foreach ($e as $kunci => $nilai) {
        if (isset($lama[$kunci]) && !is_array($lama[$kunci])) {
            $e[$kunci] = (string) $lama[$kunci];
        }
    }
}
?>

<div id="listAnggota"<?= $bukaForm ? ' hidden' : '' ?>>
    <div class="row">
        <h2 style="margin:0">Anggota</h2>

        <button type="button" class="b p" data-toggle="formAnggota,listAnggota" data-fokus="an">
            Tambah anggota
        </button>
    </div>

    <form method="get" action="agendom.php" class="filters" style="margin:12px 0">
        <input type="hidden" name="page" value="anggota">

        <input
            id="cariAnggota"
            name="q"
            style="flex:1;min-width:180px"
            aria-label="Cari anggota"
            placeholder="Cari nama / NIM"
            value="<?= e($cari) ?>"
        >

        <select id="filterJabatan" name="jabatan" aria-label="Jabatan" data-auto>
            <?= opsi($jabatan, $filterJabatan, 'Semua jabatan') ?>
        </select>

        <button type="submit" class="b">Cari</button>
    </form>

    <div class="card tw" style="padding:0" id="al">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>No. HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="daftarAnggota">
                <?php foreach ($daftar as $a): ?>
                    <tr>
                        <td><?= e($a['nim']) ?></td>

                        <td><?= e($a['nama']) ?></td>

                        <td><?= e($a['jabatan']) ?></td>

                        <td><?= e(tampil($a['no_hp'])) ?></td>

                        <td>
                            <a class="lk" href="<?= e(buat_url('anggota', ['edit' => $a['id']])) ?>">Edit</a>
                            |
                            <form class="sebaris" method="post" action="aksi.php?do=anggota_hapus"
                                  data-konfirmasi="Hapus anggota “<?= e($a['nama']) ?>”?">
                                <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                <button type="submit" class="lk d">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($daftar) === 0): ?>
                    <tr>
                        <td colspan="5" class="empty">Anggota tidak ditemukan. Ubah pencarian atau tambahkan anggota baru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="formAnggota"<?= $bukaForm ? '' : ' hidden' ?>>
    <h2 id="judulFormAnggota"><?= $idEdit > 0 ? 'Edit anggota' : 'Tambah anggota' ?></h2>

    <form class="card" method="post" action="aksi.php?do=anggota_simpan">
        <input type="hidden" name="id" value="<?= (int) $idEdit ?>">

        <div class="grid">
            <div>
                <label for="an">Nama lengkap</label>
                <input id="an" name="nama" placeholder="Nama lengkap" value="<?= e($e['nama']) ?>">
            </div>

            <div>
                <label for="ani">NIM</label>
                <input id="ani" name="nim" placeholder="Contoh: 33xxxxx01" value="<?= e($e['nim']) ?>">
            </div>

            <div>
                <label for="ajb">Jabatan</label>
                <select id="ajb" name="jabatan">
                    <?= opsi($jabatan, $e['jabatan'], 'Pilih jabatan') ?>
                </select>
            </div>

            <div>
                <label for="ahp">No. HP</label>
                <input id="ahp" name="no_hp" placeholder="Contoh: 08xx" value="<?= e($e['no_hp']) ?>">
            </div>
        </div>

        <div class="act">
            <a class="b" href="<?= e(buat_url('anggota')) ?>">Batal</a>

            <button type="submit" class="b p">Simpan</button>
        </div>
    </form>
</div>

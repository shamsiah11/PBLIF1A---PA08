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
$daftarKategori = kategori_semua();
?>

<div class="row">
    <h2 style="margin:0">Kelola Kategori</h2>

    <button type="button" class="b p" data-toggle="formKategoriBaru" data-fokus="namaKategoriBaru">
        + Tambah Kategori
    </button>
</div>

<!-- Form tambah kategori: dibuka/ditutup oleh JavaScript -->
<form class="card filters" id="formKategoriBaru" method="post" action="aksi.php?do=kategori_tambah"
      style="margin-bottom:14px" hidden>
    <input id="namaKategoriBaru" name="nama" placeholder="Nama kategori baru" aria-label="Nama kategori baru"
           style="flex:1;min-width:180px">
    <button type="submit" class="b p">Simpan</button>
</form>

<div class="card tw" style="padding:0">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody id="daftarKategori">
            <?php foreach ($daftarKategori as $i => $nama): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <span><?= e($nama) ?></span>
                        <!-- Form ubah nama: tampil saat tombol Edit ditekan -->
                        <form class="sebaris" id="edit-kategori-<?= $i ?>" method="post"
                              action="aksi.php?do=kategori_ubah" hidden>
                            <input type="hidden" name="lama" value="<?= e($nama) ?>">
                            <input name="baru" value="<?= e($nama) ?>" aria-label="Nama kategori baru"
                                   style="width:auto">
                            <button type="submit" class="b p">Simpan</button>
                        </form>
                    </td>
                    <td>
                        <button type="button" class="lk" data-toggle="edit-kategori-<?= $i ?>">Edit</button>
                        |
                        <form class="sebaris" method="post" action="aksi.php?do=kategori_hapus"
                              data-konfirmasi="Yakin ingin menghapus kategori &quot;<?= e($nama) ?>&quot;?">
                            <input type="hidden" name="nama" value="<?= e($nama) ?>">
                            <button type="submit" class="lk d">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="act" style="margin-top:12px">
    <a class="b" href="<?= e(buat_url('kegiatan')) ?>">Kembali</a>
</div>

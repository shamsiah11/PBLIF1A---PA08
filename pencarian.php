<?php
require_once __DIR__ . '/config/fungsi.php';

mulai_sesi();

// Pastikan pengguna sudah login
if (!sudah_login()) {
    header('Location: login.php');
    exit;
}

global $conn;

$kataCari = trim(nilai_get('q'));
$admin = adalah_admin();

// Menjalankan pencarian menggunakan prepared statement
function pencarian_jalankan($sql, $kataCari, $jumlahParameter = 1)
{
    global $conn;

    $hasil = [];

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return $hasil;
    }

    $kata = '%' . $kataCari . '%';

    $parameter = array_fill(0, $jumlahParameter, $kata);

    $tipe = str_repeat('s', $jumlahParameter);

    mysqli_stmt_bind_param($stmt, $tipe, ...$parameter);

    mysqli_stmt_execute($stmt);

    $query = mysqli_stmt_get_result($stmt);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $hasil[] = $row;
        }
    }

    mysqli_stmt_close($stmt);

    return $hasil;
}

$hasilKegiatan = [];
$hasilAnggota = [];
$hasilKategori = [];
$hasilPeserta = [];

if ($kataCari !== '') {

    // Pencarian kegiatan untuk semua pengguna
    $sqlKegiatan = "SELECT
                        k.id_kegiatan,
                        k.nama_kegiatan,
                        kat.nama_kategori,
                        k.tanggal,
                        k.lokasi,
                        a.nama AS pic,
                        k.status
                    FROM kegiatan k
                    JOIN kategori kat
                        ON k.id_kategori = kat.id_kategori
                    JOIN anggota a
                        ON k.id_pic = a.id_anggota
                    WHERE
                        k.nama_kegiatan LIKE ?
                        OR kat.nama_kategori LIKE ?
                        OR k.lokasi LIKE ?
                        OR a.nama LIKE ?
                    ORDER BY k.tanggal ASC";

    // Empat kata kunci untuk empat kolom
    $stmt = mysqli_prepare($conn, $sqlKegiatan);

    if ($stmt) {
        $kata = '%' . $kataCari . '%';

        mysqli_stmt_bind_param(
            $stmt,
            'ssss',
            $kata,
            $kata,
            $kata,
            $kata
        );

        mysqli_stmt_execute($stmt);
        $query = mysqli_stmt_get_result($stmt);

        if ($query) {
            while ($row = mysqli_fetch_assoc($query)) {
                $hasilKegiatan[] = $row;
            }
        }

        mysqli_stmt_close($stmt);
    }

    // Pencarian tambahan hanya untuk admin
    if ($admin) {

        // Anggota
        $hasilAnggota = pencarian_jalankan(
            "SELECT id_anggota, nim, nama, jabatan, no_hp
            FROM anggota
            WHERE nim LIKE ?
            OR nama LIKE ?
            OR jabatan LIKE ?",
            $kataCari,
            3
        );

        // Kategori
        $hasilKategori = pencarian_jalankan(
            "SELECT id_kategori, nama_kategori
            FROM kategori
            WHERE nama_kategori LIKE ?",
            $kataCari,
            1
        );

        // Peserta
        $hasilPeserta = pencarian_jalankan(
        "SELECT
            p.id_peserta,
            a.nama AS nama_anggota,
            a.nim,
            k.nama_kegiatan,
            p.kehadiran
        FROM peserta p
        JOIN anggota a
            ON p.id_anggota = a.id_anggota
        JOIN kegiatan k
            ON p.id_kegiatan = k.id_kegiatan
        WHERE a.nama LIKE ?
            OR a.nim LIKE ?
            OR k.nama_kegiatan LIKE ?
            OR p.kehadiran LIKE ?",
            $kataCari,
            4
        );
    }
}
?>

<h2>Hasil Pencarian</h2>

<?php if ($kataCari === ''): ?>

    <div class="card">
        Masukkan kata kunci pada kolom pencarian di bagian atas.
    </div>

<?php else: ?>

    <p>
        Hasil pencarian untuk:
        <strong><?= e($kataCari) ?></strong>
    </p>

    <!-- HASIL KEGIATAN -->
    <section class="card">
        <h3>Kegiatan (<?= count($hasilKegiatan) ?>)</h3>

        <?php if (count($hasilKegiatan) > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Kegiatan</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>PIC</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hasilKegiatan as $k): ?>
                            <tr>
                                <td><?= e($k['nama_kegiatan']) ?></td>
                                <td><?= e($k['nama_kategori']) ?></td>
                                <td><?= e($k['tanggal']) ?></td>
                                <td><?= e($k['lokasi']) ?></td>
                                <td><?= e($k['pic']) ?></td>
                                <td><?= e($k['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>Tidak ada kegiatan yang cocok.</p>
        <?php endif; ?>
    </section>

    <?php if ($admin): ?>

        <!-- HASIL ANGGOTA -->
        <section class="card">
            <h3>Anggota (<?= count($hasilAnggota) ?>)</h3>

            <?php if (count($hasilAnggota) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>No. HP</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hasilAnggota as $a): ?>
                                <tr>
                                    <td><?= e($a['nim']) ?></td>
                                    <td><?= e($a['nama']) ?></td>
                                    <td><?= e($a['jabatan']) ?></td>
                                    <td><?= e($a['no_hp']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>Tidak ada anggota yang cocok.</p>
            <?php endif; ?>
        </section>

        <!-- HASIL KATEGORI -->
        <section class="card">
            <h3>Kategori (<?= count($hasilKategori) ?>)</h3>

            <?php if (count($hasilKategori) > 0): ?>
                <ul>
                    <?php foreach ($hasilKategori as $kat): ?>
                        <li><?= e($kat['nama_kategori']) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Tidak ada kategori yang cocok.</p>
            <?php endif; ?>
        </section>

        <!-- HASIL PESERTA -->
        <section class="card">
            <h3>Peserta (<?= count($hasilPeserta) ?>)</h3>

            <?php if (count($hasilPeserta) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Anggota</th>
                                <th>NIM</th>
                                <th>Kegiatan</th>
                                <th>Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hasilPeserta as $p): ?>
                                <tr>
                                    <td><?= e($p['nama_anggota']) ?></td>
                                    <td><?= e($p['nim']) ?></td>
                                    <td><?= e($p['nama_kegiatan']) ?></td>
                                    <td><?= e($p['kehadiran']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>Tidak ada peserta yang cocok.</p>
            <?php endif; ?>
        </section>

    <?php endif; ?>

<?php endif; ?>

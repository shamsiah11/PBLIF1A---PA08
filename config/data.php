<?php
/*
 * =====================================================================
 *  LAPISAN DATA AGENDOM
 * =====================================================================
 *  Semua data aplikasi dibaca dan ditulis HANYA lewat fungsi di file ini.
 *  Halaman (pages/*.php) dan aksi.php tidak menyentuh data secara langsung.
 *
 *  Sekarang: data disimpan sementara di $_SESSION['db'] (diisi dari
 *  data_awal()) supaya aplikasi bisa jalan tanpa database.
 *
 *  Nanti saat memakai database: cukup ganti ISI fungsi-fungsi di bawah
 *  (nama fungsi, parameter, dan bentuk nilai yang dikembalikan jangan
 *  diubah) dengan query ke MySQL lewat config/koneksi.php.
 *  Lihat CATATAN-DATABASE.md untuk panduan singkatnya.
 * =====================================================================
 */

date_default_timezone_set('Asia/Jakarta');
require_once __DIR__ . '/koneksi.php';
// ---------------------------------------------------------------------
// Daftar tetap
// ---------------------------------------------------------------------
function jabatan_semua()
{
    return ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara', 'Anggota'];
}

function status_semua()
{
    return ['Direncanakan', 'Berlangsung', 'Selesai', 'Batal'];
}

function kehadiran_semua()
{
    return ['Hadir', 'Izin', 'Alpa'];
}

// ---------------------------------------------------------------------
// Data dummy awal (dipakai selama belum ada database)
// ---------------------------------------------------------------------
function akun_semua()
{
    // Tabel database yang cocok: pengguna (username, password, nama, role)
    return [
        ['u' => 'admin', 'p' => 'admin123', 'n' => 'Admin', 'r' => 'admin'],
        ['u' => 'user', 'p' => 'user123', 'n' => 'Mahasiswa', 'r' => 'user'],
    ];
}

function data_awal()
{
    return [
        'kegiatan' => [
            ['id' => 1, 'nama' => 'Rapat Anggota', 'kategori' => 'Rapat', 'tanggal' => '2026-10-12', 'jamMulai' => '09:00', 'jamSelesai' => '11:00', 'lokasi' => 'Auditorium', 'pic' => 'Abas', 'peserta' => 30, 'deskripsi' => 'Evaluasi program kerja semester ini', 'status' => 'Selesai'],
            ['id' => 2, 'nama' => 'Seminar IT', 'kategori' => 'Seminar', 'tanggal' => '2026-10-20', 'jamMulai' => '13:00', 'jamSelesai' => '15:00', 'lokasi' => 'Technopreneur', 'pic' => 'Bibu', 'peserta' => 40, 'deskripsi' => 'Seminar tren teknologi untuk mahasiswa', 'status' => 'Selesai'],
            ['id' => 3, 'nama' => 'Rapat Himpunan', 'kategori' => 'Rapat', 'tanggal' => '2026-10-28', 'jamMulai' => '10:00', 'jamSelesai' => '12:00', 'lokasi' => 'Depan Technopreneur', 'pic' => 'Abas', 'peserta' => 12, 'deskripsi' => 'Rapat himpunan untuk membahas program kerja', 'status' => 'Direncanakan'],
            ['id' => 4, 'nama' => 'Bakti Sosial', 'kategori' => 'Sosial', 'tanggal' => '2026-11-01', 'jamMulai' => '08:00', 'jamSelesai' => '12:00', 'lokasi' => 'Desa', 'pic' => 'Cici', 'peserta' => 20, 'deskripsi' => 'Kegiatan bakti sosial di desa', 'status' => 'Direncanakan'],
            ['id' => 5, 'nama' => 'Pelatihan', 'kategori' => 'Pelatihan', 'tanggal' => '2026-11-02', 'jamMulai' => '09:00', 'jamSelesai' => '12:00', 'lokasi' => 'Auditorium', 'pic' => 'Bibu', 'peserta' => 0, 'deskripsi' => 'Pelatihan keterampilan teknis', 'status' => 'Direncanakan'],
        ],
        'kategori' => ['Rapat', 'Seminar', 'Sosial', 'Pelatihan', 'Lomba'],
        'anggota' => [
            ['id' => 1, 'nama' => 'Abas Pratomo', 'nim' => '33xxxxx01', 'jabatan' => 'Ketua', 'hp' => '08111111111'],
            ['id' => 2, 'nama' => 'Budi Santoso', 'nim' => '33xxxxx02', 'jabatan' => 'Sekretaris', 'hp' => '08222222222'],
            ['id' => 3, 'nama' => 'Cici Lestari', 'nim' => '33xxxxx03', 'jabatan' => 'Anggota', 'hp' => '08333333333'],
            ['id' => 4, 'nama' => 'Dedi Kurnia', 'nim' => '33xxxxx04', 'jabatan' => 'Bendahara', 'hp' => ''],
        ],
        // kehadiran: id kegiatan => [id anggota => status kehadiran]
        'hadir' => [
            2 => [1 => 'Hadir', 2 => 'Izin', 3 => 'Alpa'],
        ],
        'aktivitas' => [],
    ];
}

// ---------------------------------------------------------------------
// Pengguna
// ---------------------------------------------------------------------
function pengguna_cari($username, $password)
{
    global $conn;

    $sql = "SELECT
                u.username,
                u.password,
                u.role,
                COALESCE(a.nama, u.username) AS nama
            FROM `user` u
            LEFT JOIN anggota a ON u.id_user = a.id_user
            WHERE u.username = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $akun = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    if ($akun && $akun['password'] === $password) {
        return [
            'u' => $akun['username'],
            'p' => $akun['password'],
            'n' => $akun['nama'],
            'r' => $akun['role']
        ];
    }

    return null;
}

// ---------------------------------------------------------------------
// Kegiatan
// ---------------------------------------------------------------------
function status_otomatis($kegiatan, $hariIni)
{
    if ($kegiatan['status'] === 'Batal') {
        return 'Batal';
    }
    if ($kegiatan['tanggal'] > $hariIni) {
        return 'Direncanakan';
    }
    if ($kegiatan['tanggal'] === $hariIni) {
        return 'Berlangsung';
    }
    return 'Selesai';
}

function kegiatan_semua()
{
    // Database: SELECT * FROM kegiatan (status dihitung dari tanggal, kecuali 'Batal')
    $hasil = [];
    $hariIni = date('Y-m-d');
    foreach ($_SESSION['db']['kegiatan'] as $k) {
        $k['status'] = status_otomatis($k, $hariIni);
        $hasil[] = $k;
    }
    return $hasil;
}

function kegiatan_cari($id)
{
    // Database: SELECT * FROM kegiatan WHERE id = ?
    foreach (kegiatan_semua() as $k) {
        if ($k['id'] === $id) {
            return $k;
        }
    }
    return null;
}

function kegiatan_simpan($data, $id)
{
    // $id = 0 -> tambah baru; $id > 0 -> ubah. Mengembalikan id, atau 0 jika gagal.
    // Database: INSERT INTO kegiatan ... / UPDATE kegiatan SET ... WHERE id = ?
    if ($id > 0) {
        foreach ($_SESSION['db']['kegiatan'] as $i => $k) {
            if ($k['id'] === $id) {
                $data['id'] = $id;
                $_SESSION['db']['kegiatan'][$i] = $data;
                return $id;
            }
        }
        return 0;
    }

    $maks = 0;
    foreach ($_SESSION['db']['kegiatan'] as $k) {
        if ($k['id'] > $maks) {
            $maks = $k['id'];
        }
    }
    $data['id'] = $maks + 1;
    $_SESSION['db']['kegiatan'][] = $data;
    return $data['id'];
}

function kegiatan_hapus($id)
{
    // Database: DELETE FROM kegiatan WHERE id = ? (kehadirannya ikut terhapus)
    $sisa = [];
    foreach ($_SESSION['db']['kegiatan'] as $k) {
        if ($k['id'] !== $id) {
            $sisa[] = $k;
        }
    }
    $_SESSION['db']['kegiatan'] = $sisa;
    unset($_SESSION['db']['hadir'][$id]);
}

// ---------------------------------------------------------------------
// Kategori
// ---------------------------------------------------------------------
function kategori_semua()
{
    global $conn;

    $hasil = [];

    $sql = "SELECT DISTINCT nama_kategori
            FROM kategori
            ORDER BY nama_kategori ASC";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $hasil[] = $row['nama_kategori'];
        }
    }
    return $hasil;
}

function kategori_cari($nama)
{
   global $conn;

    $sql = "SELECT nama_kategori
            FROM kategori
            WHERE LOWER(nama_kategori) = LOWER(?)
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $nama);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    return $row ? $row['nama_kategori'] : '';
}

function kategori_tambah($nama)
{
    global $conn;

    $sql = "INSERT INTO kategori (nama_kategori)
            VALUES (?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $nama);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
}

function kategori_ubah($lama, $baru)
{
   global $conn;

    $sql = "UPDATE kategori
            SET nama_kategori = ?
            WHERE nama_kategori = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $baru, $lama);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
}

function kategori_dipakai($nama)
{
    global $conn;

    $sql = "SELECT COUNT(*) AS total
            FROM kegiatan k
            JOIN kategori kat
            ON k.id_kategori = kat.id_kategori
            WHERE kat.nama_kategori = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $nama);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    return (int) $row['total'] > 0;
}

function kategori_hapus($nama)
{
     global $conn;

    $sql = "DELETE FROM kategori
            WHERE nama_kategori = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $nama);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
}

// ---------------------------------------------------------------------
// Anggota
// ---------------------------------------------------------------------
function anggota_semua()
{
    // Database: SELECT * FROM anggota
    return $_SESSION['db']['anggota'];
}

function anggota_cari($id)
{
    foreach ($_SESSION['db']['anggota'] as $a) {
        if ($a['id'] === $id) {
            return $a;
        }
    }
    return null;
}

function anggota_nim_dipakai($nim, $kecualiId)
{
    foreach ($_SESSION['db']['anggota'] as $a) {
        if ($a['nim'] === $nim && $a['id'] !== $kecualiId) {
            return true;
        }
    }
    return false;
}

function anggota_simpan($data, $id)
{
    // $id = 0 -> tambah baru; $id > 0 -> ubah.
    // Database: INSERT INTO anggota ... / UPDATE anggota SET ... WHERE id = ?
    if ($id > 0) {
        foreach ($_SESSION['db']['anggota'] as $i => $a) {
            if ($a['id'] === $id) {
                $data['id'] = $id;
                $_SESSION['db']['anggota'][$i] = $data;
                return $id;
            }
        }
        return 0;
    }

    $maks = 0;
    foreach ($_SESSION['db']['anggota'] as $a) {
        if ($a['id'] > $maks) {
            $maks = $a['id'];
        }
    }
    $data['id'] = $maks + 1;
    $_SESSION['db']['anggota'][] = $data;
    return $data['id'];
}

function anggota_hapus($id)
{
    // Database: DELETE FROM anggota WHERE id = ? (kehadirannya ikut terhapus)
    $sisa = [];
    foreach ($_SESSION['db']['anggota'] as $a) {
        if ($a['id'] !== $id) {
            $sisa[] = $a;
        }
    }
    $_SESSION['db']['anggota'] = $sisa;

    foreach ($_SESSION['db']['hadir'] as $kid => $daftar) {
        unset($_SESSION['db']['hadir'][$kid][$id]);
    }
}

// ---------------------------------------------------------------------
// Kehadiran peserta
// ---------------------------------------------------------------------
function hadir_untuk($idKegiatan)
{
    // Mengembalikan [id anggota => status] untuk satu kegiatan.
    // Database: SELECT id_anggota, status FROM peserta WHERE id_kegiatan = ?
    return $_SESSION['db']['hadir'][$idKegiatan] ?? [];
}

function hadir_set($idKegiatan, $idAnggota, $status)
{
    // Database: INSERT ... ON DUPLICATE KEY UPDATE status = ?
    if (!isset($_SESSION['db']['hadir'][$idKegiatan])) {
        $_SESSION['db']['hadir'][$idKegiatan] = [];
    }
    $_SESSION['db']['hadir'][$idKegiatan][$idAnggota] = $status;
}

function hadir_hapus($idKegiatan, $idAnggota)
{
    // Database: DELETE FROM peserta WHERE id_kegiatan = ? AND id_anggota = ?
    unset($_SESSION['db']['hadir'][$idKegiatan][$idAnggota]);
}

function jumlah_peserta($kegiatan)
{
    // Jika sudah ada daftar peserta, pakai jumlahnya; kalau belum, pakai angka isian kegiatan.
    if (isset($_SESSION['db']['hadir'][$kegiatan['id']])) {
        return count($_SESSION['db']['hadir'][$kegiatan['id']]);
    }
    return (int) $kegiatan['peserta'];
}

// ---------------------------------------------------------------------
// Riwayat aktivitas
// ---------------------------------------------------------------------
function aktivitas_catat($aksi, $detail)
{
    // Database: INSERT INTO aktivitas (aksi, detail, pelaku, waktu) VALUES (?, ?, ?, NOW())
    $pelaku = 'Pengguna';
    if (isset($_SESSION['pengguna'])) {
        $pelaku = $_SESSION['pengguna']['n'];
    }
    $baru = [
        'aksi' => $aksi,
        'detail' => $detail,
        'pelaku' => $pelaku,
        'waktu' => date('Y-m-d H:i:s'),
    ];
    array_unshift($_SESSION['db']['aktivitas'], $baru);
    $_SESSION['db']['aktivitas'] = array_slice($_SESSION['db']['aktivitas'], 0, 200);
}

function aktivitas_semua()
{
    // Database: SELECT * FROM aktivitas ORDER BY waktu DESC LIMIT 200
    return $_SESSION['db']['aktivitas'];
}

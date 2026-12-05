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
    // Database: SELECT ... FROM pengguna WHERE username = ? (cek password_verify)
    foreach (akun_semua() as $akun) {
        if ($akun['u'] === $username && $akun['p'] === $password) {
            return $akun;
        }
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
    // Database: SELECT nama FROM kategori (+ kategori yang dipakai kegiatan)
    $hasil = [];
    foreach ($_SESSION['db']['kategori'] as $nama) {
        if (!in_array($nama, $hasil, true)) {
            $hasil[] = $nama;
        }
    }
    foreach ($_SESSION['db']['kegiatan'] as $k) {
        if ($k['kategori'] !== '' && !in_array($k['kategori'], $hasil, true)) {
            $hasil[] = $k['kategori'];
        }
    }
    return $hasil;
}

function kategori_cari($nama)
{
    // Mencari tanpa membedakan huruf besar/kecil. Mengembalikan nama yang tersimpan, atau ''.
    foreach (kategori_semua() as $k) {
        if (strtolower($k) === strtolower($nama)) {
            return $k;
        }
    }
    return '';
}

function kategori_tambah($nama)
{
    // Database: INSERT INTO kategori (nama) VALUES (?)
    $_SESSION['db']['kategori'] = kategori_semua();
    $_SESSION['db']['kategori'][] = $nama;
}

function kategori_ubah($lama, $baru)
{
    // Database: UPDATE kategori SET nama = ? ... ; UPDATE kegiatan SET kategori = ? WHERE kategori = ?
    $daftar = [];
    foreach (kategori_semua() as $k) {
        $daftar[] = ($k === $lama) ? $baru : $k;
    }
    $_SESSION['db']['kategori'] = $daftar;

    foreach ($_SESSION['db']['kegiatan'] as $i => $k) {
        if ($k['kategori'] === $lama) {
            $_SESSION['db']['kegiatan'][$i]['kategori'] = $baru;
        }
    }
}

function kategori_dipakai($nama)
{
    foreach ($_SESSION['db']['kegiatan'] as $k) {
        if ($k['kategori'] === $nama) {
            return true;
        }
    }
    return false;
}

function kategori_hapus($nama)
{
    // Database: DELETE FROM kategori WHERE nama = ?
    $sisa = [];
    foreach ($_SESSION['db']['kategori'] as $k) {
        if ($k !== $nama) {
            $sisa[] = $k;
        }
    }
    $_SESSION['db']['kategori'] = $sisa;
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

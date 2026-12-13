<?php
/*
 * aksi.php: tempat semua aksi yang mengubah data (login, simpan, hapus).
 * Dipanggil dari form (method POST), lalu pengguna dialihkan kembali ke halaman.
 */

require_once __DIR__ . '/config/fungsi.php';
mulai_sesi();

// ---------------------------------------------------------------------
// Login dan logout
// ---------------------------------------------------------------------
function aksi_login()
{
    $u = strtolower(nilai_post('u'));
    $p = (string) ($_POST['p'] ?? '');
    $_SESSION['lama_u'] = $u;

    if ($u === '' || $p === '') {
        $_SESSION['galat_login'] = 'Isi nama pengguna dan kata sandi.';
        alihkan('agendom.php');
    }

    $akun = pengguna_cari($u, $p);
    if ($akun === null) {
        $_SESSION['galat_login'] = 'Nama pengguna atau kata sandi salah.';
        alihkan('agendom.php');
    }

    session_regenerate_id(true);
    unset($_SESSION['lama_u']);
    $_SESSION['pengguna'] = $akun;
    $_SESSION['terakhir'] = time();
    alihkan(buat_url('dashboard'));
}

function aksi_logout()
{
    unset($_SESSION['pengguna']);
    alihkan('agendom.php');
}
function aksi_profil_password()
{
    global $conn;

    $passwordLama = $_POST['password_lama'] ?? '';
    $passwordBaru = $_POST['password_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    $idUser = (int) $_SESSION['pengguna']['id'];

    $data = mysqli_query($conn, "SELECT password FROM user WHERE id_user = $idUser");
    $akun = mysqli_fetch_assoc($data);

    if (!$akun || $passwordLama !== $akun['password']) {
        galat('Kata sandi lama tidak sesuai.');
        alihkan(buat_url('profil'));
    }

    if ($passwordBaru === '' || strlen($passwordBaru) < 6) {
        galat('Kata sandi baru minimal 6 karakter.');
        alihkan(buat_url('profil'));
    }

    if ($passwordBaru !== $konfirmasi) {
        galat('Konfirmasi kata sandi tidak cocok.');
        alihkan(buat_url('profil'));
    }

    $passwordBaru = mysqli_real_escape_string($conn, $passwordBaru);

    mysqli_query($conn, "UPDATE user SET password = '$passwordBaru' WHERE id_user = $idUser");

    $_SESSION['pengguna']['p'] = $passwordBaru;

    aktivitas_catat('Mengubah kata sandi', 'Kata sandi akun diperbarui');

    pesan('Kata sandi berhasil diperbarui.');
    alihkan(buat_url('profil'));
}

// ---------------------------------------------------------------------
// Kegiatan
// ---------------------------------------------------------------------
function aksi_kegiatan_simpan()
{
    $id = (int) nilai_post('id');

    $data = [
        'nama' => nilai_post('nama'),
        'kategori' => nilai_post('kategori'),
        'tanggal' => nilai_post('tanggal'),
        'jamMulai' => nilai_post('jamMulai'),
        'jamSelesai' => nilai_post('jamSelesai'),
        'lokasi' => nilai_post('lokasi'),
        'pic' => nilai_post('pic'),
        'peserta' => max(0, (int) nilai_post('peserta')),
        'deskripsi' => nilai_post('deskripsi'),
        'status' => 'Direncanakan',
    ];
    if (nilai_post('status') === 'Batal') {
        $data['status'] = 'Batal';
    }

    $kembali = buat_url('form');
    if ($id > 0) {
        $kembali = buat_url('form', ['id' => $id]);
    }

    // Isian disimpan sementara supaya form terisi lagi jika ada kesalahan
    $_SESSION['lama'] = $_POST;

    if ($data['nama'] === '' || $data['tanggal'] === '' || $data['lokasi'] === '' || $data['pic'] === '') {
        galat('Nama kegiatan, tanggal, lokasi, dan PIC wajib diisi.');
        alihkan($kembali);
    }

    if ($data['jamMulai'] !== '' && $data['jamSelesai'] !== '' && $data['jamSelesai'] <= $data['jamMulai']) {
        galat('Jam selesai harus lebih besar dari jam mulai.');
        alihkan($kembali);
    }

    if ($id > 0 && kegiatan_cari($id) === null) {
        galat('Kegiatan tidak ditemukan.');
        alihkan(buat_url('kegiatan'));
    }

    if ($data['kategori'] === '__baru') {
        $kategoriBaru = nilai_post('kbaru');
        if ($kategoriBaru === '') {
            galat('Isi nama kategori baru.');
            alihkan($kembali);
        }
        $ada = kategori_cari($kategoriBaru);
        if ($ada !== '') {
            $data['kategori'] = $ada;
        } else {
            $data['kategori'] = $kategoriBaru;
            kategori_tambah($kategoriBaru);
        }
    }

    kegiatan_simpan($data, $id);
    unset($_SESSION['lama']);

    if ($id > 0) {
        aktivitas_catat('Mengubah kegiatan', $data['nama']);
        pesan('Kegiatan diperbarui');
    } else {
        aktivitas_catat('Menambahkan kegiatan', $data['nama']);
        pesan('Kegiatan ditambahkan');
    }
    alihkan(buat_url('kegiatan'));
}

function aksi_kegiatan_hapus()
{
    $id = (int) nilai_post('id');
    $kegiatan = kegiatan_cari($id);

    if ($kegiatan === null) {
        galat('Kegiatan tidak ditemukan.');
        alihkan(buat_url('kegiatan'));
    }

    aktivitas_catat('Menghapus kegiatan', $kegiatan['nama']);
    kegiatan_hapus($id);
    pesan('Kegiatan dihapus');
    alihkan(buat_url('kegiatan'));
}

// ---------------------------------------------------------------------
// Kategori
// ---------------------------------------------------------------------
function aksi_kategori_tambah()
{
    $nama = nilai_post('nama');

    if ($nama === '') {
        galat('Nama kategori tidak boleh kosong.');
    } elseif (kategori_cari($nama) !== '') {
        galat('Kategori sudah tersedia.');
    } else {
        kategori_tambah($nama);
        pesan('Kategori berhasil ditambahkan');
    }
    alihkan(buat_url('kategori'));
}

function aksi_kategori_ubah()
{
    $lama = nilai_post('lama');
    $baru = nilai_post('baru');

    if ($baru === '') {
        galat('Nama kategori tidak boleh kosong.');
    } else {
        $sama = kategori_cari($baru);
        if ($sama !== '' && $sama !== $lama) {
            galat('Nama kategori sudah digunakan.');
        } else {
            kategori_ubah($lama, $baru);
            pesan('Kategori berhasil diperbarui');
        }
    }
    alihkan(buat_url('kategori'));
}

function aksi_kategori_hapus()
{
    $nama = nilai_post('nama');

    if (kategori_dipakai($nama)) {
        galat('Kategori tidak dapat dihapus karena masih digunakan oleh kegiatan.');
    } else {
        kategori_hapus($nama);
        pesan('Kategori berhasil dihapus');
    }
    alihkan(buat_url('kategori'));
}

// ---------------------------------------------------------------------
// Anggota
// ---------------------------------------------------------------------
function aksi_anggota_simpan()
{
    $id = (int) nilai_post('id');

    $data = [
        'nama' => nilai_post('nama'),
        'nim' => nilai_post('nim'),
        'jabatan' => nilai_post('jabatan'),
        'no_hp' => nilai_post('no_hp'),
    ];

    $kembali = buat_url('anggota', ['form' => '1']);
    if ($id > 0) {
        $kembali = buat_url('anggota', ['edit' => $id]);
    }

    $_SESSION['lama'] = $_POST;

    if ($data['nama'] === '' || $data['nim'] === '' || $data['jabatan'] === '') {
        galat('Isi nama, NIM, dan jabatan.');
        alihkan($kembali);
    }

    if (anggota_nim_dipakai($data['nim'], $id)) {
        galat('NIM sudah terdaftar.');
        alihkan($kembali);
    }

    if ($id > 0 && anggota_cari($id) === null) {
        galat('Anggota tidak ditemukan.');
        alihkan(buat_url('anggota'));
    }

    anggota_simpan($data, $id);
    unset($_SESSION['lama']);

    if ($id > 0) {
        aktivitas_catat('Mengubah anggota', $data['nama']);
        pesan('Anggota diperbarui');
    } else {
        aktivitas_catat('Menambahkan anggota', $data['nama']);
        pesan('Anggota ditambahkan');
    }
    alihkan(buat_url('anggota'));
}

function aksi_anggota_hapus()
{
    $id = (int) nilai_post('id');
    $anggota = anggota_cari($id);

    if ($anggota === null) {
        galat('Anggota tidak ditemukan.');
        alihkan(buat_url('anggota'));
    }

    aktivitas_catat('Menghapus anggota', $anggota['nama']);
    anggota_hapus($id);
    pesan('Anggota dihapus');
    alihkan(buat_url('anggota'));
}

// ---------------------------------------------------------------------
// Peserta
// ---------------------------------------------------------------------
function aksi_peserta_tambah()
{
    $idKegiatan = (int) nilai_post('kegiatan');
    $kembali = buat_url('peserta', ['pk' => $idKegiatan]);

    if (kegiatan_cari($idKegiatan) === null) {
        galat('Kegiatan tidak ditemukan.');
        alihkan(buat_url('peserta'));
    }

    $dipilih = $_POST['anggota'] ?? [];
    if (!is_array($dipilih) || count($dipilih) === 0) {
        galat('Pilih minimal satu anggota.');
        alihkan($kembali);
    }

    $sudah = hadir_untuk($idKegiatan);
    $jumlah = 0;
    foreach ($dipilih as $nilai) {
        $idAnggota = (int) $nilai;
        if (anggota_cari($idAnggota) !== null && !isset($sudah[$idAnggota])) {
            hadir_set($idKegiatan, $idAnggota, 'Hadir');
            $jumlah++;
        }
    }

    if ($jumlah > 0) {
        pesan($jumlah . ' peserta ditambahkan');
    }
    alihkan($kembali);
}

function aksi_peserta_simpan()
{
    $idKegiatan = (int) nilai_post('kegiatan');
    $kembali = buat_url('peserta', ['pk' => $idKegiatan]);

    $status = $_POST['status'] ?? [];
    if (is_array($status)) {
        $sudah = hadir_untuk($idKegiatan);
        foreach ($status as $idAnggota => $nilai) {
            if (isset($sudah[(int) $idAnggota]) && in_array($nilai, kehadiran_semua(), true)) {
                hadir_set($idKegiatan, (int) $idAnggota, $nilai);
            }
        }
    }

    pesan('Kehadiran disimpan');
    alihkan($kembali);
}

function aksi_peserta_hapus()
{
    $idKegiatan = (int) nilai_post('kegiatan');
    $idAnggota = (int) nilai_post('hapus');

    hadir_hapus($idKegiatan, $idAnggota);
    pesan('Peserta dihapus');
    alihkan(buat_url('peserta', ['pk' => $idKegiatan]));
}

// ---------------------------------------------------------------------
// Pengarah: memilih fungsi sesuai ?do=...
// ---------------------------------------------------------------------
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    alihkan('agendom.php');
}

$aksi = $_GET['do'] ?? '';

if ($aksi === 'login') {
    aksi_login();
}

if (!sudah_login()) {
    alihkan('agendom.php');
}

if ($aksi === 'logout') {
    aksi_logout();
}

if ($aksi === 'profil_password') {
    aksi_profil_password();
}

// Aksi di bawah ini hanya boleh dilakukan admin
if (!adalah_admin()) {
    galat('Anda tidak memiliki akses untuk aksi ini.');
    alihkan('agendom.php');
}

if ($aksi === 'kegiatan_simpan') {
    aksi_kegiatan_simpan();
} elseif ($aksi === 'kegiatan_hapus') {
    aksi_kegiatan_hapus();
} elseif ($aksi === 'kategori_tambah') {
    aksi_kategori_tambah();
} elseif ($aksi === 'kategori_ubah') {
    aksi_kategori_ubah();
} elseif ($aksi === 'kategori_hapus') {
    aksi_kategori_hapus();
} elseif ($aksi === 'anggota_simpan') {
    aksi_anggota_simpan();
} elseif ($aksi === 'anggota_hapus') {
    aksi_anggota_hapus();
} elseif ($aksi === 'peserta_tambah') {
    aksi_peserta_tambah();
} elseif ($aksi === 'peserta_simpan') {
    aksi_peserta_simpan();
} elseif ($aksi === 'peserta_hapus') {
    aksi_peserta_hapus();
}

alihkan('agendom.php');

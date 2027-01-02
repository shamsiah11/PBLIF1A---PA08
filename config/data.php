<?php
/*
 * LAPISAN DATA AGENDOM
 *
 * Hubungan dengan Modul P9 dan P10:
 * - mysqli_query() dan mysqli_fetch_assoc() dipakai untuk mengambil banyak data.
 * - mysqli_prepare(), mysqli_stmt_bind_param(), dan mysqli_stmt_execute()
 *   dipakai untuk perintah yang membawa input pengguna.
 * - INSERT = tambah data, UPDATE = ubah data, DELETE = hapus data.
 *
 * Bentuknya tetap MySQLi prosedural seperti modul. Prepared statement
 * dipertahankan agar input pengguna tidak langsung digabung ke SQL.
 */

date_default_timezone_set('Asia/Jakarta');
require_once __DIR__ . '/koneksi.php';

// ---------------------------------------------------------------------
// Pengguna
// ---------------------------------------------------------------------
function pengguna_cari($username, $password)
{
    global $conn;

    $sql = "SELECT
                u.id_user,  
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

    if ($akun && password_verify($password, $akun['password'])) {
        return [
            'id' => (int) $akun['id_user'],
            'u' => $akun['username'],
            'p' => $akun['password'],
            'n' => $akun['nama'],
            'r' => $akun['role']
        ];
    }

    return null;
}

// ---------------------------------------------------------------------
// KEGIATAN (P9: tampil/tambah; P10: ubah/hapus)
// ---------------------------------------------------------------------
// Fungsi *_semua() mengambil seluruh data untuk ditampilkan ke tabel.
// Fungsi *_simpan() memakai INSERT ketika $id = 0 dan UPDATE ketika $id > 0.
// Fungsi *_hapus() menjalankan DELETE berdasarkan ID data.
function status_otomatis($kegiatan, $hariIni)
{
    if ($kegiatan['status'] === 'Batal') {
        return 'Batal';
    }

     $sekarang = date('H:i:s');
    $tanggal = $kegiatan['tanggal'];
    $jamMulai = $kegiatan['jamMulai'];
    $jamSelesai = $kegiatan['jamSelesai'];

    if ($tanggal > $hariIni) {
        return 'Direncanakan';
    }
    if ($tanggal < $hariIni) {
        return 'Selesai';
    }
    if ($sekarang < $jamMulai) {
        return 'Direncanakan';
    }
    if ($sekarang <= $jamSelesai) {
        return 'Berlangsung';
    }
    return 'Selesai';
}


function kegiatan_semua()
{
    global $conn;

    $hasil = [];
    $hariIni = date('Y-m-d');

    $sql = "SELECT
                k.id_kegiatan AS id,
                k.id_pic,
                k.nama_kegiatan AS nama,
                kat.nama_kategori AS kategori,
                k.tanggal,
                k.jamMulai,
                k.jamSelesai,
                k.lokasi,
                a.nama AS pic,
                k.jml_peserta AS peserta,
                k.deskripsi,
                k.status
            FROM kegiatan k
            JOIN kategori kat
                ON k.id_kategori = kat.id_kategori
            JOIN anggota a
                ON k.id_pic = a.id_anggota
            ORDER BY k.tanggal ASC";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $row['id'] = (int) $row['id'];
            $row['id_pic'] = (int) $row['id_pic'];
            $row['peserta'] = (int) $row['peserta'];
            $row['status'] = status_otomatis($row, $hariIni);

            $hasil[] = $row;
        }
    }

    return $hasil;
}


function kegiatan_cari($id)
{
    $id = (int) $id;

    foreach (kegiatan_semua() as $k) {
        if ($k['id'] === $id) {
            return $k;
        }
    }
    return null;
}




function kegiatan_bentrok($tanggal, $jamMulai, $jamSelesai, $kecualiId = 0)
{
    global $conn;

    $kecualiId = (int) $kecualiId;
    $sql = "SELECT nama_kegiatan, jamMulai, jamSelesai
            FROM kegiatan
            WHERE tanggal = ?
              AND status <> 'Batal'
              AND id_kegiatan <> ?
              AND ? < jamSelesai
              AND ? > jamMulai
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "siss", $tanggal, $kecualiId, $jamMulai, $jamSelesai);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    return $row ?: null;
}

function kegiatan_simpan($data, $id)
{
    global $conn;

    $id = (int) $id;

    $nama = $data['nama'] ?? '';
    $kategori = $data['kategori'] ?? '';
    $tanggal = $data['tanggal'] ?? '';
    $jamMulai = $data['jamMulai'] ?? '';
    $jamSelesai = $data['jamSelesai'] ?? '';
    $lokasi = $data['lokasi'] ?? '';
    $idPic = (int) ($data['id_pic'] ?? 0);
    $peserta = (int) ($data['peserta'] ?? 0);
    $deskripsi = $data['deskripsi'] ?? '';
    $status = $data['status'] ?? 'Direncanakan';

    // Cari ID kategori berdasarkan nama kategori
    $sqlKategori = "SELECT id_kategori
                    FROM kategori
                    WHERE nama_kategori = ?
                    LIMIT 1";

    $stmtKategori = mysqli_prepare($conn, $sqlKategori);
    mysqli_stmt_bind_param($stmtKategori, "s", $kategori);
    mysqli_stmt_execute($stmtKategori);

    $hasilKategori = mysqli_stmt_get_result($stmtKategori);
    $rowKategori = mysqli_fetch_assoc($hasilKategori);

    mysqli_stmt_close($stmtKategori);

    if (!$rowKategori) {
        return 0;
    }

    $idKategori = (int) $rowKategori['id_kategori'];

    // Cari nama anggota berdasarkan id_pic
    $sqlPic = "SELECT nama
               FROM anggota
               WHERE id_anggota = ?
               LIMIT 1";

    $stmtPic = mysqli_prepare($conn, $sqlPic);
    mysqli_stmt_bind_param($stmtPic, "i", $idPic);
    mysqli_stmt_execute($stmtPic);

    $hasilPic = mysqli_stmt_get_result($stmtPic);
    $rowPic = mysqli_fetch_assoc($hasilPic);

    mysqli_stmt_close($stmtPic);

    if (!$rowPic) {
        return 0;
    }

    $pic = $rowPic['nama'];

    if ($id > 0) {
        $sql = "UPDATE kegiatan SET
                    id_kategori = ?,
                    id_pic = ?,
                    nama_kegiatan = ?,
                    tanggal = ?,
                    jamMulai = ?,
                    jamSelesai = ?,
                    lokasi = ?,
                    pic = ?,
                    jml_peserta = ?,
                    status = ?,
                    deskripsi = ?
                WHERE id_kegiatan = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iissssssissi",
            $idKategori,
            $idPic,
            $nama,
            $tanggal,
            $jamMulai,
            $jamSelesai,
            $lokasi,
            $pic,
            $peserta,
            $status,
            $deskripsi,
            $id
        );

        $berhasil = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $berhasil ? $id : 0;
    }

    $sql = "INSERT INTO kegiatan
                (id_kategori, id_pic, nama_kegiatan, tanggal, jamMulai,
                 jamSelesai, lokasi, pic, jml_peserta, status, deskripsi)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iissssssiss",
        $idKategori,
        $idPic,
        $nama,
        $tanggal,
        $jamMulai,
        $jamSelesai,
        $lokasi,
        $pic,
        $peserta,
        $status,
        $deskripsi
    );

    $berhasil = mysqli_stmt_execute($stmt);
    $idBaru = $berhasil ? mysqli_insert_id($conn) : 0;

    mysqli_stmt_close($stmt);

    return $idBaru;
}

function kegiatan_hapus($id)
{
   global $conn;

    $id = (int) $id;

    $sql = "DELETE FROM kegiatan
            WHERE id_kegiatan = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    $berhasil = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);


    return $berhasil;
}

// ---------------------------------------------------------------------
// KATEGORI (P9 dan P10)
// ---------------------------------------------------------------------
// Pola SQL sama seperti tabel kegiatan: SELECT untuk membaca,
// INSERT untuk menambah, UPDATE untuk mengubah, dan DELETE untuk menghapus.
// Mengambil daftar pilihan status kegiatan.
function status_semua()
{
    return [
        'Direncanakan',
        'Berlangsung',
        'Selesai',
        'Batal'
    ];
}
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
// ANGGOTA (P9 dan P10)
// ---------------------------------------------------------------------
// Data anggota diambil dari tabel anggota dan ditampilkan oleh anggota.php.
// Penyimpanan menggunakan INSERT/UPDATE, sedangkan penghapusan menggunakan DELETE.
function anggota_semua()
{
   global $conn;

    $hasil = [];

    $sql = "SELECT
                id_anggota AS id,
                nim,
                nama,
                jabatan,
                no_hp
            FROM anggota
            ORDER BY nama ASC";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $row['id'] = (int) $row['id'];
            $hasil[] = $row;
        }
    }

    return $hasil;
}

// Mengambil daftar jabatan yang tersedia untuk filter dan form anggota.
function jabatan_semua()
{
    global $conn;

    $hasil = [];

    $sql = "SELECT DISTINCT jabatan
            FROM anggota
            WHERE jabatan IS NOT NULL
              AND jabatan <> ''
            ORDER BY jabatan ASC";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $hasil[] = $row['jabatan'];
        }
    }

    return $hasil;
}

function anggota_cari($id)
{
    $id = (int) $id;

    foreach (anggota_semua() as $a) {
        if ($a['id'] === $id) {
            return $a;
        }
    }
    return null;
}

function anggota_nim_dipakai($nim, $kecualiId)
{
    global $conn;

    $kecualiId = (int) $kecualiId;

    $sql = "SELECT COUNT(*) AS total
            FROM anggota
            WHERE nim = ?
            AND id_anggota != ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "si", $nim, $kecualiId);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    return (int) $row['total'] > 0;
}

function anggota_simpan($data, $id)
{
    global $conn;

    $id = (int) $id;

    $nama = $data['nama'] ?? '';
    $nim = $data['nim'] ?? '';
    $jabatan = $data['jabatan'] ?? '';
    $noHp = $data['no_hp'] ?? '';
    if ($id > 0) {
        $sql = "UPDATE anggota
                SET nim = ?,
                    nama = ?,
                    jabatan = ?,
                    no_hp = ?
                WHERE id_anggota = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $nim,
            $nama,
            $jabatan,
            $noHp,
            $id
        );

        $berhasil = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $berhasil ? $id : 0;
    }

    $sql = "INSERT INTO anggota
                (nim, nama, jabatan, no_hp)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $nim,
        $nama,
        $jabatan,
        $noHp
    );

    $berhasil = mysqli_stmt_execute($stmt);
    $idBaru = $berhasil ? mysqli_insert_id($conn) : 0;

    mysqli_stmt_close($stmt);

    return $idBaru;
}

// Mengecek apakah anggota masih digunakan sebagai PIC kegiatan.
function anggota_dipakai_sebagai_pic($id)
{
    global $conn;

    $sql = "SELECT COUNT(*) AS jumlah
            FROM kegiatan
            WHERE id_pic = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    return $data['jumlah'] > 0;
}

function anggota_hapus($id)
{
    global $conn;

    $id = (int) $id;

    $sql = "DELETE FROM anggota
            WHERE id_anggota = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    $berhasil = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $berhasil;
}

// ---------------------------------------------------------------------
// PESERTA DAN KEHADIRAN (P9 dan P10)
// ---------------------------------------------------------------------
// SELECT memeriksa peserta yang sudah terdaftar. Jika sudah ada, UPDATE
// mengubah kehadiran; jika belum ada, INSERT menambahkan peserta baru.
function hadir_untuk($idKegiatan)
{
     global $conn;

    $hasil = [];
    $idKegiatan = (int) $idKegiatan;

    $sql = "SELECT id_anggota, kehadiran
            FROM peserta
            WHERE id_kegiatan = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $idKegiatan);
    mysqli_stmt_execute($stmt);

    $query = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($query)) {
        $hasil[(int) $row['id_anggota']] = $row['kehadiran'];
    }

    mysqli_stmt_close($stmt);

    return $hasil;
}

function kehadiran_semua()
{
    return [
        'Hadir',
        'Izin',
        'Alpa'
    ];
}

function hadir_set($idKegiatan, $idAnggota, $status)
{
     global $conn;

    $idKegiatan = (int) $idKegiatan;
    $idAnggota = (int) $idAnggota;

    // Periksa apakah data peserta sudah ada
    $sql = "SELECT id_peserta
            FROM peserta
            WHERE id_kegiatan = ?
            AND id_anggota = ?
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $idKegiatan, $idAnggota);
    mysqli_stmt_execute($stmt);

    $query = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($query);

    mysqli_stmt_close($stmt);

    if ($row) {
        // Jika sudah ada, perbarui kehadiran
        $sql = "UPDATE peserta
                SET kehadiran = ?
                WHERE id_kegiatan = ?
                AND id_anggota = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "sii",
            $status,
            $idKegiatan,
            $idAnggota
        );
    } else {
        // Jika belum ada, tambahkan peserta
        $sql = "INSERT INTO peserta
                    (id_kegiatan, id_anggota, kehadiran)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "iis",
            $idKegiatan,
            $idAnggota,
            $status
        );
    }

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function hadir_hapus($idKegiatan, $idAnggota)
{global $conn;

    $idKegiatan = (int) $idKegiatan;
    $idAnggota = (int) $idAnggota;

    $sql = "DELETE FROM peserta
            WHERE id_kegiatan = ?
            AND id_anggota = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $idKegiatan, $idAnggota);

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function jumlah_peserta($kegiatan)
{
   global $conn;

    $idKegiatan = (int) $kegiatan['id'];

    $sql = "SELECT COUNT(*) AS total
            FROM peserta
            WHERE id_kegiatan = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $idKegiatan);
    mysqli_stmt_execute($stmt);

    $query = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($query);

    mysqli_stmt_close($stmt);

    $total = (int) $row['total'];

    if ($total > 0) {
        return $total;
    }

    return (int) $kegiatan['peserta'];
}

// ---------------------------------------------------------------------
// RIWAYAT AKTIVITAS (P9: INSERT dan SELECT)
// ---------------------------------------------------------------------
// Setiap aksi admin dicatat dengan INSERT, lalu ditampilkan dengan SELECT.
function aktivitas_catat($aksi, $detail)
{
   global $conn;

    // Ambil ID pengguna yang sedang login
    $idUser = $_SESSION['pengguna']['id'] ?? null;

    // Simpan riwayat aktivitas ke database
    if ($idUser === null) {
        return;
    }

    $idUser = (int) $idUser;

    $sql = "INSERT INTO riwayat
                (id_user, aktivitas, detail, waktu)
            VALUES (?, ?, ?, NOW())";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iss",
        $idUser,
        $aksi,
        $detail
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function aktivitas_semua()
{
    global $conn;

    $hasil = [];

    $sql = "SELECT
                r.aktivitas AS aksi,
                r.detail,
                u.username AS pelaku,
                r.waktu
            FROM riwayat r
            LEFT JOIN user u
                ON r.id_user = u.id_user
            ORDER BY r.waktu DESC
            LIMIT 200";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $hasil[] = $row;
        }
    }

    return $hasil;
}

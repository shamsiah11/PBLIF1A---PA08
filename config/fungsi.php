<?php
/*
 * Fungsi bantu Agendom: sesi login, pesan, pembuat URL, dan penampil HTML.
 * Tidak ada data di sini; data ada di config/data.php.
 */

require_once __DIR__ . '/data.php';

// Mengamankan teks sebelum dicetak ke HTML
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// 2026-11-01 -> 01/11/2026
function tgl($tanggal)
{
    $p = explode('-', $tanggal);
    if (count($p) !== 3) {
        return $tanggal;
    }
    return $p[2] . '/' . $p[1] . '/' . $p[0];
}

// Jika kosong tampilkan "-"
function tampil($nilai)
{
    if ($nilai === '' || $nilai === null) {
        return '-';
    }
    return $nilai;
}

// 2026-11-01 14:30:00 -> 01/11/2026 14.30
function waktu_tampil($waktu)
{
    $bagian = explode(' ', $waktu);
    if (count($bagian) !== 2) {
        return $waktu;
    }
    return tgl($bagian[0]) . ' ' . str_replace(':', '.', substr($bagian[1], 0, 5));
}

// ---------------------------------------------------------------------
// SESSION (P11) DAN OTORISASI (P12)
// ---------------------------------------------------------------------
// session_start() membuat/melanjutkan sesi login.
// Data pengguna disimpan pada $_SESSION['pengguna'].
// Peran admin diperiksa melalui adalah_admin() sebelum membuka fitur admin.

function mulai_sesi()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Keluar otomatis jika tidak ada aktivitas selama 30 menit
    if (isset($_SESSION['pengguna'])) {
        $sekarang = time();

        if (!isset($_SESSION['terakhir'])) {
            $_SESSION['terakhir'] = $sekarang;
        }

        if (($sekarang - $_SESSION['terakhir']) >= 1800) {
            unset($_SESSION['pengguna']);
            unset($_SESSION['terakhir']);

            $_SESSION['galat_login'] = 'Sesi telah berakhir. Silakan masuk kembali.';
        } else {
            $_SESSION['terakhir'] = $sekarang;
        }
    }
}

function sudah_login()
{
    return isset($_SESSION['pengguna']);
}

function adalah_admin()
{
    return isset($_SESSION['pengguna']) && $_SESSION['pengguna']['r'] === 'admin';
}

// ---------------------------------------------------------------------
// Pesan singkat (toast) dan pesan galat, tampil sekali lalu hilang
// ---------------------------------------------------------------------
function pesan($teks)
{
    $_SESSION['pesan'] = $teks;
}

function ambil_pesan()
{
    $teks = $_SESSION['pesan'] ?? '';
    unset($_SESSION['pesan']);
    return $teks;
}

function galat($teks)
{
    $_SESSION['galat'] = $teks;
}

function ambil_galat()
{
    $teks = $_SESSION['galat'] ?? '';
    unset($_SESSION['galat']);
    return $teks;
}

// ---------------------------------------------------------------------
// URL dan pengalihan
// ---------------------------------------------------------------------
function alihkan($url)
{
    header('Location: ' . $url);
    exit;
}

// buat_url('kegiatan', ['status' => 'Selesai']) -> agendom.php?page=kegiatan&status=Selesai
function buat_url($halaman, $param = [])
{
    $url = 'agendom.php?page=' . urlencode($halaman);
    foreach ($param as $kunci => $nilai) {
        if ($nilai !== '' && $nilai !== null) {
            $url .= '&' . urlencode($kunci) . '=' . urlencode((string) $nilai);
        }
    }
    return $url;
}

function nilai_get($kunci)
{
    return trim((string) ($_GET[$kunci] ?? ''));
}

function nilai_post($kunci)
{
    $nilai = $_POST[$kunci] ?? '';
    if (is_array($nilai)) {
        return '';
    }
    return trim((string) $nilai);
}

// Membuat <option> dari sebuah daftar
function opsi($daftar, $terpilih, $kosong = '')
{
    $html = '';
    if ($kosong !== '') {
        $html .= '<option value="">' . e($kosong) . '</option>';
    }
    foreach ($daftar as $o) {
        $pilih = ($o === $terpilih) ? ' selected' : '';
        $html .= '<option value="' . e($o) . '"' . $pilih . '>' . e($o) . '</option>';
    }
    return $html;
}

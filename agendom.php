<?php
require_once __DIR__ . '/config/fungsi.php';
mulai_sesi();

if (!sudah_login()) {
    header('Location: login.php');
    exit;
}

$login = sudah_login();

// Menu sesuai peran: admin melihat semua, user hanya Dashboard dan Kegiatan
$menu = [
    'dashboard' => 'Dashboard',
    'kegiatan' => 'Kegiatan',
    'anggota' => 'Anggota',
    'peserta' => 'Peserta',
    'laporan' => 'Laporan',
];
$halamanUser = ['dashboard', 'kegiatan', 'profil', 'pencarian'];

// Halaman yang boleh dibuka (form dan kategori adalah bagian dari menu Kegiatan)
$halamanSah = ['dashboard', 'kegiatan', 'form', 'kategori', 'anggota', 'peserta', 'laporan', 'profil', 'pencarian'];

$halaman = nilai_get('page');
if ($halaman === '' || !in_array($halaman, $halamanSah, true)) {
    $halaman = 'dashboard';
}
if (!adalah_admin() && !in_array($halaman, $halamanUser, true)) {
    $halaman = 'dashboard';
}

// Nama file halaman (halaman 'form' memakai form_kegiatan.php)
$berkas = $halaman;
if ($halaman === 'form') {
    $berkas = 'form_kegiatan';
}

// Menu yang menyala
$menuAktif = $halaman;
if ($halaman === 'form' || $halaman === 'kategori') {
    $menuAktif = 'kegiatan';
}

// Pesan sekali tampil
$pesan = ambil_pesan();
$galat = ambil_galat();
$error = $_SESSION['galat_login'] ?? '';
unset($_SESSION['galat_login']);
$lamaU = $_SESSION['lama_u'] ?? '';
unset($_SESSION['lama_u']);

$kataCari = nilai_get('q');
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Agendom</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700&display=swap">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <button type="button" class="burger" aria-label="Buka menu" aria-expanded="false" data-menu>
        <!-- Ikon 3 garis -->
        <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true">
            <path d="M2 5h16M2 10h16M2 15h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/>
        </svg>
    </button>
    <div class="logo"><img src="Agendom (1).png" alt="logo"></div>
    <h1>Agendom</h1>

    <form method="get" action="agendom.php" class="sebaris">
    <input type="hidden" name="page" value="pencarian">

    <input
        id="q"
        name="q"
        type="search"
        placeholder="Cari kegiatan, anggota, kategori..."
        aria-label="Pencarian global"
        value="<?= e($halaman === 'pencarian' ? nilai_get('q') : '') ?>"
    >
    </form>

    <div id="usr">
    <a href="<?= e(buat_url('profil')) ?>" id="uname">
        <svg width="20" height="20" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21a8 8 0 0 1 16 0"/>
        </svg>
        <?= e($_SESSION['pengguna']['n']) ?>
    </a>

    <form method="post" action="aksi.php?do=logout">
        <button type="submit" class="btn-logout" title="Logout" aria-label="Logout">
            <svg width="20" height="20" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 17l5-5-5-5"/>
                <path d="M15 12H3"/>
                <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
            </svg>
        </button>
    </form>
    </div>
</header>

<div class="layout">
    <!-- Menu sidebar -->
    <nav id="nav">
        <?php foreach ($menu as $kunci => $nama): ?>
            <?php if (adalah_admin() || in_array($kunci, $halamanUser, true)): ?>
                <a href="<?= e(buat_url($kunci)) ?>" class="<?= $menuAktif === $kunci ? 'on' : '' ?>"><?= e($nama) ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>

    <main id="main">
        <?php if ($galat !== ''): ?>
            <div class="card galat" role="alert"><?= e($galat) ?></div>
        <?php endif; ?>

        <?php include __DIR__ . '/' . $berkas . '.php'; ?>
    </main>
</div>


<div id="toast" role="status" class="<?= $pesan !== '' ? 's' : '' ?>"><?= e($pesan) ?></div>

<?php if ($login && $halaman === 'laporan'): ?>
<!-- Library export (dipakai hanya di halaman Laporan) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.4/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<?php endif; ?>
<script src="js/interaksi.js"></script>
</body>
</html>

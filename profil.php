<?php
require_once __DIR__ . '/config/fungsi.php';

mulai_sesi();

if (!sudah_login()) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['pengguna']['r'];

$halamanAktif = $_GET['page'] ?? basename($_SERVER['PHP_SELF'], '.php');

if (!adalah_admin() && !in_array($halamanAktif, ['dashboard', 'kegiatan', 'profil', 'pencarian'], true)) {
    header("Location: agendom.php?page=dashboard");
    exit;
}
?>

<h2>Edit Profil</h2>

<div class="card profil-card">
    <div class="profil-info">
        <small>Username</small>
        <strong><?= e($_SESSION['pengguna']['u']) ?></strong>
    </div>

    <h3>Ganti Kata Sandi</h3>

    <form method="post" action="aksi.php?do=profil_password"
      class="profil-form">

    <div class="form-group">
        <label>Kata sandi lama</label>
        <input type="password" name="password_lama" required>
    </div>

    <div class="form-group">
        <label>Kata sandi baru</label>
        <input type="password" name="password_baru"
               minlength="6" required>
    </div>

    <div class="form-group">
        <label>Konfirmasi kata sandi baru</label>
        <input type="password" name="konfirmasi_password"
               minlength="6" required>
    </div>

    <div style="margin-top: 15px;">
    <button type="submit" class="b p">
        Simpan Perubahan
    </button>
    </div>

    </form>
</div>
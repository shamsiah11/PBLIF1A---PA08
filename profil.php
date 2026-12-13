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
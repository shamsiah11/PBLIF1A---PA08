<?php
// REGISTRASI (P11/P12): password disimpan dalam bentuk hash, bukan teks asli.
require_once __DIR__ . '/config/fungsi.php';
mulai_sesi();

if (sudah_login()) {
    header('Location: agendom.php?page=dashboard');
    exit;
}

$error = '';
$username = '';
$nim = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $nim = trim((string) ($_POST['nim'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $konfirmasi = (string) ($_POST['konfirmasi'] ?? '');

    if ($username === '' || $nim === '' || $password === '') {
        $error = 'Semua data wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sesuai.';
    } else {
        global $conn;

        $cekUsername = mysqli_prepare($conn, 'SELECT id_user FROM user WHERE username = ? LIMIT 1');
        mysqli_stmt_bind_param($cekUsername, 's', $username);
        mysqli_stmt_execute($cekUsername);
        $hasilUsername = mysqli_stmt_get_result($cekUsername);
        $usernameAda = mysqli_num_rows($hasilUsername) > 0;
        mysqli_stmt_close($cekUsername);

        if ($usernameAda) {
            $error = 'Username sudah digunakan.';
        } else {
            $cekAnggota = mysqli_prepare($conn, 'SELECT id_anggota, id_user FROM anggota WHERE nim = ? LIMIT 1');
            mysqli_stmt_bind_param($cekAnggota, 's', $nim);
            mysqli_stmt_execute($cekAnggota);
            $hasilAnggota = mysqli_stmt_get_result($cekAnggota);
            $anggota = mysqli_fetch_assoc($hasilAnggota);
            mysqli_stmt_close($cekAnggota);

            if (!$anggota) {
                $error = 'NIM tidak ditemukan pada data anggota. Hubungi admin untuk menambahkan data anggota terlebih dahulu.';
            } elseif ($anggota['id_user'] !== null) {
                $error = 'Data anggota dengan NIM tersebut sudah memiliki akun.';
            } else {
                mysqli_begin_transaction($conn);
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $role = 'anggota';

                $tambah = mysqli_prepare($conn, 'INSERT INTO user (username, password, role) VALUES (?, ?, ?)');
                mysqli_stmt_bind_param($tambah, 'sss', $username, $hash, $role);
                $berhasilTambah = mysqli_stmt_execute($tambah);
                $idUserBaru = $berhasilTambah ? mysqli_insert_id($conn) : 0;
                mysqli_stmt_close($tambah);

                $berhasilHubung = false;
                if ($berhasilTambah) {
                    $hubung = mysqli_prepare($conn, 'UPDATE anggota SET id_user = ? WHERE id_anggota = ? AND id_user IS NULL');
                    $idAnggota = (int) $anggota['id_anggota'];
                    mysqli_stmt_bind_param($hubung, 'ii', $idUserBaru, $idAnggota);
                    $berhasilHubung = mysqli_stmt_execute($hubung) && mysqli_stmt_affected_rows($hubung) === 1;
                    mysqli_stmt_close($hubung);
                }

                if ($berhasilTambah && $berhasilHubung) {
                    mysqli_commit($conn);
                    header('Location: login.php?registered=1');
                    exit;
                }

                mysqli_rollback($conn);
                $error = 'Registrasi gagal. Silakan periksa kembali data atau coba lagi.';
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
        }
        .register-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 15px;
        }
        .btn-primary {
            background-color: #2563eb;
            border: none;
        }
    </style>
</head>
<body>
    <div class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="card register-card shadow p-4">
            <h3 class="text-center mb-2">Registrasi Akun</h3>
            <p class="text-center text-muted mb-4">
                Silakan buat akun terlebih dahulu
            </p>
            <?php if ($error !== '') : ?>
                <div class="alert alert-danger">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="<?= e($username) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM sesuai data anggota" value="<?= e($nim) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="konfirmasi" class="form-control" placeholder="Masukkan ulang password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    Daftar
                </button>
            </form>
            <p class="text-center mt-4 mb-0">
                Sudah punya akun?
                <a href="login.php" class="text-decoration-none">Login</a>
            </p>
        </div>
    </div>
</body>
</html>
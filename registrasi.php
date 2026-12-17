<?php
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $connfirmasi = $_POST['konfirmasi'];
    $role = $_POST['role'];

    // Memastikan role yang dipilih valid
    $daftar_role = ['anggota'];

    if (!in_array($role, $daftar_role)) {
        $error = "Role yang dipilih tidak valid.";
    } elseif ($password !== $connfirmasi) {
        $error = "Konfirmasi password tidak sesuai.";
    } else {
        $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan.";
        } else {
            // Hash password sebelum disimpan
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $query = mysqli_query($conn, "INSERT INTO user (username, password, role)
                VALUES ('$username', '$hashed_password', '$role')");

            if ($query) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $error = "Registrasi gagal: " . mysqli_error($conn);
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
            <?php if (isset($error)) : ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="konfirmasi" class="form-control" placeholder="Masukkan ulang password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Daftar Sebagai</label>
                    <select name="role" class="form-select" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="anggota">Anggota</option>
                    </select>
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
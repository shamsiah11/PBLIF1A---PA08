<?php
/*
 * Tampilan form masuk. Dipanggil dari agendom.php saat pengguna belum login.
 * Variabel $error dan $lamaU disiapkan oleh agendom.php.
 * Pengecekan nama pengguna dan kata sandi dilakukan di aksi.php (sisi PHP).
 */
session_start();
include_once 'config/koneksi.php';
require_once __DIR__ . '/config/fungsi.php';

$error = '';
$lamaU = $_POST['u'] ?? '';

if (sudah_login()) {
    header("Location: agendom.php?page=dashboard");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['u'] ?? '';
    $password = $_POST['p'] ?? '';

    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);

    $data = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $row = mysqli_fetch_array($data);

    if (mysqli_num_rows($data) > 0) {
        $_SESSION['pengguna'] = [
            'id' =>(int) $row['id_user'],
            'u' => $row['username'],
            'p' => $row['password'],
            'n' => $row['username'],
            'r' => $row['role']
        ];
        $_SESSION['terakhir'] = time();
        
        header("Location: agendom.php?page=dashboard");
        exit();
    } else {
        $error = "Nama pengguna atau kata sandi salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Masuk - Agendom</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="out">
<section id="login" aria-label="Masuk">
    <link rel="stylesheet" href="css/style.css">
    <div class="card">
        <div class="logo">
            <img src="Agendom (1).png" alt="logo">
        </div>

        <h2>Masuk</h2>
        <div class="mu">Agendom</div>

        <form id="lf" method="post" action="login.php">
            <div class="f">
                <label for="lu">Nama pengguna</label>
                <input id="lu" name="u" autocomplete="username" autofocus value="<?= e($lamaU) ?>">
            </div>

            <div class="f">
                <label for="lp">Kata sandi</label>
                <div class="pw">
                    <input id="lp" name="p" type="password" autocomplete="current-password">
                    <button type="button" id="tp" aria-label="Tampilkan kata sandi">
                        Tampilkan
                    </button>
                </div>
            </div>

            <div id="lerr" role="alert"><?= e($error) ?></div>

            <button class="b p" type="submit" style="width:100%;margin-top:6px">
                Masuk
            </button>
        </form>
        <p class="text-center mt-3">
             Belum memiliki akun? <a href="registrasi.php">Daftar akun</a>
        </p>
    </div>
</section>
<script src="js/interaksi.js"></script>
</body>
</html>
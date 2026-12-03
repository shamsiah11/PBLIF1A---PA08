<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
<body>
<?php
// Data dummy akun
$users = [
    [
        "u" => "admin",
        "p" => "admin123",
        "n" => "Admin",
        "r" => "admin"
    ],
    [
        "u" => "user",
        "p" => "user123",
        "n" => "Mahasiswa",
        "r" => "user"
    ]
];
?>

<script>
    // Mengirim data dummy PHP ke JavaScript
    window.AGENDOM_USERS = <?= json_encode($users) ?>;
</script>

<section id="login" aria-label="Masuk">
    <div class="card">
        <div class="logo">
            <img src="Agendom (1).png" alt="logo">
        </div>

        <h2>Masuk</h2>
        <div class="mu">Agendom</div>

        <form id="lf" novalidate>
            <div class="f">
                <label for="lu">Nama pengguna</label>
                <input id="lu" autocomplete="username" autofocus>
            </div>

            <div class="f">
                <label for="lp">Kata sandi</label>
                <div class="pw">
                    <input id="lp" type="password"
                           autocomplete="current-password">
                    <button type="button" id="tp"
                            aria-label="Tampilkan kata sandi">
                        Tampilkan
                    </button>
                </div>
            </div>

            <label class="chk">
                <input id="lr" type="checkbox">
                Ingat saya di perangkat ini
            </label>

            <div id="lerr" role="alert"></div>

            <button class="b p" type="submit"
                    style="width:100%;margin-top:6px">
                Masuk
            </button>
        </form>

        <div class="hint">
            Akun contoh: <b>admin</b> / <b>user</b>
        </div>
    </div>
</section>
<script src="js/login.js"></script>
</body>
</html>
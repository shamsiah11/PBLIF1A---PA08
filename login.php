<?php
/*
 * Tampilan form masuk. Dipanggil dari agendom.php saat pengguna belum login.
 * Variabel $galatLogin dan $lamaU disiapkan oleh agendom.php.
 * Pengecekan nama pengguna dan kata sandi dilakukan di aksi.php (sisi PHP).
 */
?>
<section id="login" aria-label="Masuk">
    <div class="card">
        <div class="logo">
            <img src="Agendom (1).png" alt="logo">
        </div>

        <h2>Masuk</h2>
        <div class="mu">Agendom</div>

        <form id="lf" method="post" action="aksi.php?do=login">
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

            <div id="lerr" role="alert"><?= e($galatLogin) ?></div>

            <button class="b p" type="submit" style="width:100%;margin-top:6px">
                Masuk
            </button>
        </form>

        <div class="hint">
            Akun contoh: <b>admin</b> / <b>user</b>
        </div>
    </div>
</section>

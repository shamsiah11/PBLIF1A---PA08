
<?php
$daftarKegiatan = [
    ["id" => 1, "nama" => "Rapat Anggota", "tanggal" => "2026-10-12"],
    ["id" => 2, "nama" => "Seminar IT", "tanggal" => "2026-10-20"],
    ["id" => 3, "nama" => "Rapat Himpunan", "tanggal" => "2026-10-28"],
    ["id" => 4, "nama" => "Bakti Sosial", "tanggal" => "2026-11-01"],
    ["id" => 5, "nama" => "Pelatihan", "tanggal" => "2026-11-02"]
];
?>

<div class="row">
    <h2 style="margin:0">Peserta</h2>
</div>

<div class="row">
    <div style="min-width:240px;flex:1;max-width:440px">
        <label for="pk">Kegiatan</label>
        <select id="pk">
            <?php foreach ($daftarKegiatan as $k): ?>
                <option value="<?= $k['id'] ?>">
                    <?= htmlspecialchars($k['nama']) ?>
                    - <?= date('d/m/Y', strtotime($k['tanggal'])) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button class="b p" id="btnTambahPeserta"
        onclick="pAdd=!pAdd;peserta()">
        Tambah peserta
    </button>
</div>

<div id="formPeserta" hidden>
    <div class="card" style="margin-bottom:14px;border-style:dashed">
        <h3>Pilih anggota</h3>

        <div id="daftarAnggotaPeserta"></div>

        <div class="act">
            <button class="b" onclick="pAdd=false;peserta()">Batal</button>
            <button class="b p" onclick="pTambah()">Tambahkan</button>
        </div>
    </div>
</div>

<div class="stats" id="statPeserta">
    <div class="card stat">
        <span>Hadir</span>
        <b id="jumlahHadir">0</b>
    </div>

    <div class="card stat">
        <span>Izin</span>
        <b id="jumlahIzin">0</b>
    </div>

    <div class="card stat">
        <span>Alpa</span>
        <b id="jumlahAlpa">0</b>
    </div>
</div>

<div class="card tw" style="padding:0" id="tabelPeserta">
    <div class="empty">Memuat peserta...</div>
</div>

<div class="row" style="margin-top:14px">
    <span class="mu">
        Anggota yang sudah terdaftar tidak muncul lagi di daftar tambah.
    </span>

    <button class="b p" onclick="saveH();toast('Kehadiran disimpan')">
        Simpan kehadiran
    </button>
</div>

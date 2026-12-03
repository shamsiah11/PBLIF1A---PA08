<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
<body>

<div class="row">
    <h2 style="margin:0">Peserta</h2>
</div>

<div class="row">
    <div style="min-width:240px;flex:1;max-width:440px">
        <label for="pk">Kegiatan</label>
        <select id="pk"></select>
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
 <script src="js/peserta.js"></script>
</body>
</html>
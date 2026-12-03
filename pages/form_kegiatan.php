<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<h2 id="judulFormKegiatan">Tambah kegiatan</h2>

<div class="card">
    <div class="grid" id="f">

        <div>
            <label for="nama">Nama kegiatan</label>
            <input id="nama">
        </div>

        <div>
            <label for="kategori">Kategori</label>
            <select id="kategori"></select>
            <input id="kbaru" hidden placeholder="Nama kategori baru" style="margin-top:8px">
        </div>

        <div>
            <label for="tanggal">Tanggal</label>
            <input id="tanggal" type="date">
        </div>

        <div>
            <label for="jamMulai">Jam Mulai</label>
            <input id="jamMulai" type="time">
        </div>

        <div>
            <label for="jamSelesai">Jam Selesai</label>
            <input id="jamSelesai" type="time">
        </div>

        <div>
            <label for="lokasi">Lokasi</label>
            <input id="lokasi">
        </div>

        <div>
            <label for="status">Status</label>
            <select id="status">
                <option value="auto">Otomatis berdasarkan tanggal</option>
                <option value="Batal">Batal</option>
            </select>
        </div>

        <div>
            <label for="pic">PIC</label>
            <input id="pic">
        </div>

        <div>
            <label for="peserta">Jumlah peserta</label>
            <input id="peserta" type="number" min="0" value="0">
        </div>

        <div class="full">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" rows="5"></textarea>
        </div>

    </div>

    <div id="err" class="mu" style="color:var(--er);margin-top:10px"></div>

    <div class="act">
        <button class="b" onclick="go('kegiatan')">Batal</button>
        <button class="b p" onclick="simpan()">Simpan</button>
    </div>
</div>
<script src="js/form_kegiatan.js"></script>
</body>
</html>
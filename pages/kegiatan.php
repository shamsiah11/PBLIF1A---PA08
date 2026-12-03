<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="row">
    <h2 style="margin:0">Data Kegiatan</h2>

    <div class="act admin-only">
        <button class="b" onclick="kelolaKategori()">
            Kelola Kategori
        </button>

        <button class="b p" onclick="go('form')">
            Tambah Kegiatan
        </button>
    </div>
</div>

<div class="filters" style="margin-bottom:12px">
    <select id="filterKategori" aria-label="Kategori"></select>

    <select id="filterStatus" aria-label="Status"></select>

    <input type="month" id="filterBulan" aria-label="Bulan">

    <select id="filterPIC" aria-label="PIC"></select>
</div>

<div class="card tw" style="padding:0">
    <table id="tabelKegiatan">
        <thead>
            <tr>
                <th>Nama kegiatan</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Lokasi</th>
                <th>PIC</th>
                <th>Status</th>
                <th class="admin-only">Aksi</th>
            </tr>
        </thead>

        <tbody id="daftarKegiatan"></tbody>
    </table>
    <div id="kegiatanKosong" class="empty" hidden>
        Tidak ada kegiatan yang cocok. Ubah filter untuk melihat kegiatan lain.
    </div>
</div>

<div class="pg" id="paging"></div>

<!-- Modal Detail Kegiatan -->
<div class="detail-overlay" id="detailModal" hidden
     onclick="if(event.target === this) tutupDetail()">

    <div class="detail-box">
        <div class="detail-header">
            <h2>Detail Kegiatan</h2>
            <button onclick="tutupDetail()">×</button>
        </div>

        <h3 id="detailNama"></h3>

        <div class="detail-status">
            <span class="tag" id="detailStatus"></span>
        </div>

        <h4>Deskripsi Kegiatan</h4>
        <p id="detailDeskripsi"></p>

        <h4>Informasi Kegiatan</h4>
        <div class="detail-info">
            <p><b>Kategori:</b> <span id="detailKategori"></span></p>
            <p><b>Tanggal:</b> <span id="detailTanggal"></span></p>
            <p><b>Lokasi:</b> <span id="detailLokasi"></span></p>
            <p><b>PIC:</b> <span id="detailPIC"></span></p>
            <p><b>Jumlah Peserta:</b> <span id="detailPeserta"></span></p>
        </div>

        <button class="b p" onclick="tutupDetail()">Tutup</button>
    </div>
</div>
<script src="js/kegiatan.js"></script>
</body>
</html>
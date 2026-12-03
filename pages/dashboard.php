<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<h2>Dashboard</h2>

<div class="stats">
  <div class="card stat">
    <span>Jumlah kegiatan bulan ini</span>
    <b id="jumlahBulan">0</b>
  </div>
  <div class="card stat">
    <span>Peserta terdaftar</span>
    <b id="jumlahPeserta">0</b>
  </div>
  <div class="card stat">
    <span>Kegiatan selesai</span>
    <b id="jumlahSelesai">0</b>
  </div>
</div>

<div class="card">
  <div class="row">
    <h3>Agenda terdekat</h3>
    <button class="b" onclick="go('kegiatan')">Lihat semua</button>
  </div>

  <div class="tw">
    <table>
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Kegiatan</th>
          <th>Lokasi</th>
        </tr>
      </thead>
      <tbody id="agendaTerdekat"></tbody>
    </table>
    <div id="agendaKosong" class="empty" hidden>
      Belum ada agenda mendatang.
    </div>
  </div>
</div>

<div class="card" style="margin-top:16px">
  <div class="row">
    <h3>Aktivitas Terbaru</h3>
    <span class="mu" id="jumlahAktivitas">0 aktivitas</span>
  </div>

  <div id="daftarAktivitas"></div>
</div>
<script src="js/dashboard.js"></script>
</body>
</html>
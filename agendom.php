<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Agendom</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700&display=swap">

<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
  <!-- (hamburger) -->
<button class="burger" aria-label="Buka menu" aria-expanded="false"
  onclick="const o=document.body.classList.toggle('nav-open');this.setAttribute('aria-expanded',o)">
  <!-- Ikon 3 garis -->
  <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true">
    <path d="M2 5h16M2 10h16M2 15h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/>
  </svg>
</button>
  <div class="logo"><img src="Agendom (1).png" alt="logo"></div>
  <h1>Agendom</h1>
  <input id="q" type="search" placeholder="Pencarian…" aria-label="Pencarian">
  <div id="usr"><span id="uname"></span><button class="b" onclick="logout()">Keluar</button></div>
</header>
<div class="layout">
  <!-- Menu sidebar -->
<nav id="nav" onclick="document.body.classList.remove('nav-open')"></nav>
  <main id="main"></main>
</div>
<?php include 'login.php'; ?>
<div id="toast" role="status"></div>

<?php
$seed = [
    "kegiatan" => [
        ["id"=>1,"nama"=>"Rapat Anggota","kategori"=>"Rapat","tanggal"=>"2026-10-12","jamMulai"=>"09:00","jamSelesai"=>"11:00","lokasi"=>"Auditorium","pic"=>"Abas","peserta"=>30,"deskripsi"=>"Evaluasi program kerja semester ini","status"=>"Selesai"],
        ["id"=>2,"nama"=>"Seminar IT","kategori"=>"Seminar","tanggal"=>"2026-10-20","jamMulai"=>"13:00","jamSelesai"=>"15:00","lokasi"=>"Technopreneur","pic"=>"Bibu","peserta"=>40,"deskripsi"=>"Seminar tren teknologi untuk mahasiswa","status"=>"Selesai"],
        ["id"=>3,"nama"=>"Rapat Himpunan","kategori"=>"Rapat","tanggal"=>"2026-10-28","jamMulai"=>"10:00","jamSelesai"=>"12:00","lokasi"=>"Depan Technopreneur","pic"=>"Abas","peserta"=>12,"deskripsi"=>"Rapat himpunan untuk membahas program kerja","status"=>"Direncanakan"],
        ["id"=>4,"nama"=>"Bakti Sosial","kategori"=>"Sosial","tanggal"=>"2026-11-01","jamMulai"=>"08:00","jamSelesai"=>"12:00","lokasi"=>"Desa","pic"=>"Cici","peserta"=>20,"deskripsi"=>"Kegiatan bakti sosial di desa","status"=>"Direncanakan"],
        ["id"=>5,"nama"=>"Pelatihan","kategori"=>"Pelatihan","tanggal"=>"2026-11-02","jamMulai"=>"09:00","jamSelesai"=>"12:00","lokasi"=>"Auditorium","pic"=>"Bibu","peserta"=>0,"deskripsi"=>"Pelatihan keterampilan teknis","status"=>"Direncanakan"],
    ],
    "anggota" => [
        ["id"=>1,"nama"=>"Abas Pratomo","nim"=>"33xxxxx01","jabatan"=>"Ketua","hp"=>"08111111111"],
        ["id"=>2,"nama"=>"Budi Santoso","nim"=>"33xxxxx02","jabatan"=>"Sekretaris","hp"=>"08222222222"],
        ["id"=>3,"nama"=>"Cici Lestari","nim"=>"33xxxxx03","jabatan"=>"Anggota","hp"=>"08333333333"],
        ["id"=>4,"nama"=>"Dedi Kurnia","nim"=>"33xxxxx04","jabatan"=>"Bendahara","hp"=>""],
    ],
    "hadir" => [ 2 => [1 => "Hadir", 2 => "Izin", 3 => "Alpa"] ],
];
?>
<script>
    window.AGENDOM_SEED = <?= json_encode($seed) ?>;
</script>

<!-- Library export data -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.4/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script src="js/core.js"></script>
<script src="js/kegiatan.js"></script>
<script src="js/dashboard.js"></script>
<script src="js/anggota.js"></script>
<script src="js/peserta.js"></script>
<script src="js/laporan.js"></script>
<script src="js/login.js"></script>
</body>
</html>

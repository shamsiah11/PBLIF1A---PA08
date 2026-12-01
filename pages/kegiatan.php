
<?php
$daftarKegiatan = [
    [
        "id" => 1,
        "nama" => "Rapat Anggota",
        "kategori" => "Rapat",
        "tanggal" => "2026-10-12",
        "jamMulai" => "09:00",
        "jamSelesai" => "11:00",
        "lokasi" => "Auditorium",
        "pic" => "Abas",
        "peserta" => 30,
        "deskripsi" => "Evaluasi program kerja semester ini",
        "status" => "Selesai"
    ],
    [
        "id" => 2,
        "nama" => "Seminar IT",
        "kategori" => "Seminar",
        "tanggal" => "2026-10-20",
        "jamMulai" => "13:00",
        "jamSelesai" => "15:00",
        "lokasi" => "Technopreneur",
        "pic" => "Bibu",
        "peserta" => 40,
        "deskripsi" => "Seminar tren teknologi untuk mahasiswa",
        "status" => "Selesai"
    ],
    [
        "id" => 3,
        "nama" => "Rapat Himpunan",
        "kategori" => "Rapat",
        "tanggal" => "2026-10-28",
        "jamMulai" => "10:00",
        "jamSelesai" => "12:00",
        "lokasi" => "Depan Technopreneur",
        "pic" => "Abas",
        "peserta" => 12,
        "deskripsi" => "Rapat himpunan untuk membahas program kerja",
        "status" => "Direncanakan"
    ],
    [
        "id" => 4,
        "nama" => "Bakti Sosial",
        "kategori" => "Sosial",
        "tanggal" => "2026-11-01",
        "jamMulai" => "08:00",
        "jamSelesai" => "12:00",
        "lokasi" => "Desa",
        "pic" => "Cici",
        "peserta" => 20,
        "deskripsi" => "Kegiatan bakti sosial di desa",
        "status" => "Direncanakan"
    ],
    [
        "id" => 5,
        "nama" => "Pelatihan",
        "kategori" => "Pelatihan",
        "tanggal" => "2026-11-02",
        "jamMulai" => "09:00",
        "jamSelesai" => "12:00",
        "lokasi" => "Auditorium",
        "pic" => "Bibu",
        "peserta" => 0,
        "deskripsi" => "Pelatihan keterampilan teknis",
        "status" => "Direncanakan"
    ]
];
?>

<div class="row">
    <h2 style="margin:0">Data Kegiatan</h2>

    <div class="act">
        <button class="b" onclick="kelolaKategori()">
            Kelola Kategori
        </button>

        <button class="b p" onclick="go('form')">
            Tambah Kegiatan
        </button>
    </div>
</div>

<div class="filters" style="margin-bottom:12px">
    <select id="filterKategori" aria-label="Kategori">
        <option value="">Kategori</option>
        <option>Rapat</option>
        <option>Seminar</option>
        <option>Sosial</option>
        <option>Pelatihan</option>
        <option>Lomba</option>
    </select>

    <select id="filterStatus" aria-label="Status">
        <option value="">Status</option>
        <option>Direncanakan</option>
        <option>Berlangsung</option>
        <option>Selesai</option>
        <option>Batal</option>
    </select>

    <input type="month" id="filterBulan" aria-label="Bulan">

    <select id="filterPIC" aria-label="PIC">
        <option value="">PIC</option>
        <option>Abas</option>
        <option>Bibu</option>
        <option>Cici</option>
    </select>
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
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($daftarKegiatan as $kegiatan): ?>
                <tr
                    data-kategori="<?= htmlspecialchars($kegiatan['kategori']) ?>"
                    data-tanggal="<?= htmlspecialchars($kegiatan['tanggal']) ?>"
                    data-pic="<?= htmlspecialchars($kegiatan['pic']) ?>"
                    data-status="<?= htmlspecialchars($kegiatan['status']) ?>"
                >
                    <td>
                        <button class="nama-kegiatan"
                            onclick="detailKegiatan(<?= $kegiatan['id'] ?>)">
                            <?= htmlspecialchars($kegiatan['nama']) ?>
                        </button>
                    </td>

                    <td><?= htmlspecialchars($kegiatan['kategori']) ?></td>
                    <td><?= date('d/m/Y', strtotime($kegiatan['tanggal'])) ?></td>
                    <td><?= htmlspecialchars($kegiatan['jamMulai']) ?> - <?= htmlspecialchars($kegiatan['jamSelesai']) ?></td>
                    <td><?= htmlspecialchars($kegiatan['lokasi']) ?></td>
                    <td><?= htmlspecialchars($kegiatan['pic']) ?></td>

                    <td>
                        <span class="tag <?= htmlspecialchars($kegiatan['status']) ?>">
                            <?= htmlspecialchars($kegiatan['status']) ?>
                        </span>
                    </td>

                    <td>
                        <button class="lk"
                            onclick="editKegiatan(<?= $kegiatan['id'] ?>)">
                            Edit
                        </button>
                        |
                        <button class="lk d"
                            onclick="hapusKegiatan(<?= $kegiatan['id'] ?>)">
                            Hapus
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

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

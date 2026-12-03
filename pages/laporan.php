<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="row">
    <h2 style="margin:0">Laporan</h2>

    <div class="export-menu">
        <button class="b p" onclick="toggleExport()">Export ▼</button>

        <div id="exportOptions" class="export-options" hidden>
            <button onclick="exportPDF()">Export PDF</button>
            <button onclick="exportExcel()">Export Excel</button>
        </div>

        <button class="b" onclick="print()">Print</button>
    </div>
</div>

<!-- Filter periode -->
<div class="filters" style="margin:15px 0">
    <div>
        <label for="lapMulai">Dari tanggal</label>
        <input type="date" id="lapMulai">
    </div>

    <div>
        <label for="lapSelesai">Sampai tanggal</label>
        <input type="date" id="lapSelesai">
    </div>

    <button class="b" onclick="resetPeriode()">Reset</button>
</div>

<!-- Ringkasan laporan -->
<div class="stats">
    <div class="card stat">
        <span>Total kegiatan</span>
        <b id="totalKegiatan">0</b>
    </div>

    <div class="card stat">
        <span>Total peserta</span>
        <b id="totalPeserta">0</b>
    </div>

    <div class="card stat">
        <span>Total hadir</span>
        <b id="totalHadir">0</b>
    </div>

    <div class="card stat">
        <span>Total izin</span>
        <b id="totalIzin">0</b>
    </div>

    <div class="card stat">
        <span>Total alpa</span>
        <b id="totalAlpa">0</b>
    </div>
</div>

<!-- Tabel laporan -->
<div class="card tw" style="padding:0">
    <table>
        <thead>
            <tr>
                <th>Kegiatan</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Peserta</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Alpa</th>
                <th>Kehadiran</th>
            </tr>
        </thead>

        <tbody id="tabelLaporan">
            <tr>
                <td colspan="8" class="empty">
                    Memuat laporan...
                </td>
            </tr>
        </tbody>
    </table>
</div>
<script src="js/laporan.js"></script>
</body>
</html>
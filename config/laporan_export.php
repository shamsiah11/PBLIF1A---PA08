<?php
require_once __DIR__ . '/fungsi.php';

function laporan_export_data($dari = '', $sampai = '')
{
    global $conn;

    $sql = "SELECT
                k.id_kegiatan,
                k.nama_kegiatan,
                k.tanggal,
                k.jamMulai,
                k.jamSelesai,
                k.status,
                COUNT(p.id_peserta) AS jumlah_peserta,
                SUM(CASE WHEN p.kehadiran = 'Hadir' THEN 1 ELSE 0 END) AS hadir,
                SUM(CASE WHEN p.kehadiran = 'Izin' THEN 1 ELSE 0 END) AS izin,
                SUM(CASE WHEN p.kehadiran = 'Alpa' THEN 1 ELSE 0 END) AS alpa
            FROM kegiatan k
            LEFT JOIN peserta p ON p.id_kegiatan = k.id_kegiatan
            WHERE (? = '' OR k.tanggal >= ?)
              AND (? = '' OR k.tanggal <= ?)
            GROUP BY k.id_kegiatan, k.nama_kegiatan, k.tanggal,
                     k.jamMulai, k.jamSelesai, k.status
            ORDER BY k.tanggal ASC, k.jamMulai ASC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ssss', $dari, $dari, $sampai, $sampai);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);

    $data = [];
    $hariIni = date('Y-m-d');

    while ($row = mysqli_fetch_assoc($hasil)) {
        $kegiatan = [
            'tanggal' => $row['tanggal'],
            'jamMulai' => $row['jamMulai'],
            'jamSelesai' => $row['jamSelesai'],
            'status' => $row['status']
        ];

        $jumlah = (int) $row['jumlah_peserta'];
        $hadir = (int) $row['hadir'];
        $izin = (int) $row['izin'];
        $alpa = (int) $row['alpa'];

        $data[] = [
            'nama' => $row['nama_kegiatan'],
            'tanggal' => $row['tanggal'],
            'status' => status_otomatis($kegiatan, $hariIni),
            'jumlah' => $jumlah,
            'hadir' => $hadir,
            'izin' => $izin,
            'alpa' => $alpa,
            'persen' => $jumlah > 0 ? round($hadir / $jumlah * 100) . '%' : '-'
        ];
    }

    mysqli_stmt_close($stmt);
    return $data;
}

function tanggal_export_valid($tanggal)
{
    if ($tanggal === '') {
        return true;
    }
    $d = DateTime::createFromFormat('Y-m-d', $tanggal);
    return $d && $d->format('Y-m-d') === $tanggal;
}

function teks_pdf($teks)
{
    $hasil = iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', (string) $teks);
    return $hasil === false ? (string) $teks : $hasil;
}

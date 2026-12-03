<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<div class="row">
    <h2 style="margin:0">Kelola Kategori</h2>

    <button class="b p" onclick="tambahKategori()">
        + Tambah Kategori
    </button>
</div>

<div class="card tw" style="padding:0">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody id="daftarKategori">
            <tr>
                <td colspan="3" class="empty">
                    Memuat kategori...
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="act" style="margin-top:12px">
    <button class="b" onclick="go('kegiatan')">Kembali</button>
</div>
<script src="js/kategori.js"></script>
</body>
</html>
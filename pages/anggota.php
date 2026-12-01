
<?php
$jabatan = ["Ketua", "Wakil Ketua", "Sekretaris", "Bendahara", "Anggota"];

$daftarAnggota = [
    [
        "id" => 1,
        "nama" => "Abas Pratomo",
        "nim" => "33xxxxx01",
        "jabatan" => "Ketua",
        "hp" => "08111111111"
    ],
    [
        "id" => 2,
        "nama" => "Budi Santoso",
        "nim" => "33xxxxx02",
        "jabatan" => "Sekretaris",
        "hp" => "08222222222"
    ],
    [
        "id" => 3,
        "nama" => "Cici Lestari",
        "nim" => "33xxxxx03",
        "jabatan" => "Anggota",
        "hp" => "08333333333"
    ],
    [
        "id" => 4,
        "nama" => "Dedi Kurnia",
        "nim" => "33xxxxx04",
        "jabatan" => "Bendahara",
        "hp" => ""
    ]
];
?>

<div class="row">
    <h2 style="margin:0">Anggota</h2>

    <button class="b p" onclick="aEdit=null;aForm()">
        Tambah anggota
    </button>
</div>

<div class="filters" style="margin:12px 0">
    <input
        id="cariAnggota"
        style="flex:1;min-width:180px"
        aria-label="Cari anggota"
        placeholder="Cari nama / NIM"
    >

    <select id="filterJabatan" aria-label="Jabatan">
        <option value="">Semua jabatan</option>

        <?php foreach ($jabatan as $j): ?>
            <option value="<?= htmlspecialchars($j) ?>">
                <?= htmlspecialchars($j) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="card tw" style="padding:0" id="al">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>No. HP</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($daftarAnggota as $a): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($a["nama"]) ?>
                        <br>
                        <span class="mu">
                            <?= htmlspecialchars($a["nim"]) ?>
                        </span>
                    </td>

                    <td><?= htmlspecialchars($a["jabatan"]) ?></td>

                    <td>
                        <?= htmlspecialchars($a["hp"] ?: "-") ?>
                    </td>

                    <td>
                        <button class="lk"
                            onclick="aEdit=<?= $a['id'] ?>;aForm()">
                            Edit
                        </button>
                        |
                        <button class="lk d"
                            onclick="aDel(<?= $a['id'] ?>)">
                            Hapus
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="formAnggota" hidden>
    <h2 id="judulFormAnggota">Tambah anggota</h2>

    <div class="card">
        <div class="grid">
            <div>
                <label for="an">Nama lengkap</label>
                <input id="an" placeholder="Nama lengkap">
            </div>

            <div>
                <label for="ani">NIM</label>
                <input id="ani" placeholder="Contoh: 33xxxxx01">
            </div>

            <div>
                <label for="ajb">Jabatan</label>
                <select id="ajb">
                    <option value="">Pilih jabatan</option>
                    <?php foreach ($jabatan as $j): ?>
                        <option value="<?= htmlspecialchars($j) ?>">
                            <?= htmlspecialchars($j) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="ahp">No. HP</label>
                <input id="ahp" placeholder="Contoh: 08xx">
            </div>
        </div>

        <div id="aerr" class="mu"
            style="color:var(--er);margin-top:10px">
        </div>

        <div class="act">
            <button class="b" onclick="aEdit=null;anggota()">
                Batal
            </button>

            <button class="b p" onclick="aSave()">
                Simpan
            </button>
        </div>
    </div>
</div>

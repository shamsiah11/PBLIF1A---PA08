// Kegiatan

// Kategori
let KAT = (() => { try { const v = JSON.parse(localStorage.getItem("agenda_kategori")); if (Array.isArray(v) && v.length) return v } catch (e) { } return ["Rapat", "Seminar", "Sosial", "Pelatihan", "Lomba"] })();
const saveKat = () => { try { localStorage.setItem("agenda_kategori", JSON.stringify(KAT)) } catch (e) { } };
// Semua kategori
const katAll = () => [...new Set([...KAT, ...data.map(d => d.kategori).filter(Boolean)])]; const STS = ["Direncanakan", "Berlangsung", "Selesai", "Batal"];
const SEED = [
  { id: 1, nama: "Rapat Anggota", kategori: "Rapat", tanggal: "2026-10-12", lokasi: "Auditorium", status: "Selesai", pic: "Abas", peserta: 30, deskripsi: "Evaluasi program kerja semester ini." },
  { id: 2, nama: "Seminar IT", kategori: "Seminar", tanggal: "2026-10-20", lokasi: "Technopreneur", status: "Selesai", pic: "Bibu", peserta: 40, deskripsi: "Seminar tren teknologi untuk mahasiswa." },
  { id: 3, nama: "Rapat Himpunan", kategori: "Rapat", tanggal: "2026-10-28", lokasi: "Depan Technopreneur", status: "Direncanakan", pic: "Abas", peserta: 12, deskripsi: "" },
  { id: 4, nama: "Bakti Sosial", kategori: "Sosial", tanggal: "2026-11-01", lokasi: "Desa", status: "Direncanakan", pic: "Cici", peserta: 6, deskripsi: "Kegiatan bakti sosial bersama warga." },
  { id: 5, nama: "Pelatihan", kategori: "Pelatihan", tanggal: "2026-11-02", lokasi: "Auditorium", status: "Direncanakan", pic: "Bibu", peserta: 0, deskripsi: "Pelatihan kepemimpinan pengurus baru." }];
let data = load(), editId = null, page = 1, F = { kategori: "", status: "", bulan: "", pic: "" }, Q = "";
// Mengubah status kegiatan secara otomatis
function updateStatusOtomatis() {
  const sekarang = new Date();
  const t = [
    sekarang.getFullYear(),
    String(sekarang.getMonth() + 1).padStart(2, "0"),
    String(sekarang.getDate()).padStart(2, "0")
  ].join("-");

  let berubah = false;

  data.forEach(x => {
    if (x.status === "Batal") return;

    let statusBaru;

    if (x.tanggal > t) {
      statusBaru = "Direncanakan";
    } else if (x.tanggal === t) {
      statusBaru = "Berlangsung";
    } else {
      statusBaru = "Selesai";
    }

    if (x.status !== statusBaru) {
      x.status = statusBaru;
      berubah = true;
    }
  });

  if (berubah) save();
}
function load() { try { const s = localStorage.getItem("agenda_kegiatan"); if (s) return JSON.parse(s) } catch (e) { } return SEED.map(x => ({ ...x })) }
function save() { try { localStorage.setItem("agenda_kegiatan", JSON.stringify(data)) } catch (e) { } }
function filtered() {
  const q = Q.toLowerCase();
  return data.filter(x => (!F.kategori || x.kategori === F.kategori) && (!F.status || x.status === F.status) && (!F.bulan || x.tanggal.startsWith(F.bulan)) && (!F.pic || x.pic === F.pic) && (!q || (x.nama + x.kategori + x.tanggal + x.pic + x.status).toLowerCase().includes(q))).sort((a, b) => a.tanggal.localeCompare(b.tanggal));
}
function kegiatan() {
  updateStatusOtomatis();
  const L = filtered(), per = 5, pages = Math.max(1, Math.ceil(L.length / per)); page = Math.min(page, pages);
  const rows = L.slice((page - 1) * per, page * per), pics = [...new Set(data.map(x => x.pic).filter(p => p && p.trim()))];
  $("#main").innerHTML = `<div class="row">
  <h2 style="margin:0">Data Kegiatan</h2>
  ${isAdmin() ? `
    <div class="act">
      <button class="b" onclick="kelolaKategori()">Kelola Kategori</button>
      <button class="b p" onclick="go('form')">Tambah Kegiatan</button>
    </div>
  ` : ""}
</div>
  <div class="filters" style="margin-bottom:12px">
   <select aria-label="Kategori" onchange="F.kategori=this.value;page=1;kegiatan()">${opts(katAll(), F.kategori, "Kategori")}</select>
   <select aria-label="Status" onchange="F.status=this.value;page=1;kegiatan()">${opts(STS, F.status, "Status")}</select>
   <input type="month" aria-label="Bulan" value="${F.bulan}" onchange="F.bulan=this.value;page=1;kegiatan()">
<select aria-label="PIC" onchange="F.pic=this.value;page=1;kegiatan()"><option value="" ${!F.pic ? "selected" : ""}>PIC</option>${pics.map(p => `<option value="${esc(p)}" ${F.pic === p ? "selected" : ""}>${esc(p)}</option>`).join("")}</select></div>
  <div class="card tw" style="padding:0">${rows.length ? `<table><tr><th>Nama kegiatan</th><th>Kategori</th><th>Tanggal</th>
<th>Waktu</th><th>Lokasi</th><th>PIC</th><th>Status</th><th>Aksi</th></tr>
${rows.map(x => `<tr>
<td>
    <button class="nama-kegiatan" onclick="detailKegiatan(${x.id})">
        ${esc(x.nama)}
    </button>
</td>
<td>${esc(x.kategori)}</td>
<td>${tgl(x.tanggal)}</td><td>${x.jamMulai || '-'} - ${x.jamSelesai || '-'}</td><td>${esc(x.lokasi)}</td>
<td>${esc(x.pic)}</td>
<td><span class="tag ${x.status}">${esc(x.status)}</span></td>
  ${isAdmin() ? `<td><button class="lk" onclick="go('form',${x.id})">Edit</button> | <button class="lk d" onclick="hapus(${x.id})">Hapus</button></td>` : ""}</tr>`).join("")}</table>` : `<div class="empty">Tidak ada kegiatan yang cocok. Ubah filter untuk melihat kegiatan lain.</div>`}</div>
  <div class="pg"><button class="b" ${page < 2 ? "disabled" : ""} onclick="page--;kegiatan()">&lt;</button>
  ${Array.from({ length: pages }, (_, i) => `<button class="b ${i + 1 === page ? "on" : ""}" onclick="page=${i + 1};kegiatan()">${i + 1}</button>`).join("")}
  <button class="b" ${page >= pages ? "disabled" : ""} onclick="page++;kegiatan()">&gt;</button></div>`;
}

function detailKegiatan(id) {
  const x = data.find(d => d.id === id);
  if (!x) return;

  $("#detailNama").textContent = x.nama;

  const status = $("#detailStatus");
  status.textContent = x.status;
  status.className = `tag ${x.status}`;

  $("#detailDeskripsi").textContent =
    x.deskripsi || "Belum ada deskripsi kegiatan.";

  $("#detailKategori").textContent = x.kategori;
  $("#detailTanggal").textContent = tgl(x.tanggal);
  $("#detailLokasi").textContent = x.lokasi;
  $("#detailPIC").textContent = x.pic;
  $("#detailPeserta").textContent = x.peserta;

  $("#detailModal").hidden = false;
}

function tutupDetail() {
   $("#detailModal").hidden = true;
}

function form() {
  const x = data.find(d => d.id === editId) || {
    nama: "",
    kategori: "Rapat",
    tanggal: today(),
    jamMulai: "",
    jamSelesai: "",
    lokasi: "",
    status: "Direncanakan",
    pic: "",
    peserta: 0,
    deskripsi: ""
  };

  $("#judulFormKegiatan").textContent =
    editId ? "Edit kegiatan" : "Tambah kegiatan";

  $("#nama").value = x.nama;
  $("#kategori").innerHTML = opts(katAll(), x.kategori);
  $("#tanggal").value = x.tanggal;
  $("#jamMulai").value = x.jamMulai || "";
  $("#jamSelesai").value = x.jamSelesai || "";
  $("#lokasi").value = x.lokasi;
  $("#status").value = x.status === "Batal" ? "Batal" : "auto";
  $("#pic").value = x.pic;
  $("#peserta").value = x.peserta;
  $("#deskripsi").value = x.deskripsi;

  $("#kbaru").hidden = true;
  $("#err").textContent = "";
}

function simpan() {
  const v = k => $("#" + k).value.trim();

  const o = {
    nama: v("nama"),
    kategori: v("kategori"),
    tanggal: v("tanggal"),
    lokasi: v("lokasi"),
    status: v("status"),
    pic: v("pic"),
    peserta: +v("peserta") || 0,
    deskripsi: v("deskripsi"),
    jamMulai: v("jamMulai"),
    jamSelesai: v("jamSelesai")
  };

  if (o.kategori === "__baru") {
    const nk = v("kbaru");

    if (!nk) {
      $("#err").textContent = "Isi nama kategori baru.";
      return;
    }

    const ada = katAll().find(
      k => k.toLowerCase() === nk.toLowerCase()
    );

    o.kategori = ada || nk;

    if (!ada) {
      KAT.push(nk);
      saveKat();
    }
  }

  const sedangEdit = !!editId;

  if (sedangEdit) {
    Object.assign(data.find(d => d.id === editId), o);
  } else {
    data.push({ id: Date.now(), ...o });
  }

  catatAktivitas(
    sedangEdit ? "Mengubah kegiatan" : "Menambahkan kegiatan",
    o.nama
  );

  save();
  updateStatusOtomatis();
  toast(sedangEdit ? "Kegiatan diperbarui" : "Kegiatan ditambahkan");
  go("kegiatan");
}
function hapus(id) {
  const x = data.find(d => d.id === id);

  if (confirm(`Hapus kegiatan “${x.nama}”?`)) {
    catatAktivitas("Menghapus kegiatan", x.nama);

    data = data.filter(d => d.id !== id);
    delete hadir[id];

    saveH();
    save();

    toast("Kegiatan dihapus");
    kegiatan();
  }
}

// Menampilkan daftar kategori

function kelolaKategori() {
  if (!isAdmin()) return;

if (view !== "kategori") {
    go("kategori");
    return;
  }

const daftar = katAll();

  $("#daftarKategori").innerHTML = daftar.map((nama, i) => `
    <tr>
      <td>${i + 1}</td>
      <td>${esc(nama)}</td>
      <td>
        <button class="lk"
          onclick="editKategori('${encodeURIComponent(nama)}')">
          Edit
        </button>
        |
        <button class="lk d"
          onclick="hapusKategori('${encodeURIComponent(nama)}')">
          Hapus
        </button>
      </td>
    </tr>
  `).join("");
}



// Tambah kategori
function tambahKategori() {
  if (!isAdmin()) return;

  const nama = prompt("Masukkan nama kategori baru:");

  if (nama === null) return;

  const baru = nama.trim();

  if (!baru) {
    alert("Nama kategori tidak boleh kosong.");
    return;
  }

  if (katAll().some(k => k.toLowerCase() === baru.toLowerCase())) {
    alert("Kategori sudah tersedia.");
    return;
  }

  KAT.push(baru);
  saveKat();

  toast("Kategori berhasil ditambahkan");
  kelolaKategori();
}


// Edit kategori
function editKategori(namaLama) {
  if (!isAdmin()) return;

  namaLama = decodeURIComponent(namaLama);

  const namaBaru = prompt("Ubah nama kategori:", namaLama);

  if (namaBaru === null) return;

  const baru = namaBaru.trim();

  if (!baru) {
    alert("Nama kategori tidak boleh kosong.");
    return;
  }

  if (katAll().some(k =>
    k.toLowerCase() === baru.toLowerCase() &&
    k !== namaLama
  )) {
    alert("Nama kategori sudah digunakan.");
    return;
  }

  // Memperbarui daftar kategori
  KAT = katAll().map(k =>
    k === namaLama ? baru : k
  );

  // Memperbarui kategori 
  data.forEach(k => {
    if (k.kategori === namaLama) {
      k.kategori = baru;
    }
  });

  saveKat();
  save();

  toast("Kategori berhasil diperbarui");
  kelolaKategori();
}


// Hapus kategori
function hapusKategori(nama) {
  if (!isAdmin()) return;

  nama = decodeURIComponent(nama);

  // Cek kategori 
  const digunakan = data.some(k => k.kategori === nama);

  if (digunakan) {
    alert("Kategori tidak dapat dihapus karena masih digunakan oleh kegiatan.");
    return;
  }

  if (!confirm(`Yakin ingin menghapus kategori "${nama}"?`)) {
    return;
  }

  KAT = KAT.filter(k => k !== nama);
  saveKat();

  toast("Kategori berhasil dihapus");
  kelolaKategori();
}
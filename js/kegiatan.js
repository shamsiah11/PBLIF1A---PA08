// Kegiatan

// Kategori
let KAT = (() => { try { const v = JSON.parse(localStorage.getItem("agenda_kategori")); if (Array.isArray(v) && v.length) return v } catch (e) { } return ["Rapat", "Seminar", "Sosial", "Pelatihan", "Lomba"] })();
const saveKat = () => { try { localStorage.setItem("agenda_kategori", JSON.stringify(KAT)) } catch (e) { } };
// Semua kategori
const katAll = () => [...new Set([...KAT, ...data.map(d => d.kategori).filter(Boolean)])]; const STS = ["Direncanakan", "Berlangsung", "Selesai", "Batal"];
const DUMMY = window.AGENDOM_SEED || {};
const SEED = DUMMY.kegiatan || [];
let data = load(), editId = null, page = 1, F = { kategori: "", status: "", bulan: "", pic: "" }, Q = "";
// Mengubah status kegiatan secara otomatis
function updateStatusOtomatis() {
  const t = today();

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

  // isi pilihan filter
  const pics = [...new Set(data.map(x => x.pic).filter(p => p && p.trim()))];
  $("#filterKategori").innerHTML = opts(katAll(), F.kategori, "Kategori");
  $("#filterStatus").innerHTML = opts(STS, F.status, "Status");
  $("#filterPIC").innerHTML = opts(pics, F.pic, "PIC");
  $("#filterBulan").value = F.bulan;

  $("#filterKategori").onchange = e => { F.kategori = e.target.value; page = 1; kegiatan(); };
  $("#filterStatus").onchange = e => { F.status = e.target.value; page = 1; kegiatan(); };
  $("#filterBulan").onchange = e => { F.bulan = e.target.value; page = 1; kegiatan(); };
  $("#filterPIC").onchange = e => { F.pic = e.target.value; page = 1; kegiatan(); };

  // data + pagination
  const L = filtered(), per = 5, pages = Math.max(1, Math.ceil(L.length / per));
  page = Math.min(page, pages);
  const rows = L.slice((page - 1) * per, page * per);

  $("#daftarKegiatan").innerHTML = rows.map(x => `
    <tr>
      <td><button class="nama-kegiatan" onclick="detailKegiatan(${x.id})">${esc(x.nama)}</button></td>
      <td>${esc(x.kategori)}</td>
      <td>${tgl(x.tanggal)}</td>
      <td>${x.jamMulai || "-"} - ${x.jamSelesai || "-"}</td>
      <td>${esc(x.lokasi)}</td>
      <td>${esc(x.pic)}</td>
      <td><span class="tag ${x.status}">${esc(x.status)}</span></td>
      ${isAdmin() ? `<td>
        <button class="lk" onclick="go('form',${x.id})">Edit</button> |
        <button class="lk d" onclick="hapus(${x.id})">Hapus</button>
      </td>` : ""}
    </tr>
  `).join("");

  $("#kegiatanKosong").hidden = rows.length > 0;

  $("#paging").innerHTML = `
    <button class="b" ${page < 2 ? "disabled" : ""} onclick="page--;kegiatan()">&lt;</button>
    ${Array.from({ length: pages }, (_, i) =>
      `<button class="b ${i + 1 === page ? "on" : ""}" onclick="page=${i + 1};kegiatan()">${i + 1}</button>`).join("")}
    <button class="b" ${page >= pages ? "disabled" : ""} onclick="page++;kegiatan()">&gt;</button>
  `;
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

  if (!o.nama || !o.tanggal || !o.lokasi || !o.pic) {
    $("#err").textContent = "Nama kegiatan, tanggal, lokasi, dan PIC wajib diisi.";
    return;
  }

  if (o.jamMulai && o.jamSelesai && o.jamSelesai <= o.jamMulai) {
    $("#err").textContent = "Jam selesai harus lebih besar dari jam mulai.";
    return;
  }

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

// Pencarian di header
$("#q").addEventListener("input", e => {
  Q = e.target.value;
  page = 1;
  if (view !== "kegiatan") go("kegiatan"); else kegiatan();
});

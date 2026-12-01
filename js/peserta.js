// Peserta

const HDR = ["Hadir", "Izin", "Alpa"];
const SEEDH = { 2: { 1: "Hadir", 2: "Izin", 3: "Alpa" } };
let hadir = ld("agenda_hadir", SEEDH), pK = null, pAdd = false;
const saveH = () => { try { localStorage.setItem("agenda_hadir", JSON.stringify(hadir)) } catch (e) { } };
function pc(x) { return hadir[x.id] ? Object.keys(hadir[x.id]).length : (+x.peserta || 0) }

function peserta() {
  const pilihan = $("#pk");

  // Mengisi pilihan kegiatan dari data kegiatan
  pilihan.innerHTML = data.map(k => `
    <option value="${k.id}">
      ${esc(k.nama)} - ${tgl(k.tanggal)}
    </option>
  `).join("");

  if (!data.some(k => k.id === pK)) {
    pK = data[0] ? data[0].id : null;
  }

  if (pK === null) {
    $("#tabelPeserta").innerHTML =
      `<div class="empty">Belum ada kegiatan. Tambahkan kegiatan terlebih dahulu.</div>`;
    return;
  }

  pilihan.value = pK;

  pilihan.onchange = function () {
    pK = Number(this.value);
    pAdd = false;
    peserta();
  };

  const h = hadir[pK] || {};
  const ids = AG.filter(a => a.id in h);
  const belum = AG.filter(a => !(a.id in h));

  const jumlah = s => ids.filter(a => h[a.id] === s).length;

  $("#jumlahHadir").textContent = jumlah("Hadir");
  $("#jumlahIzin").textContent = jumlah("Izin");
  $("#jumlahAlpa").textContent = jumlah("Alpa");

  // Form tambah peserta
$("#formPeserta").hidden = !pAdd;

$("#daftarAnggotaPeserta").innerHTML = belum.length
  ? belum.map(a => `
      <label class="chk">
        <input type="checkbox" class="pc" value="${a.id}">
        ${esc(a.nama)}
        <span class="mu">${esc(a.nim)}</span>
      </label>
    `).join("")
  : `<div class="empty">
       Semua anggota sudah terdaftar di kegiatan ini.
     </div>`;
     
  $("#formPeserta").innerHTML = pAdd ? `
    <div class="card" style="margin-bottom:14px;border-style:dashed">
      <h3>Pilih anggota</h3>

      ${belum.length ? `
        ${belum.map(a => `
          <label class="chk">
            <input type="checkbox" class="pc" value="${a.id}">
            ${esc(a.nama)}
            <span class="mu">${esc(a.nim)}</span>
          </label>
        `).join("")}

        <div class="act">
          <button class="b" onclick="pAdd=false;peserta()">Batal</button>
          <button class="b p" onclick="pTambah()">Tambahkan</button>
        </div>
      ` : `
        <div class="empty">
          Semua anggota sudah terdaftar di kegiatan ini.
        </div>
      `}
    </div>
  ` : "";

  // Tabel peserta
  $("#tabelPeserta").innerHTML = ids.length ? `
    <table>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jabatan</th>
        <th>Kehadiran</th>
        <th>Aksi</th>
      </tr>

      ${ids.map((a, i) => `
        <tr>
          <td>${i + 1}</td>
          <td>${esc(a.nama)}</td>
          <td>${esc(a.nim)}</td>
          <td>${esc(a.jabatan)}</td>
          <td>
            <select id="s${a.id}" style="width:auto"
              aria-label="Kehadiran ${esc(a.nama)}"
              onchange="hadir[pK][${a.id}]=this.value">
              ${opts(HDR, h[a.id])}
            </select>
          </td>
          <td>
            <button class="lk" onclick="$('#s${a.id}').focus()">Ubah</button>
            |
            <button class="lk d" onclick="pDel(${a.id})">Hapus</button>
          </td>
        </tr>
      `).join("")}
    </table>
  ` : `
    <div class="empty">
      Belum ada peserta. Klik Tambah peserta untuk memilih anggota.
    </div>
  `;
}
function pTambah() {
  const c = [...document.querySelectorAll(".pc:checked")].map(x => +x.value);
  hadir[pK] = hadir[pK] || {}; c.forEach(i => hadir[pK][i] = "Hadir"); saveH(); pAdd = false;
  if (c.length) toast(c.length + " peserta ditambahkan"); peserta();
}
function pDel(id) { delete hadir[pK][id]; saveH(); toast("Peserta dihapus"); peserta() }

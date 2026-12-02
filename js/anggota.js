// Anggota

const JAB = ["Ketua", "Wakil Ketua", "Sekretaris", "Bendahara", "Anggota"];
const SEEDA = (window.AGENDOM_SEED || {}).anggota || [];
let AG = ld("agenda_anggota", SEEDA), aQ = "", aJ = "", aEdit = null;
const saveA = () => { try { localStorage.setItem("agenda_anggota", JSON.stringify(AG)) } catch (e) { } };

function aForm() {
  const e = AG.find(a => a.id === aEdit) ||
    { nama: "", nim: "", jabatan: "", hp: "" };

  $("#judulFormAnggota").textContent =
    aEdit ? "Edit anggota" : "Tambah anggota";

  $("#an").value = e.nama;
  $("#ani").value = e.nim;
  $("#ajb").value = e.jabatan;
  $("#ahp").value = e.hp;
  $("#aerr").textContent = "";

  $("#formAnggota").hidden = false;
  $("#listAnggota").hidden = true;

  $("#an").focus();
}

function anggota() {
  $("#formAnggota").hidden = true;
$("#listAnggota").hidden = false;
  const cari = $("#cariAnggota");
  const jabatan = $("#filterJabatan");

  if (cari) {
    cari.value = aQ;

    cari.oninput = function () {
      aQ = this.value;
      aList();
    };
  }

  if (jabatan) {
    jabatan.value = aJ;

    jabatan.onchange = function () {
      aJ = this.value;
      aList();
    };
  }

  aList();
}
function aList() {
  const q = aQ.toLowerCase();
  const L = AG.filter(a =>
    (!aJ || a.jabatan === aJ) &&
    (!q || (a.nama + a.nim).toLowerCase().includes(q))
  );

  $("#daftarAnggota").innerHTML = L.length
    ? L.map(a => `
      <tr>
        <td>${esc(a.nama)}<br><span class="mu">${esc(a.nim)}</span></td>
        <td>${esc(a.jabatan)}</td>
        <td>${esc(a.hp) || "-"}</td>
        <td>
          <button class="lk" onclick="aEdit=${a.id};aForm()">Edit</button> |
          <button class="lk d" onclick="aDel(${a.id})">Hapus</button>
        </td>
      </tr>`).join("")
    : `<tr><td colspan="4" class="empty">Anggota tidak ditemukan. Ubah pencarian atau tambahkan anggota baru.</td></tr>`;
}

function aSave() {
  const v = k => $("#" + k).value.trim();

  const o = {
    nama: v("an"),
    nim: v("ani"),
    jabatan: v("ajb"),
    hp: v("ahp")
  };

  if (!o.nama || !o.nim || !o.jabatan) {
    $("#aerr").textContent = "Isi nama, NIM, dan jabatan.";
    return;
  }

  if (AG.some(a => a.nim === o.nim && a.id !== aEdit)) {
    $("#aerr").textContent = "NIM sudah terdaftar.";
    return;
  }

  const sedangEdit = !!aEdit;

  if (sedangEdit) {
    Object.assign(AG.find(a => a.id === aEdit), o);
  } else {
    AG.push({ id: Date.now(), ...o });
  }

  catatAktivitas(
    sedangEdit ? "Mengubah anggota" : "Menambahkan anggota",
    o.nama
  );

  saveA();
  toast(sedangEdit ? "Anggota diperbarui" : "Anggota ditambahkan");

  aEdit = null;
  anggota();
}
function aDel(id) {
  const a = AG.find(x => x.id === id);

  if (confirm(`Hapus anggota “${a.nama}”?`)) {
    catatAktivitas("Menghapus anggota", a.nama);

    AG = AG.filter(x => x.id !== id);

    Object.values(hadir).forEach(o => delete o[id]);

    saveA();
    saveH();

    toast("Anggota dihapus");
    anggota();
  }
}
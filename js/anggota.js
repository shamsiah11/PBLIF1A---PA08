// Anggota

const JAB = ["Ketua", "Wakil Ketua", "Sekretaris", "Bendahara", "Anggota"];
const SEEDA = [{ id: 1, nama: "Abas Pratomo", nim: "33xxxxx01", jabatan: "Ketua", hp: "08111111111" }, { id: 2, nama: "Budi Santoso", nim: "33xxxxx02", jabatan: "Sekretaris", hp: "08222222222" }, { id: 3, nama: "Cici Lestari", nim: "33xxxxx03", jabatan: "Anggota", hp: "08333333333" }, { id: 4, nama: "Dedi Kurnia", nim: "33xxxxx04", jabatan: "Bendahara", hp: "" }];
let AG = ld("agenda_anggota", SEEDA), aQ = "", aJ = "", aEdit = null;
const saveA = () => { try { localStorage.setItem("agenda_anggota", JSON.stringify(AG)) } catch (e) { } };

function anggota() {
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
  $("#al").parentElement.hidden = true;

  $("#an").focus();
}

function anggota() {
  $("#formAnggota").hidden = true;
$("#al").parentElement.hidden = false;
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
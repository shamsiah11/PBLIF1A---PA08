// Inti
// Dimuat pertama

let ROLE = "admin";                       // peran
const isAdmin = () => ROLE === "admin";
const HALAMAN_USER = ["dashboard", "kegiatan"];   // halaman user
const MENU = [["dashboard", "Dashboard"], ["kegiatan", "Kegiatan"], ["anggota", "Anggota"], ["peserta", "Peserta"], ["laporan", "Laporan"]];
let view = "dashboard";                 // halaman aktif

const $ = s => document.querySelector(s);
const esc = s => String(s ?? "").replace(/[&<>"]/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]));
const tgl = d => { const [y, m, dd] = d.split("-"); return `${dd}/${m}/${y}` };
const today = () => {
  const d = new Date();
  return [d.getFullYear(), String(d.getMonth() + 1).padStart(2, "0"), String(d.getDate()).padStart(2, "0")].join("-");
};
function toast(t) { const e = $("#toast"); e.textContent = t; e.className = "s"; setTimeout(() => e.className = "", 2200) }
function opts(a, v, ph) { return (ph ? `<option value="">${ph}</option>` : "") + a.map(o => `<option ${o === v ? "selected" : ""}>${esc(o)}</option>`).join("") }
function ld(k, s) { try { const v = localStorage.getItem(k); if (v) return JSON.parse(v) } catch (e) { } return JSON.parse(JSON.stringify(s)) }

function go(v, id = null) { if (!isAdmin() && !HALAMAN_USER.includes(v)) v = "dashboard"; view = v; editId = id; page = 1; pAdd = false; aEdit = null; render() }

async function render() {
  $("#nav").innerHTML = MENU
    .filter(m => isAdmin() || HALAMAN_USER.includes(m[0]))
    .map(([k, l]) => `
      <button class="${(view === k || (view === "form" && k === "kegiatan")) ? "on" : ""}"
        onclick="go('${k}')">
        ${l}
      </button>
    `).join("");

  // Halaman yang sudah dipindahkan ke PHP
  const halamanPHP = {
    dashboard: "pages/dashboard.php",
    kegiatan: "pages/kegiatan.php",
    anggota: "pages/anggota.php",
    peserta: "pages/peserta.php",
    laporan: "pages/laporan.php",
    form: "pages/form_kegiatan.php",
    kategori: "pages/kategori.php",
  };

  const v = view;

  let html;
  try {
    const response = await fetch(halamanPHP[v]);
    if (!response.ok) throw new Error("Halaman gagal dimuat");
    html = await response.text();
  } catch (error) {
    console.error(error);
    $("#main").innerHTML = `<div class="card empty">Halaman gagal dimuat. Periksa lokasi file PHP.</div>`;
    return;
  }

  if (v !== view) return;            // pengguna sudah pindah halaman
  $("#main").innerHTML = html;

  // sembunyikan elemen khusus admin untuk role user
  if (!isAdmin()) document.querySelectorAll("#main .admin-only").forEach(e => e.remove());

  // jalankan JS sesuai halaman
  const jalankan = {
    dashboard: dashboard,
    kegiatan: kegiatan,
    form: form,
    kategori: kelolaKategori,
    anggota: anggota,
    peserta: peserta,
    laporan: laporan
  };
  jalankan[v]();
}

// riwayat aktivitas
function catatAktivitas(aksi, detail) {
  const riwayat = ld("agenda_riwayat", []);

  const aktivitas = {
    aksi: aksi,
    detail: detail,
    pelaku: $("#uname")?.textContent.trim() || "Pengguna",
    waktu: new Date().toISOString()
  };

  riwayat.unshift(aktivitas);

  try {
    localStorage.setItem(
      "agenda_riwayat",
      JSON.stringify(riwayat.slice(0, 200))
    );
  } catch (e) {
    console.error("Riwayat aktivitas gagal disimpan", e);
  }
}
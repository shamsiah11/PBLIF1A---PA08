// Interaksi Agendom
// ---------------------------------------------------------------
// JavaScript di sini HANYA mengatur interaksi tampilan: buka/tutup
// pop-up, tampil/sembunyi form, konfirmasi, dan tombol export.
// Semua data (menyimpan, menghitung, menyaring, membuat tabel)
// dikerjakan oleh PHP.
// ---------------------------------------------------------------

// Klik
document.addEventListener("click", e => {
  // Buka pop-up: <button data-buka="id-elemen">
  const buka = e.target.closest("[data-buka]");
  if (buka) {
    const el = document.getElementById(buka.dataset.buka);
    if (el) el.hidden = false;
    return;
  }

  // Tutup pop-up: <button data-tutup>
  const tutup = e.target.closest("[data-tutup]");
  if (tutup) {
    const overlay = tutup.closest(".detail-overlay");
    if (overlay) overlay.hidden = true;
    return;
  }

  // Klik area gelap di luar kotak pop-up
  if (e.target.classList && e.target.classList.contains("detail-overlay")) {
    e.target.hidden = true;
    return;
  }

  // Tampil/sembunyi elemen: <button data-toggle="id1,id2">
  const toggle = e.target.closest("[data-toggle]");
  if (toggle) {
    toggle.dataset.toggle.split(",").forEach(id => {
      const el = document.getElementById(id.trim());
      if (el) el.hidden = !el.hidden;
    });
    if (toggle.dataset.fokus) {
      const f = document.getElementById(toggle.dataset.fokus);
      if (f && !f.closest("[hidden]")) f.focus();
    }
    return;
  }

  // Menu hamburger (layar kecil)
  const menu = e.target.closest("[data-menu]");
  if (menu) {
    const terbuka = document.body.classList.toggle("nav-open");
    menu.setAttribute("aria-expanded", terbuka);
    return;
  }

  // Tampilkan/sembunyikan kata sandi
  if (e.target.id === "tp") {
    const p = document.getElementById("lp");
    const tampil = p.type === "password";
    p.type = tampil ? "text" : "password";
    e.target.textContent = tampil ? "Sembunyikan" : "Tampilkan";
    return;
  }

  // Cetak
  if (e.target.closest("[data-cetak]")) {
    window.print();
    return;
  }

  // Export laporan dari tabel yang sedang tampil
  const ex = e.target.closest("[data-export]");
  if (ex) {
    if (ex.dataset.export === "pdf") exportPDF();
    else exportExcel();
  }
});

// Konfirmasi sebelum form dikirim: <form data-konfirmasi="..."> atau <button data-konfirmasi="...">
document.addEventListener("submit", e => {
  const tombol = e.submitter;
  const pesan = (tombol && tombol.dataset.konfirmasi) || e.target.dataset.konfirmasi;
  if (pesan && !confirm(pesan)) e.preventDefault();
});

// Perubahan isian
document.addEventListener("change", e => {
  // Filter yang langsung diterapkan: <select data-auto>
  if (e.target.matches("[data-auto]") && e.target.form) {
    e.target.form.submit();
    return;
  }

  // Pilihan "Kategori baru" memunculkan kolom nama kategori
  if (e.target.matches("[data-kategori-baru]")) {
    const kolom = document.getElementById("kbaru");
    if (kolom) {
      kolom.hidden = e.target.value !== "__baru";
      if (!kolom.hidden) kolom.focus();
    }
  }
});

// Pesan singkat (toast) hilang sendiri
const toast = document.getElementById("toast");
if (toast && toast.classList.contains("s")) {
  setTimeout(() => { toast.className = ""; }, 2200);
}

// Export: membaca tabel Laporan yang sudah ditampilkan PHP
function exportExcel() {
  if (!window.XLSX) {
    alert("Library Excel belum berhasil dimuat. Periksa koneksi internet.");
    return;
  }
  const tabel = document.getElementById("tabelLaporanTabel");
  const wb = XLSX.utils.table_to_book(tabel, { sheet: "Laporan" });
  XLSX.writeFile(wb, "Laporan_Kegiatan.xlsx");
}

function exportPDF() {
  if (!window.jspdf) {
    alert("Library PDF belum berhasil dimuat. Periksa koneksi internet.");
    return;
  }
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({ orientation: "landscape" });

  doc.setFontSize(16);
  doc.text("Laporan Kegiatan Organisasi", 14, 20);
  doc.autoTable({
    html: "#tabelLaporanTabel",
    startY: 30,
    styles: { fontSize: 8 }
  });
  doc.save("Laporan_Kegiatan.pdf");
}

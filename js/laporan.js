// Laporan
// Filter periode
let lapMulai = "";
let lapSelesai = "";


function laporan() {
  const L = laporanTerfilter();
  const T = k => Object.values(hadir[k] || {});

  const tot = HDR.map(s =>
    L.reduce((a, k) => a + T(k.id).filter(v => v === s).length, 0)
  );

  const totalPeserta = L.reduce((a, k) => a + T(k.id).length, 0);

  // Ringkasan
  $("#totalKegiatan").textContent = L.length;
  $("#totalPeserta").textContent = totalPeserta;
  $("#totalHadir").textContent = tot[0];
  $("#totalIzin").textContent = tot[1];
  $("#totalAlpa").textContent = tot[2];

  // Filter tanggal
  $("#lapMulai").value = lapMulai;
  $("#lapSelesai").value = lapSelesai;

  $("#lapMulai").onchange = ubahPeriode;
  $("#lapSelesai").onchange = ubahPeriode;

  // Isi tabel
  $("#tabelLaporan").innerHTML = L.length
    ? L.map(k => {
        const t = T(k.id);
        const c = s => t.filter(v => v === s).length;

        return `
          <tr>
            <td>${esc(k.nama)}</td>
            <td>${tgl(k.tanggal)}</td>
            <td><span class="tag ${k.status}">${esc(k.status)}</span></td>
            <td>${t.length}</td>
            <td>${c("Hadir")}</td>
            <td>${c("Izin")}</td>
            <td>${c("Alpa")}</td>
            <td>${t.length ? Math.round(c("Hadir") / t.length * 100) + "%" : "-"}</td>
          </tr>
        `;
      }).join("")
    : `<tr><td colspan="8" class="empty">Tidak ada laporan pada periode ini.</td></tr>`;
}

// Filter berdasarkan tanggal
function laporanTerfilter() {
  return [...data]
    .filter(k =>
      (!lapMulai || k.tanggal >= lapMulai) &&
      (!lapSelesai || k.tanggal <= lapSelesai)
    )
    .sort((a, b) => a.tanggal.localeCompare(b.tanggal));
}

// Ubah periode
function ubahPeriode() {
  const mulai = $("#lapMulai").value;
  const selesai = $("#lapSelesai").value;

  if (mulai && selesai && selesai < mulai) {
    alert("Tanggal akhir tidak boleh lebih awal dari tanggal awal.");
    $("#lapSelesai").value = lapSelesai;
    return;
  }

  lapMulai = mulai;
  lapSelesai = selesai;
  laporan();
}
function resetPeriode() {
  lapMulai = "";
  lapSelesai = "";
  laporan();
}

// Reset periode
function resetPeriode() {
  lapMulai = "";
  lapSelesai = "";
  laporan();
}

function toggleExport() {
    const menu = document.getElementById("exportOptions");
    menu.hidden = !menu.hidden;
}

// Mengambil data laporan
function dataLaporan() {
   const L = laporanTerfilter();

    return L.map(k => {
        const t = Object.values(hadir[k.id] || {});
        const count = s => t.filter(v => v === s).length;

        return {
            Kegiatan: k.nama,
            Tanggal: tgl(k.tanggal),
            Status: k.status,
            Peserta: t.length,
            Hadir: count("Hadir"),
            Izin: count("Izin"),
            Alpa: count("Alpa"),
            Kehadiran: t.length
                ? Math.round(count("Hadir") / t.length * 100) + "%"
                : "-"
        };
    });
}

// Export Excel
function exportExcel() {
    const ws = XLSX.utils.json_to_sheet(dataLaporan());
    const wb = XLSX.utils.book_new();

    XLSX.utils.book_append_sheet(wb, ws, "Laporan");

    XLSX.writeFile(wb, "Laporan_Kegiatan.xlsx");
}

// Export PDF
function exportPDF() {
  if (!window.jspdf) {
    alert("Library PDF belum berhasil dimuat. Periksa koneksi internet.");
    return;
  }

  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({ orientation: "landscape" });

  const laporanData = dataLaporan();

  doc.setFontSize(16);
  doc.text("Laporan Kegiatan Organisasi", 14, 20);

  doc.autoTable({
    startY: 30,
    head: [[
      "Kegiatan", "Tanggal", "Status", "Peserta",
      "Hadir", "Izin", "Alpa", "Kehadiran"
    ]],
    body: laporanData.map(x => [
      x.Kegiatan, x.Tanggal, x.Status, x.Peserta,
      x.Hadir, x.Izin, x.Alpa, x.Kehadiran
    ]),
    styles: { fontSize: 8 }
  });

  doc.save("Laporan_Kegiatan.pdf");
}
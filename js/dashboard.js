
function dashboard() {
  updateStatusOtomatis();

  const t = today();
  const bln = t.slice(0, 7);

  const upc = data
    .filter(x => x.tanggal >= t && x.status !== "Batal")
    .sort((a, b) => a.tanggal.localeCompare(b.tanggal))
    .slice(0, 5);

  const riwayat = ld("agenda_riwayat", []);

  // Statistik dashboard
  $("#jumlahBulan").textContent =
    data.filter(x => x.tanggal.startsWith(bln)).length;

  $("#jumlahPeserta").textContent =
    data.reduce((a, x) => a + pc(x), 0);

  $("#jumlahSelesai").textContent =
    data.filter(x => x.status === "Selesai").length;

  // Agenda terdekat
  $("#agendaTerdekat").innerHTML = upc.map(x => `
    <tr>
      <td>${tgl(x.tanggal)}</td>
      <td>${esc(x.nama)}</td>
      <td>${esc(x.lokasi)}</td>
    </tr>
  `).join("");

  $("#agendaKosong").hidden = upc.length > 0;

  // Aktivitas terbaru
  $("#jumlahAktivitas").textContent =
    `${riwayat.length} aktivitas`;

  $("#daftarAktivitas").innerHTML = riwayat.length
    ? `
      <div style="max-height:300px;overflow-y:auto">
        ${riwayat.map(x => `
          <div style="padding:12px 0;border-bottom:1px solid var(--bd)">
            <b>${esc(x.aksi)}</b>
            <div>${esc(x.detail)}</div>
            <small class="mu">
              ${esc(x.pelaku)} •
              ${new Date(x.waktu).toLocaleString("id-ID")}
            </small>
          </div>
        `).join("")}
      </div>
    `
    : `<div class="empty">Belum ada aktivitas yang tercatat.</div>`;
}

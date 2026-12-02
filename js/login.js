// Login
// Dimuat terakhir

// Akun contoh
const USERS = window.AGENDOM_USERS || [];
function sesi() { try { return localStorage.getItem("agenda_sesi") || sessionStorage.getItem("agenda_sesi") } catch (e) { return null } }
// Auto logout
const BATAS_WAKTU = 30 * 60 * 1000; // 30 menit
let timerLogout;

function mulaiTimer() {
  clearTimeout(timerLogout);

  timerLogout = setTimeout(() => {
    logout(true, false);
  }, BATAS_WAKTU);
}

function resetTimer() {
  if (!document.body.classList.contains("out")) {
    mulaiTimer();
  }
}

// Login dan Logout
function masuk(a) {
  ROLE = a.r;
  document.body.classList.remove("out");

  $("#uname").textContent =
    a.r === "user" ? "Mahasiswa" : a.n;

  mulaiTimer();
  go("dashboard");
}

function logout(A = false, O = true) {
  const L = !document.body.classList.contains("out");

  const F = L && (A || O);

  if (!F) return;

  clearTimeout(timerLogout);

  try {
    localStorage.removeItem("agenda_sesi");
    sessionStorage.removeItem("agenda_sesi");
  } catch (e) { }

  ROLE = "admin";
  document.body.classList.add("out");
  $("#lf").reset();

  if (A) {
    $("#lerr").textContent = "Sesi telah berakhir. Silakan masuk kembali.";
  } else {
    $("#lerr").textContent = "";
  }
  $("#lu").focus();
}

// Deteksi aktivitas pengguna
["mousemove", "mousedown", "keydown", "click",
 "scroll", "touchstart"].forEach(event => {
  document.addEventListener(event, resetTimer);
});
if ($("#tp")) $("#tp").onclick = () => { const p = $("#lp"), s = p.type === "password"; p.type = s ? "text" : "password"; $("#tp").textContent = s ? "Sembunyikan" : "Tampilkan" };

$("#lf").addEventListener("submit", e => {
  e.preventDefault();

  const u = $("#lu").value.trim().toLowerCase();
  const p = $("#lp").value;
  const err = $("#lerr");

  if (!u || !p) {
    err.textContent = "Isi nama pengguna dan kata sandi.";
    return;
  }

  const a = USERS.find(
    x => x.u === u && x.p === p
  );

  if (!a) {
    err.textContent = "Nama pengguna atau kata sandi salah.";
    return;
  }

  try {
    const penyimpanan = $("#lr").checked
      ? localStorage
      : sessionStorage;

    penyimpanan.setItem("agenda_sesi", a.u);
  } catch (e) {
    console.error("Sesi gagal disimpan", e);
  }

  masuk(a);
});

// Pulihkan sesi saat halaman dibuka / di-refresh
const s0 = USERS.find(x => x.u === sesi());
if (s0) {
  masuk(s0);
} else {
  document.body.classList.add("out");
  render();
}

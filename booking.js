
/* =========================================
   BOOKING SYSTEM - OMAH NOTO CIJERUK
   MIDTRANS PAYMENT INTEGRATION
========================================= */

const hargaPaket = {
  weekday: 1000000,
  weekend: 1300000,
  holiday: 1500000,
};

const namaPaket = {
  weekday: "Weekday",
  weekend: "Weekend",
  holiday: "Holiday",
};

/* ELEMENT HTML */

const form = document.getElementById("bookingForm");

const namaInput = document.getElementById("nama");
const whatsappInput = document.getElementById("whatsapp");
const checkinInput = document.getElementById("checkin");
const checkoutInput = document.getElementById("checkout");
const jumlahTamuInput = document.getElementById("jumlahTamu");
const paketInput = document.getElementById("paket");
const catatanInput = document.getElementById("catatan");

const summaryNama = document.getElementById("summaryNama");
const summaryCheckin = document.getElementById("summaryCheckin");
const summaryCheckout = document.getElementById("summaryCheckout");
const summaryTamu = document.getElementById("summaryTamu");
const summaryPaket = document.getElementById("summaryPaket");
const summaryTotal = document.getElementById("summaryTotal");

const tombolBooking = form.querySelector('button[type="submit"]');

/* FORMAT RUPIAH */

function formatRupiah(angka) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0,
  }).format(angka);
}

/* FORMAT TANGGAL */

function formatTanggal(tanggal) {
  if (!tanggal) return "-";

  const [tahun, bulan, hari] = tanggal.split("-");
  const date = new Date(Number(tahun), Number(bulan) - 1, Number(hari));

  return date.toLocaleDateString("id-ID", {
    day: "numeric",
    month: "long",
    year: "numeric",
  });
}

/* TANGGAL LOKAL */

function tanggalLokal(date = new Date()) {
  const tahun = date.getFullYear();
  const bulan = String(date.getMonth() + 1).padStart(2, "0");
  const hari = String(date.getDate()).padStart(2, "0");

  return `${tahun}-${bulan}-${hari}`;
}

/* PENGATURAN TANGGAL */

checkinInput.min = tanggalLokal();

checkinInput.addEventListener("change", function () {
  const tanggalCheckin = checkinInput.value;

  checkoutInput.min = tanggalCheckin || tanggalLokal();

  if (checkoutInput.value && checkoutInput.value <= tanggalCheckin) {
    checkoutInput.value = "";
  }

  updateRingkasan();
});

checkoutInput.addEventListener("change", updateRingkasan);

/* HITUNG MALAM */

function hitungMalam(checkin, checkout) {
  if (!checkin || !checkout) return 0;

  const masuk = new Date(checkin + "T00:00:00");
  const keluar = new Date(checkout + "T00:00:00");

  const selisih = keluar.getTime() - masuk.getTime();

  const malam = Math.round(selisih / (1000 * 60 * 60 * 24));

  return malam > 0 ? malam : 0;
}

/* HITUNG TOTAL */

function hitungTotal() {
  const paket = paketInput.value;
  const malam = hitungMalam(checkinInput.value, checkoutInput.value);

  if (!paket || !hargaPaket[paket] || malam === 0) {
    return 0;
  }

  return hargaPaket[paket] * malam;
}

/* UPDATE RINGKASAN */

function updateRingkasan() {
  const nama = namaInput.value.trim();
  const checkin = checkinInput.value;
  const checkout = checkoutInput.value;
  const jumlahTamu = jumlahTamuInput.value;
  const paket = paketInput.value;

  summaryNama.textContent = nama || "-";
  summaryCheckin.textContent = formatTanggal(checkin);
  summaryCheckout.textContent = formatTanggal(checkout);
  summaryTamu.textContent = `${jumlahTamu || 1} Orang`;
  summaryPaket.textContent = namaPaket[paket] || "-";
  summaryTotal.textContent = formatRupiah(hitungTotal());
}

/* EVENT INPUT */

namaInput.addEventListener("input", updateRingkasan);
jumlahTamuInput.addEventListener("input", updateRingkasan);
paketInput.addEventListener("change", updateRingkasan);

/* BACA PAKET DARI URL */

const parameterURL = new URLSearchParams(window.location.search);
const paketURL = parameterURL.get("paket");

if (hargaPaket[paketURL]) {
  paketInput.value = paketURL;
}

/* PROSES BOOKING DAN MIDTRANS */

form.addEventListener("submit", async function (event) {
  event.preventDefault();

  const nama = namaInput.value.trim();
  const whatsapp = whatsappInput.value.trim();
  const checkin = checkinInput.value;
  const checkout = checkoutInput.value;
  const jumlahTamu = Number(jumlahTamuInput.value);
  const paket = paketInput.value;
  const catatan = catatanInput.value.trim();

  // VALIDASI NAMA
  if (nama.length < 3) {
    alert("Nama lengkap minimal 3 karakter.");
    namaInput.focus();
    return;
  }

  // VALIDASI WHATSAPP
  if (!/^(\+62|62|0)[0-9]{8,13}$/.test(whatsapp)) {
    alert("Masukkan nomor WhatsApp yang valid.");
    whatsappInput.focus();
    return;
  }

  // VALIDASI TANGGAL
  if (!checkin || !checkout) {
    alert("Silakan pilih tanggal check-in dan check-out.");
    return;
  }

  if (checkin < tanggalLokal()) {
    alert("Tanggal check-in tidak boleh di masa lalu.");
    return;
  }

  if (checkout <= checkin) {
    alert("Tanggal check-out harus setelah check-in.");
    checkoutInput.focus();
    return;
  }

  // VALIDASI JUMLAH TAMU
  if (!Number.isInteger(jumlahTamu) || jumlahTamu < 1) {
    alert("Jumlah tamu minimal 1 orang.");
    jumlahTamuInput.focus();
    return;
  }

  // VALIDASI PAKET
  if (!hargaPaket[paket]) {
    alert("Silakan pilih paket menginap.");
    paketInput.focus();
    return;
  }

  const jumlahMalam = hitungMalam(checkin, checkout);
  const total = hitungTotal();

  if (jumlahMalam <= 0 || total <= 0) {
    alert("Periksa kembali tanggal dan pilihan paket.");
    return;
  }

  if (typeof window.snap === "undefined") {
    alert("Midtrans belum berhasil dimuat. Periksa koneksi internet dan Client Key.");
    return;
  }

  // KIRIM DATA KE PHP
  tombolBooking.disabled = true;
  tombolBooking.textContent = "Memproses Pemesanan...";

  try {
    const response = await fetch("api/buat_transaksi.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        nama,
        whatsapp,
        checkin,
        checkout,
        jumlahTamu,
        paket,
        catatan,
      }),
    });

    const hasil = await response.json();

    if (!response.ok || !hasil.success || !hasil.token) {
      throw new Error(hasil.message || "Gagal membuat transaksi.");
    }

    // BUKA PEMBAYARAN MIDTRANS
    window.snap.pay(hasil.token, {
      onSuccess: function (result) {
        alert(
          "Pembayaran berhasil diproses!\nKode Booking: " +
          hasil.kode_booking +
          "\nStatus akhir akan diperbarui melalui konfirmasi Midtrans."
        );
      },

      onPending: function () {
        alert(
          "Pembayaran masih menunggu.\nKode Booking: " +
          hasil.kode_booking
        );
      },

      onError: function () {
        alert("Pembayaran mengalami kesalahan. Silakan coba kembali.");
      },

      onClose: function () {
        alert(
          "Jendela pembayaran ditutup.\nKode Booking: " +
          hasil.kode_booking +
          "\nSilakan lanjutkan pembayaran jika belum selesai."
        );
      },
    });

  } catch (error) {
    console.error("Booking Error:", error);
    alert("Terjadi kesalahan: " + error.message);

  } finally {
    tombolBooking.disabled = false;
    tombolBooking.innerHTML = 'Lanjutkan Pemesanan <span>↗</span>';
  }
});

/* INISIALISASI */

updateRingkasan();

console.log("Booking System Omah Noto berhasil dijalankan!");

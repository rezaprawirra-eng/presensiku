// Scan QR lewat kamera (halaman beranda siswa)
var pemindai = null;

document.getElementById("tombolScan").addEventListener("click", function () {
  var kartu = document.getElementById("kartuScan");
  kartu.style.display = "block";
  kartu.scrollIntoView({behavior: "smooth"});

  // jika pustaka belum termuat atau kamera sudah berjalan, berhenti di sini
  if (pemindai || typeof Html5Qrcode === "undefined") return;

  pemindai = new Html5Qrcode("pembaca");
  pemindai.start({facingMode: "environment"}, {fps: 10, qrbox: 220}, function (hasil) {
    // QR terbaca: isi kolom kode lalu kirim otomatis
    pemindai.stop().then(function () {
      document.getElementById("kode").value = hasil.trim();
      document.getElementById("formKode").submit();
    });
  }).catch(function () {
    document.getElementById("pembaca").textContent = "Kamera tidak dapat diakses. Izinkan akses kamera dan buka lewat localhost atau HTTPS.";
  });
});
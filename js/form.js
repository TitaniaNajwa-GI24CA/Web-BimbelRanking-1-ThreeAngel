document.addEventListener("DOMContentLoaded", function () {

  const params = new URLSearchParams(window.location.search);
  const kelasParam = params.get("kelas");

  const paketMap = {
    "sd-reguler": {
      kelas: "SD Reguler",
      harga: 85000
    },
    "sd-exclusive": {
      kelas: "SD Exclusive",
      harga: 100000
    },
    "smp-reguler": {
      kelas: "SMP Reguler",
      harga: 120000
    },
    "sma-reguler": {
      kelas: "SMA Reguler",
      harga: 145000
    }
  };

  function formatRupiah(angka) {
    return "Rp " + angka.toLocaleString("id-ID");
  }

  if (kelasParam && paketMap[kelasParam]) {
    document.getElementById("kelas").value = paketMap[kelasParam].kelas;
    document.getElementById("harga").value = paketMap[kelasParam].harga;
    document.getElementById("hargaView").value =
      formatRupiah(paketMap[kelasParam].harga);
  }

});

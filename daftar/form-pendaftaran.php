<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Pendaftaran Bimbel</title>
  <link rel="stylesheet" href="../css/form.css">
</head>
<body>

<div class="form-container">
  <h2>Form Pendaftaran Bimbel</h2>

  <form action="proses-pendaftaran.php" method="POST">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label>Kelas</label>
    <input type="number" name="kls" required>

    <label>Sekolah</label>
    <input type="text" name="sekolah" required>

    <label>No WhatsApp</label>
    <input type="tel" name="wa" required>

    <label>Program</label>
    <input type="text" name="kelas" id="kelas" readonly>

    <label>Harga</label>
    <input type="text" id="hargaView" readonly>
    <input type="hidden" name="harga" id="harga">

    <label>Alamat</label>
    <textarea name="alamat" rows="4"></textarea>

    <button type="submit">Daftar Sekarang</button>
  </form>
</div>

<script src="../js/form.js"></script>
</body>
</html>

<?php
include "koneksi.php";

$nama    = isset($_GET['nama']) ? $_GET['nama'] : '';
$program = isset($_GET['program']) ? $_GET['program'] : '';
$bulan   = isset($_GET['bulan']) ? $_GET['bulan'] : '';

$daftarProgram = mysqli_query($koneksi, "SELECT * FROM tbl_program ORDER BY nama_program");

$sql = "
SELECT 
    p.id_pembayaran,
    s.nama_siswa,
    pr.nama_program,
    p.tanggal_pembayaran,
    p.bulan,
    p.status_pembayaran
FROM tbl_pembayaran p
LEFT JOIN tbl_siswa s ON p.id_siswa = s.id_siswa
LEFT JOIN tbl_program pr ON p.id_program = pr.id_program
WHERE 1=1
";

if ($nama != '') {
    $nama = mysqli_real_escape_string($koneksi, $nama);
    $sql .= " AND s.nama_siswa LIKE '%$nama%'";
}

if ($program != '') {
    $program = mysqli_real_escape_string($koneksi, $program);
    $sql .= " AND pr.id_program = '$program'";
}

if ($bulan != '') {
    $bulan = mysqli_real_escape_string($koneksi, $bulan);
    $sql .= " AND p.bulan = '$bulan'";
}

/* ORDER BY AMAN */
$sql .= " ORDER BY p.id_pembayaran DESC";

$query = mysqli_query($koneksi, $sql);

/* DEBUG JIKA QUERY GAGAL */
if (!$query) {
    die("<b>Query Error:</b><br>" . mysqli_error($koneksi));
}
?>

<style>
    :root{
        --blue:#0d6efd;
        --blue-mid:#0b5ed7;
        --blue-dark:#020617;
        --blue-soft:rgba(13,110,253,.22);
        --glow:rgba(13,110,253,.55);
        --line:rgba(255,255,255,.08);
    }
    .content-wrapper{
        background:linear-gradient(180deg,#f5f7fb,#eef2ff) !important;
    }
    .content-header h1{
        color:#0f172a;
        font-weight:700;
        margin-bottom:26px;
        padding-bottom:14px;
        border-bottom:2px solid var(--blue-soft);
        margin-top: 20px;
    }
    .card-minimal{
        background: linear-gradient(180deg, rgba(255,255,255,.85), rgba(13,110,253,.05));
        border-radius:16px;
        border:0px solid var(--line);
        box-shadow:0 0 35px var(--glow);
        position:relative;
        overflow:hidden;
    }
    .filter-header{
        margin-bottom:18px;
        padding-bottom:12px;
        border-bottom:1px solid var(--blue-soft);
    }
    .filter-header h5{
        color:#0d6efd;
        font-weight:600;
    }
    .form-control{
        background: rgba(255,255,255,.9);
        border:1px solid var(--blue-soft);
        color:#0f172a;
        border-radius:10px;
    }
    .form-control:focus{
        border-color:var(--blue);
        box-shadow:0 0 14px var(--glow);
        color:#fff;
        background:#020617;
    }
    .table{
        color:#0f172a;
        background:transparent !important;
    }
    .table thead th{
        background:linear-gradient(90deg, rgba(13,110,253,.95), rgba(11,94,215,.95)) !important;
        color:#fff;
        border:none !important;
        text-align:center;
        text-shadow:0 0 10px rgba(255,255,255,.35);
        box-shadow:0 0 18px var(--glow);
    }
    .table tbody tr{
        background: rgba(255,255,255,.85);
        transition:.25s;
    }
    .table td{
        border:1px solid var(--line) !important;
        background:transparent !important;
    }
    .table-hover tbody tr:hover{
        background:linear-gradient(90deg, rgba(58,129,235,.45), rgba(162,172,218,.95)) !important;
        box-shadow: inset 4px 0 0 var(--blue), 0 0 20px var(--glow);
    }
    .badge-active{
        display:inline-block;
        padding:3px 8px;
        background:#0d6efd;
        color:#fff;
        border-radius:8px;
        font-size:12px;
        font-weight:600;
    }
    .badge-nonactive{
        display:inline-block;
        padding:3px 8px;
        background:#ccc;
        color:#333;
        border-radius:8px;
        font-size:12px;
        font-weight:600;
    }
    /* =========================
        MODAL CARD STYLE
    ========================= */

    /* Modal content */
    .modal-content {
        background: rgba(255,255,255,0.95);
        border-radius: 26px;
        border: none;
        box-shadow:
            0 25px 60px rgba(0,0,0,0.18),
            0 0 45px rgba(90, 140, 255, 0.45); /* glow biru */
        overflow: hidden;
    }

    /* Header */
    .modal-header-center {
        background: linear-gradient(135deg, #9fb9f7ff, #5a8cff);
        color: #fff;
        text-align: center;
        justify-content: center;
        padding: 22px;
    }

    .modal-header-center .modal-title {
        font-size: 20px;
        font-weight: 700;
    }

    .modal-header-center .btn-close {
        position: absolute;
        right: 20px;
        top: 20px;
        filter: brightness(0) invert(1);
    }

    /* Body */
    .modal-glow {
        background: rgba(255,255,255,0.95);
        padding: 30px;
    }

    /* Footer */
    .modal-footer-center {
        background: transparent;
        justify-content: center;
        padding-bottom: 25px;
    }

    /* =========================
        FORM INPUT STYLE
    ========================= */
    .form-white {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #dbe4ff;
        padding: 12px 15px;
        font-size: 14px;
        box-shadow: inset 0 0 0 1px rgba(255,255,255,0.6);
        transition: all 0.3s ease;
    }

    .form-white:focus {
        border-color: #5a8cff;
        box-shadow:
            0 0 0 2px rgba(90,140,255,0.25),
            0 0 20px rgba(90,140,255,0.35);
        outline: none;
    }

    /* Label */
    .form-label {
        font-weight: 600;
        color: #2c2c2c;
        margin-bottom: 6px;
    }
    /* ICON GLOW */
    .bi{
        color:var(--blue);
        filter:drop-shadow(0 0 8px var(--glow));
    }
    .btn i{
        transition:.25s;
    }
    .btn:hover i{
        filter:drop-shadow(0 0 14px var(--glow));
    }
    /* =========================
    BUTTON SAVE
  ========================= */
  .btn-soft {
      background: linear-gradient(135deg, #9fb9f7ff, #5a8cff);
      border: none;
      color: #fff;
      font-weight: 600;
      border-radius: 16px;
      padding: 12px 35px;
      box-shadow: 0 10px 25px rgba(90,140,255,0.45);
      transition: all 0.3s;
  }

  .btn-soft:hover {
      transform: translateY(-2px);
      box-shadow: 0 0 30px rgba(90,140,255,0.65);
  }

  .page-animate table {
      animation: fadeUp 0.5s ease;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(12px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

  .card {
      animation: scaleIn 0.4s ease;
    }

    @keyframes scaleIn {
      from {
        opacity: 0;
        transform: scale(0.97);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }
    /* BUTTON SOFT */
    .btn-soft{
        background: linear-gradient(90deg,#ffffff,#f8fbff);
        border:1px solid var(--blue);
        color:var(--blue);
        border-radius:10px;
        font-weight:500;
        transition:.3s;
    }
    .btn-soft:hover{
        background: var(--blue);
        color:#fff;
        box-shadow:0 0 18px var(--blue-glow);
    }
</style>

<div class="content-wrapper">
<section class="content-header page-animate">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <h1><i class="bi bi-wallet2"></i> Data Pembayaran</h1>
    <button class="btn btn-soft" data-bs-toggle="modal" data-bs-target="#modalTambah">
      <i class="bi bi-plus-circle"></i> Tambah Data
    </button>
  </div>
</section>

<section class="content">
<div class="container-fluid">

<!-- FILTER -->
<div class="card card-minimal mb-4">
  <div class="card-body">
    <div class="filter-header">
      <h5><i class="bi bi-funnel"></i> Filter Pembayaran</h5>
    </div>
    <form method="GET" action="">
      <input type="hidden" name="menu" value="bayaran">
      <div class="row g-3">

        <div class="col-md-3">
          <input type="text" name="nama" class="form-control" placeholder="Nama Siswa" value="<?= htmlspecialchars($nama); ?>">
        </div>

        <div class="col-md-3">
          <select name="program" class="form-control">
            <option value="">Semua Program</option>
            <?php while($p=mysqli_fetch_assoc($daftarProgram)){ ?>
              <option value="<?= $p['id_program']; ?>" <?= ($program==$p['id_program']?'selected':''); ?>>
                <?= $p['nama_program']; ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-2">
          <select name="bulan" class="form-control">
            <option value="">Semua Bulan</option>
            <?php 
              $bulanList = ['JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER'];
              foreach($bulanList as $b){
                $sel = ($bulan==$b)?'selected':'';
                echo "<option value='$b' $sel>$b</option>";
              }
            ?>
          </select>
        </div>

        <div class="col-md-2">
          <button class="btn btn-soft w-100" type="submit">
            <i class="bi bi-search"></i> Filter
          </button>
        </div>

      </div>
    </form>
  </div>
</div>

<!-- TABLE -->
<div class="card card-minimal">
  <div class="card-body table-responsive p-0">
    <table class="table table-hover table-bordered mb-0">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Siswa</th>
          <th>Program</th>
          <th>Tanggal Pembayaran</th>
          <th>Bulan</th>
          <th>Status Pembayaran</th>
          <th width="120">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($query && mysqli_num_rows($query) > 0) {
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama_siswa']); ?></td>
            <td><?= htmlspecialchars($row['nama_program']); ?></td>
            <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal_pembayaran'])); ?></td>
            <td class="text-center"><?= $row['bulan']; ?></td>
            <td class="text-center">
                <?php if ($row['status_pembayaran'] == 'LUNAS') { ?>
                    <span class="badge-active">LUNAS</span>
                <?php } else { ?>
                    <span class="badge-nonactive">BELUM</span>
                <?php } ?>
            </td>
            <td class="text-center">
                <button class="btn btn-warning btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEdit"
                        onclick="loadEdit('<?= $row['id_pembayaran']; ?>')">
                    <i class="bi bi-pencil-square"></i>
                </button>
                <button class="btn btn-danger btn-sm btn-hapus"
                        data-id="<?= $row['id_pembayaran']; ?>">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="7" class="text-center text-muted">
                Data pembayaran tidak ditemukan
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
  </div>
</div>

</div>
</section>
</div>

<!-- MODAL -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content card-minimal">
      <?php include "form_tambah_pembayaran.php"; ?>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" id="modalEditContent"></div>
  </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function loadEdit(id){
    fetch('data/bayaran/FormEditPembayaran.php?id_pembayaran=' + id)
        .then(res => res.text())
        .then(html => {
            document.getElementById('modalEditContent').innerHTML = html;
        });
}
</script>
<script>
document.querySelectorAll('.btn-hapus').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;

        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: "Data Pembayaran akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'data/bayaran/delete_pembayaran.php?id=' + id;
            }
        });
    });
});
</script>



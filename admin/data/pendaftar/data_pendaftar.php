<?php
include "koneksi.php";

$program = isset($_GET['program']) ? $_GET['program'] : '';
$kelas   = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$nama    = isset($_GET['nama']) ? $_GET['nama'] : '';

$sql = "SELECT * FROM tbl_pendaftaran WHERE 1=1";

if($program != ''){
    $sql .= " AND program = '".mysqli_real_escape_string($koneksi,$program)."'";
}
if($kelas != ''){
    $sql .= " AND kelas = '".mysqli_real_escape_string($koneksi,$kelas)."'";
}
if($nama != ''){
    $sql .= " AND nama_lengkap LIKE '%".mysqli_real_escape_string($koneksi,$nama)."%'";
}

$query = mysqli_query($koneksi,$sql);

if(!$query){
    die("Query Error : ".mysqli_error($koneksi));
}
?>

<style>
    /* =========================
      COLOR SYSTEM (TUTOR)
    ========================= */
    :root{
        --blue:#0d6efd;
        --blue-mid:#0b5ed7;
        --blue-dark:#020617;
        --blue-soft:rgba(13,110,253,.22);
        --glow:rgba(13,110,253,.55);
        --line:rgba(255,255,255,.08);
    }

    /* =========================
      CONTENT BACKGROUND
    ========================= */
    .content-wrapper{
        background:linear-gradient(180deg,#f5f7fb,#eef2ff) !important;
    }

    /* =========================
      PAGE TITLE
    ========================= */
    .content-header h1{
        color:#0f172a;
        font-weight:700;
        margin-bottom:26px;
        padding-bottom:14px;
        border-bottom:2px solid var(--blue-soft);
        margin-top: 20px; /* header turun sedikit */
    }

    /* =========================
      CARD (FILTER & TABLE)
    ========================= */
    .card-minimal{
        background: linear-gradient(
          180deg,
          rgba(255,255,255,.85),
          rgba(13,110,253,.05)
        );
        border-radius:16px;
        border:0px solid var(--line);
        box-shadow:0 0 35px var(--glow);
        position:relative;
        overflow:hidden;
    }

    /* FILTER HEADER */
    .filter-header{
        margin-bottom:18px;
        padding-bottom:12px;
        border-bottom:1px solid var(--blue-soft);
    }

    .filter-header h5{
        color:#0d6efd;
        font-weight:600;
    }

    /* FORM CONTROL */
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

    /* TABLE */
    .table{
        color:#0f172a;
        background:transparent !important;
    }
    .table thead th{
        background:linear-gradient(
            90deg,
            rgba(13,110,253,.95),
            rgba(11,94,215,.95)
        ) !important;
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
        background:linear-gradient(
            90deg,
            rgba(58, 129, 235, 0.45),
            rgba(162, 172, 218, 0.95)
        ) !important;
        box-shadow:
            inset 4px 0 0 var(--blue),
            0 0 20px var(--glow);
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

    /* BADGE STATUS */
    .badge-active{
        border:1px solid #22c55e;
        color:#22c55e;
        padding:6px 14px;
        border-radius:20px;
        background:#ecfdf5;
    }
    .badge-nonactive{
        border:1px solid #ef4444;
        color:#ef4444;
        padding:6px 14px;
        border-radius:20px;
        background:#fef2f2;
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

<div class="content-wrapper .page-animate">
<!-- ================= HEADER ================= -->
<section class="content-header">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <h1><i class="bi bi-people-fill"></i> Data Pendaftar</h1>
    <button class="btn btn-soft" data-bs-toggle="modal" data-bs-target="#modalTambah">
      <i class="bi bi-plus-circle"></i> Tambah Pendaftar
    </button>
  </div>
</section>

<section class="content">
<div class="container-fluid">

<!-- ================= FILTER ================= -->
<div class="card card-minimal mb-4">
  <div class="card-body">
    <div class="filter-header">
      <h5><i class="bi bi-funnel"></i> Filter Pendaftar</h5>
    </div>
    <form method="GET">
      <input type="hidden" name="menu" value="pendaftar">
      <div class="row g-3">

        <div class="col-md-3">
          <input type="text" name="nama" class="form-control"
            placeholder="Nama"
            value="<?= htmlspecialchars($nama); ?>">
        </div>

        <div class="col-md-3">
          <select name="program" class="form-control">
            <option value="">Semua Program</option>
            <?php
            $list = array('SD Reguler','SD Exclusive','SMP Reguler','SMA Reguler');
            foreach($list as $p){
              $sel = ($program==$p)?'selected':'';
              echo "<option $sel>$p</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-2">
          <input type="text" name="kelas" class="form-control"
            placeholder="Kelas"
            value="<?= htmlspecialchars($kelas); ?>">
        </div>

        <div class="col-md-2">
          <button class="btn btn-soft w-100">
            <i class="bi bi-search"></i> Filter
          </button>
        </div>

      </div>
    </form>
  </div>
</div>

<!-- ================= TABLE ================= -->
<div class="card card-minimal">
  <div class="card-body table-responsive p-0">
    <table class="table table-hover table-bordered mb-0">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th>Program</th>
          <th>Sekolah</th>
          <th>No WA</th>
          <th>Biaya</th>
          <th>Alamat</th>
          <th>Tanggal</th>
          <th width="120">Aksi</th>
        </tr>
      </thead>
      <tbody>

      <?php if(mysqli_num_rows($query)>0){
        $no=1;
        while($row=mysqli_fetch_assoc($query)){ ?>
        <tr>
          <td class="text-center"><?= $no++; ?></td>
          <td><?= $row['nama_lengkap']; ?></td>
          <td class="text-center"><?= $row['kelas']; ?></td>
          <td><?= $row['program']; ?></td>
          <td><?= $row['sekolah']; ?></td>
          <td><?= $row['no_wa']; ?></td>
          <td class="text-center">
            Rp <?= number_format($row['harga'],0,',','.'); ?>
          </td>
          <td><?= $row['alamat']; ?></td>
          <td class="text-center">
            <?= date('d-m-Y',strtotime($row['tanggal_daftar'])); ?>
          </td>
          <td class="text-center">
            <button class="btn btn-warning btn-sm"
              data-bs-toggle="modal"
              data-bs-target="#modalEdit"
              onclick="loadEdit('<?= $row['id_pendaftaran']; ?>')">
              <i class="bi bi-pencil-square"></i>
            </button>
            <button class="btn btn-danger btn-sm btn-hapus"
              data-id="<?= $row['id_pendaftaran']; ?>">
              <i class="bi bi-trash"></i>
            </button>
          </td>
        </tr>
      <?php } } else { ?>
        <tr>
          <td colspan="8" class="text-center text-muted">
            Data pendaftar tidak ditemukan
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

<!-- ================= MODAL ================= -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content card-minimal">
      <?php include "form_tambah_pendaftar.php"; ?>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" id="modalEditContent"></div>
  </div>
</div>

<!-- ================= SCRIPT ================= -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function loadEdit(id){
  fetch('data/pendaftar/form_edit_pendaftar.php?id=' + id)
    .then(res => res.text())
    .then(html => {
      document.getElementById('modalEditContent').innerHTML = html;
    });
}

document.querySelectorAll('.btn-hapus').forEach(btn=>{
  btn.addEventListener('click',function(){
    const id=this.dataset.id;
    Swal.fire({
      title:'Yakin hapus data?',
      text:'Data pendaftar akan dihapus permanen!',
      icon:'warning',
      showCancelButton:true,
      confirmButtonText:'Ya, hapus!',
      cancelButtonText:'Batal'
    }).then((result)=>{
      if(result.isConfirmed){
        window.location.href='data/pendaftar/delete_pendaftar.php?id='+id;
      }
    });
  });
});
</script>

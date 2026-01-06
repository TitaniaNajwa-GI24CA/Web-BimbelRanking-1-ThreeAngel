<?php
include "koneksi.php";

$showModal = false;
$lastRow = null;

$siswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa ORDER BY nama_siswa");
$mapel = mysqli_query($koneksi, "SELECT * FROM tbl_mapel ORDER BY nama_mapel");

if(isset($_POST['submit_nilai'])){
    $id_siswa   = $_POST['siswa'];
    $id_mapel   = $_POST['mapel'];
    $semester   = $_POST['semester'];
    $tahun      = $_POST['tahun'];
    $nilai      = $_POST['nilai'];

    $sql_insert = "INSERT INTO tbl_nilai (id_siswa, id_mapel, semester, tahun_ajaran, nilai)
                   VALUES ('$id_siswa','$id_mapel','$semester','$tahun','$nilai')";

    if(mysqli_query($koneksi, $sql_insert)){
        $last_id = mysqli_insert_id($koneksi);
        $result = mysqli_query($koneksi, "
            SELECT n.*, s.nama_siswa, m.nama_mapel
            FROM tbl_nilai n
            LEFT JOIN tbl_siswa s ON n.id_siswa = s.id_siswa
            LEFT JOIN tbl_mapel m ON n.id_mapel = m.id_mapel
            WHERE n.id_nilai='$last_id'
            LIMIT 1
        ");
        if($result && mysqli_num_rows($result)>0){
            $lastRow = mysqli_fetch_assoc($result);
            $showModal = true;
            $alert = "success";
            $msg = "Nilai berhasil disimpan!";
        }
    } else {
        $alert = "error";
        $msg = "Terjadi kesalahan: ".mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Input Nilai Siswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    body { font-family: 'Segoe UI', sans-serif; background:#fff; }

    .input-card {
        background: linear-gradient(135deg, #9fb9f7ff, #5a8cff);
        border-radius: 18px; padding:32px; width:100%; max-width:500px;
        color:#fff; margin:50px auto;
        box-shadow:0 0 20px rgba(30,144,255,0.6),0 0 45px rgba(0,191,255,0.5);
        animation: glow 2s infinite alternate; 
    }

    @keyframes glow {
        from { box-shadow:0 0 15px rgba(30,144,255,0.6),0 0 30px rgba(0,191,255,0.4); }
        to   { box-shadow:0 0 30px rgba(30,144,255,0.9),0 0 60px rgba(0,191,255,0.7); }
    }

    .form-control,.form-select { border-radius:10px; margin-bottom:15px; }
    .btn-submit {
        background: #ffffff; color: #0c4279ff;
        width:100%; padding:12px 0; border-radius:12px; font-weight:600;border:none; transition: all 0.3s ease;
        box-shadow: 0 0 12px rgba(255,255,255,0.7);
    }
    .btn-submit:hover {  
        background: #f0f8ff;
        color: #0d6efd;
        transform: translateY(-2px);
        box-shadow:
            0 0 20px rgba(255,255,255,0.9),
            0 0 40px rgba(255,255,255,0.7); }

    .modal-bg {
        display:none; position:fixed; top:0; left:0; width:100%; height:100%;
        background:rgba(0,0,0,0.4); backdrop-filter: blur(5px); z-index:1000;
        justify-content:center; align-items:center;
    }

    /* Modal card */
    .modal-card {
        background: linear-gradient(135deg,#b0e0e6,#87cefa);
        color:#000080; padding:30px; border-radius:18px; max-width:500px; width:90%;
        box-shadow:0 0 25px rgba(0,191,255,0.5); position:relative;
    }

    .modal-card h4 { text-align:center; margin-bottom:20px; }
    .modal-card p { margin-bottom:10px; font-weight:500; font-size:16px; }

    /* Close button */
    .modal-close {
        position:absolute; top:15px; right:15px; font-size:22px; color:#1e90ff;
        cursor:pointer; font-weight:bold;
    }
    .modal-close:hover { color:#007fff; }

    /* Button back */
    .btn-back {
        display:block; width:100%; padding:12px 0; border-radius:12px;
        font-weight:600; background:#007fff; color:#fff; border:none;
        text-align:center; text-decoration:none; margin-top:15px;
        transition:0.3s;
    }
    .btn-back:hover { background:#1e90ff; box-shadow:0 0 14px rgba(135,206,250,0.7); }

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
    .page-animate {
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
</style>
</head>
<body>
<section class="page-animate">
<div class="input-card">
    <h4 class="text-center mb-4"><i class="bi bi-pencil-square"></i> <b>Input Nilai Siswa</b></h4>
    <form method="POST">
        <label class="form-label">Siswa</label>
        <select name="siswa" class="form-select" required>
            <option value="">-- Pilih Siswa --</option>
            <?php while($s=mysqli_fetch_assoc($siswa)){ ?>
                <option value="<?= $s['id_siswa']; ?>"><?= $s['id_siswa']." - ".$s['nama_siswa']; ?></option>
            <?php } ?>
        </select>

        <label class="form-label">Mata Pelajaran</label>
        <select name="mapel" class="form-select" required>
            <option value="">-- Pilih Mapel --</option>
            <?php while($m=mysqli_fetch_assoc($mapel)){ ?>
                <option value="<?= $m['id_mapel']; ?>"><?= $m['id_mapel']." - ".$m['nama_mapel']; ?></option>
            <?php } ?>
        </select>

        <label class="form-label">Semester</label>
        <select name="semester" class="form-select" required>
            <option value="">-- Pilih Semester --</option>
            <option value="Ganjil">Ganjil</option>
            <option value="Genap">Genap</option>
        </select>

        <label class="form-label">Tahun Ajaran</label>
        <input type="text" name="tahun" class="form-control" placeholder="Contoh: 2025/2026" required>

        <label class="form-label">Nilai</label>
        <input type="number" name="nilai" class="form-control" placeholder="0-100" min="0" max="100" required>

        <button type="submit" name="submit_nilai" class="btn-submit mt-3">
            <i class="bi bi-check-circle-fill"></i> Simpan Nilai
        </button>
    </form>
</div>
</section>

<!-- Modal rincian nilai -->
<?php
if($lastRow){
?>
<div class="modal-bg" id="modalRincian">
    <div class="modal-card">
        <span class="modal-close" id="closeModal">&times;</span>
        <h4><i class="bi bi-card-list"></i> Rincian Nilai</h4>
        <p><strong>Siswa:</strong> <?= $lastRow['id_siswa']." - ".$lastRow['nama_siswa']; ?></p>
        <p><strong>Mapel:</strong> <?= $lastRow['id_mapel']." - ".$lastRow['nama_mapel']; ?></p>
        <p><strong>Semester:</strong> <?= $lastRow['semester']; ?></p>
        <p><strong>Tahun Ajaran:</strong> <?= $lastRow['tahun_ajaran']; ?></p>
        <p><strong>Nilai:</strong> <?= $lastRow['nilai']; ?></p>
        <a href="#" class="btn-back" id="backInput"><i class="bi bi-arrow-left-circle-fill"></i> Kembali ke Input</a>
    </div>
</div>
<?php
} 
?>

<script>
<?php if($showModal){ ?>
Swal.fire({
    icon: 'success',
    title: '<?= $msg; ?>',
    showConfirmButton: false,
    timer: 1500
}).then(() => {
    document.getElementById('modalRincian').style.display = 'flex';
});

// Close modal
document.getElementById('closeModal').onclick = function(){
    document.getElementById('modalRincian').style.display = 'none';
};
document.getElementById('backInput').onclick = function(e){
    e.preventDefault();
    document.getElementById('modalRincian').style.display = 'none';
};
<?php } ?>
</script>

</body>
</html>

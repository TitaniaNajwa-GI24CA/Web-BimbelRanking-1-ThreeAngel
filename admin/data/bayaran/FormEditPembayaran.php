<?php
include "../../koneksi.php";

$id = isset($_GET['id_pembayaran']) ? $_GET['id_pembayaran'] : '';

$q = mysqli_query($koneksi, "
    SELECT 
        p.id_pembayaran,
        p.id_siswa,
        p.id_program,
        p.bulan,
        p.status_pembayaran,
        s.nama_siswa,
        pr.nama_program
    FROM tbl_pembayaran p
    LEFT JOIN tbl_siswa s ON p.id_siswa = s.id_siswa
    LEFT JOIN tbl_program pr ON p.id_program = pr.id_program
    WHERE p.id_pembayaran = '$id'
");

$data = mysqli_fetch_assoc($q);

$siswa   = mysqli_query($koneksi, "SELECT * FROM tbl_siswa ORDER BY nama_siswa");
$program = mysqli_query($koneksi, "SELECT * FROM tbl_program ORDER BY nama_program");
?>

<div class="modal-header modal-header-center border-0">
    <h5 class="modal-title">
        <i class="bi bi-pencil-square"></i> Edit Pembayaran
    </h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form action="data/bayaran/update_pembayaran.php" method="POST">
<input type="hidden" name="id_pembayaran" value="<?= $data['id_pembayaran']; ?>">

<div class="modal-body modal-glow">

    <div class="mb-3">
        <label class="form-label">Nama Siswa</label>
        <select name="id_siswa" class="form-control form-white" required>
            <?php while($s = mysqli_fetch_assoc($siswa)){ ?>
                <option value="<?= $s['id_siswa']; ?>"
                    <?= ($s['id_siswa']==$data['id_siswa'])?'selected':''; ?>>
                    <?= $s['nama_siswa']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Program</label>
        <select name="id_program" class="form-control form-white" required>
            <?php while($p = mysqli_fetch_assoc($program)){ ?>
                <option value="<?= $p['id_program']; ?>"
                    <?= ($p['id_program']==$data['id_program'])?'selected':''; ?>>
                    <?= $p['nama_program']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Bulan</label>
        <select name="bulan" class="form-control form-white" required>
            <?php
            $bulanList = ['JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER'];
            foreach($bulanList as $b){
                $sel = ($data['bulan']==$b)?'selected':'';
                echo "<option value='$b' $sel>$b</option>";
            }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Status Pembayaran</label>
        <select name="status_pembayaran" class="form-control form-white" required>
            <option value="pilih">--Pilih Status--</option>
            <option value="LUNAS" <?= ($data['status_pembayaran']=='LUNAS')?'selected':''; ?>>LUNAS</option>
            <option value="BELUM LUNAS" <?= ($data['status_pembayaran']=='BELUM LUNAS')?'selected':''; ?>>BELUM LUNAS</option>
        </select>
    </div>

</div>

<div class="modal-footer modal-footer-center border-0">
    <button type="submit" class="btn btn-soft w-100">
        <i class="bi bi-save"></i> Update Pembayaran
    </button>
</div>

</form>

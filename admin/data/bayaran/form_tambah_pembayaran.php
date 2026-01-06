<style>
  /* =========================
    MODAL CARD STYLE
  ========================= */

  .modal-content {
      background: rgba(255,255,255,0.95);
      border-radius: 26px;
      border: none;
      box-shadow:
          0 25px 60px rgba(0,0,0,0.18),
          0 0 45px rgba(90, 140, 255, 0.45);
      overflow: hidden;
  }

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

  .modal-glow {
      background: rgba(255,255,255,0.95);
      padding: 30px;
  }

  .modal-footer-center {
      background: transparent;
      justify-content: center;
      padding-bottom: 25px;
  }

  .form-white {
      background: #ffffff;
      border-radius: 14px;
      border: 1px solid #dbe4ff;
      padding: 12px 15px;
      font-size: 14px;
      transition: all 0.3s ease;
  }

  .form-white:focus {
      border-color: #5a8cff;
      box-shadow:
          0 0 0 2px rgba(90,140,255,0.25),
          0 0 20px rgba(90,140,255,0.35);
      outline: none;
  }

  .form-label {
      font-weight: 600;
      color: #2c2c2c;
      margin-bottom: 6px;
  }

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

  /* =========================
    SELECT / OPTION CLARITY
    ========================= */
        select.form-white {
            appearance: none;
            background-color: #ffffff;
            border: 2px solid #5a8cff;
            color: #0f172a;
            font-weight: 600;
            cursor: pointer;
            padding-right: 45px;
            background-image: 
                linear-gradient(45deg, transparent 50%, #5a8cff 50%),
                linear-gradient(135deg, #5a8cff 50%, transparent 50%);
            background-position:
                calc(100% - 22px) calc(50% - 4px),
                calc(100% - 17px) calc(50% - 4px);
            background-size: 6px 6px, 6px 6px;
            background-repeat: no-repeat;
        }

        input.form-white {
            appearance: none;
            background-color: #ffffff;
            border: 2px solid #5a8cff;
            color: #0f172a;
            font-weight: 600;
            padding-right: 45px;
            background-position:
                calc(100% - 22px) calc(50% - 4px),
                calc(100% - 17px) calc(50% - 4px);
            background-size: 6px 6px, 6px 6px;
            background-repeat: no-repeat;
        }

        /* Hover */
        select.form-white:hover {
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(90,140,255,.25);
        }

        /* Focus */
        select.form-white:focus {
            background-color: #f8fbff;
            color: #020617;
        }

        /* Option item */
        select.form-white option {
            background: #ffffff;
            color: #020617;
            font-weight: 500;
            padding: 10px;
        }

        /* Selected option */
        select.form-white option:checked {
            background: #5a8cff;
            color: #ffffff;
        }

        /* Disabled / placeholder */
        select.form-white option[value=""] {
            color: #94a3b8;
        }

</style>

<?php
include "koneksi.php";

$siswa   = mysqli_query($koneksi, "SELECT * FROM tbl_siswa ORDER BY nama_siswa");
$program = mysqli_query($koneksi, "SELECT * FROM tbl_program ORDER BY nama_program");
?>

<!-- HEADER -->
<div class="modal-header modal-header-center border-0">
  <h5 class="modal-title">
    <i class="bi bi-wallet2"></i> Tambah Pembayaran
  </h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<!-- FORM -->
<form action="data/bayaran/simpan_pembayaran.php" method="POST">
  <div class="modal-body modal-glow">

    <div class="mb-3">
      <label class="form-label">Nama Siswa</label>
      <select name="id_siswa" class="form-white w-100" required>
        <option value="">-- Pilih Siswa --</option>
        <?php while($s = mysqli_fetch_assoc($siswa)){ ?>
          <option value="<?= $s['id_siswa']; ?>">
            <?= $s['nama_siswa']; ?>
          </option>
        <?php } ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Program</label>
      <select name="id_program" class="form-white w-100" required>
        <option value="">-- Pilih Program --</option>
        <?php while($p = mysqli_fetch_assoc($program)){ ?>
          <option value="<?= $p['id_program']; ?>">
            <?= $p['nama_program']; ?>
          </option>
        <?php } ?>
      </select>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Bulan</label>
        <select name="bulan" class="form-white w-100" required>
          <option value="">-- Pilih Bulan --</option>
          <?php
            $bulanList = ['JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER'];
            foreach($bulanList as $b){
              echo "<option value='$b'>$b</option>";
            }
          ?>
        </select>
      </div>

      <div class="col-md-6 mb-3">
        <label class="form-label">Tahun</label>
        <input type="number" name="tahun" class="form-white w-100" value="<?= date('Y'); ?>" required>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Status Pembayaran</label>
      <select name="status_pembayaran" class="form-white w-100" required>
        <option value="pilih">--Pilih Status--</option>
        <option value="LUNAS">LUNAS</option>
        <option value="BELUM LUNAS">BELUM LUNAS</option>
      </select>
    </div>

  </div>

  <!-- FOOTER -->
  <div class="modal-footer border-0 modal-footer-center">
    <button type="submit" class="btn btn-soft w-100">
      <i class="bi bi-save"></i> Simpan
    </button>
  </div>
</form>
 
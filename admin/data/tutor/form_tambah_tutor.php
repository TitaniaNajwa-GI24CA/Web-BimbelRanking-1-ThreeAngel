<style>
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

  /* =========================
    RESPONSIVE
  ========================= */
  @media (max-width: 576px) {
      .modal-glow {
          padding: 22px;
      }
  }
</style>
<div class="modal-header modal-header-center border-0">
  <h5 class="modal-title">
    <i class="bi bi-person-plus"></i> Tambah Tutor
  </h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form action="data/tutor/simpan_tutor.php" method="POST">
  <div class="modal-body">

    <div class="mb-3">
      <label class="form-label">ID Tutor</label>
      <input type="text" name="id_tutor" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Nama Tutor</label>
      <input type="text" name="nama_tutor" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">No. Telepon</label>
      <input type="text" name="telp" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea name="alamat" class="form-control" rows="3" required></textarea>
    </div>

  </div>

  <div class="modal-footer border-0">
    <button type="submit" class="btn btn-soft w-100">
      <i class="bi bi-save"></i> Simpan
    </button>
  </div>
</form>

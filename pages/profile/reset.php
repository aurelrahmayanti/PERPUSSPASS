<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card card-dash bg-white shadow-sm p-4">
      <h5 class="mb-4 border-bottom pb-2">
        <i class="mdi mdi-lock-reset me-2 text-primary"></i>Reset Password
      </h5>
      
      <p class="text-muted small mb-4">
        Pastikan password baru Anda kuat dan mudah diingat. Gunakan kombinasi huruf, angka, dan simbol.
      </p>

      <form action="?page=profile&file=update-password" method="POST">
        <div class="mb-3">
          <label class="text-muted d-block small mb-1">PASSWORD SAAT INI</label>
          <div class="input-group">
            <span class="input-group-text bg-light border-0"><i class="mdi mdi-key-variant text-muted"></i></span>
            <input type="password" name="old_password" class="form-control bg-light border-0" placeholder="Masukkan password lama" required>
          </div>
        </div>

        <hr class="my-4 opacity-25">

        <div class="mb-3">
          <label class="text-muted d-block small mb-1">PASSWORD BARU</label>
          <div class="input-group">
            <span class="input-group-text bg-light border-0"><i class="mdi mdi-lock-outline text-muted"></i></span>
            <input type="password" name="new_password" class="form-control bg-light border-0" placeholder="Masukkan password baru" required>
          </div>
        </div>

        <div class="mb-4">
          <label class="text-muted d-block small mb-1">KONFIRMASI PASSWORD BARU</label>
          <div class="input-group">
            <span class="input-group-text bg-light border-0"><i class="mdi mdi-lock-check-outline text-muted"></i></span>
            <input type="password" name="confirm_password" class="form-control bg-light border-0" placeholder="Ulangi password baru" required>
          </div>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary rounded-pill px-4">
            <i class="mdi mdi-check-circle-outline"></i> Simpan Perubahan
          </button>
          <a href="?page=profile" class="btn btn-outline-secondary rounded-pill px-4">
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
</div>
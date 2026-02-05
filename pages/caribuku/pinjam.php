<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Form Peminjaman Buku</h4>
      <p class="card-description"> Silahkan lengkapi data untuk melakukan peminjaman </p>
      <hr>

      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="card bg-light">
            <div class="card-body text-center">
              <img src="assets/images/buku1.jpg" class="img-fluid rounded mb-3" style="max-height: 250px;" alt="Cover Buku">
              <h5 class="font-weight-bold">Bandung After Rain</h5>
              <p class="text-muted">Wulan Nur Amalia</p>
              <span class="badge badge-success">Tersedia: 12 Buku</span>
            </div>
          </div>
        </div>

        <div class="col-md-8">
          <form class="forms-sample">
            <div class="form-group row">
              <label for="idPinjam" class="col-sm-3 col-form-label">ID Transaksi</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" id="idPinjam" value="TRX-2024001" readonly>
              </div>
            </div>

            <div class="form-group row">
              <label for="namaPeminjam" class="col-sm-3 col-form-label">Nama Peminjam</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" id="namaPeminjam" placeholder="Masukkan nama lengkap">
              </div>
            </div>

            <div class="form-group row">
              <label for="tglPinjam" class="col-sm-3 col-form-label">Tanggal Pinjam</label>
              <div class="col-sm-9">
                <input type="date" class="form-control" id="tglPinjam" value="<?php echo date('Y-m-d'); ?>">
              </div>
            </div>

            <div class="form-group row">
              <label for="tglKembali" class="col-sm-3 col-form-label">Estimasi Kembali</label>
              <div class="col-sm-9">
                <input type="date" class="form-control" id="tglKembali">
                <small class="text-danger">*Maksimal peminjaman 7 hari</small>
              </div>
            </div>

            <div class="form-group row">
              <label for="catatan" class="col-sm-3 col-form-label">Catatan</label>
              <div class="col-sm-9">
                <textarea class="form-control" id="catatan" rows="3" placeholder="Opsional..."></textarea>
              </div>
            </div>

            <div class="mt-4">
              <button type="submit" class="btn btn-primary mr-2">Konfirmasi Pinjam</button>
              <a href="?page=caribuku" class="btn btn-light">Batal</a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
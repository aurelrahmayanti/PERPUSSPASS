<div class="card mt-4">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="card-title mb-0">Edit Informasi Buku</h4>
      <a href="?page=buku" class="btn btn-secondary btn-sm">Batal / Kembali</a>
    </div>
    <p class="card-description">Perbarui informasi spesifikasi dan ketersediaan buku di bawah ini.</p>
    <hr>

    <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
      <div class="row">
        <div class="col-md-4 text-center mb-4">
          <img src="assets/images/buku1.jpg" alt="Sampul Buku" class="img-fluid shadow-sm mb-3" style="border-radius: 8px; max-height: 350px; display: block; margin: 0 auto;">
          <div class="form-group">
            <label class="form-label fw-bold">Ganti Sampul Buku</label>
            <input type="file" class="form-control form-control-sm">
            <small class="text-muted">Format: JPG, PNG. Maks: 2MB</small>
          </div>
        </div>

        <div class="col-md-8">
          <div class="row g-3">
            <div class="col-md-12 mb-3">
              <label class="form-label fw-bold">Judul Buku</label>
              <input type="text" class="form-control" value="Bandung After Rain" name="judul">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Penulis</label>
              <input type="text" class="form-control" value="Wulan Nur Amalia" name="penulis">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">ID Buku</label>
              <input type="text" class="form-control bg-light" value="BK-2024-001" name="id_buku" readonly>
              <small class="text-muted font-italic">*ID Buku tidak dapat diubah</small>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Lokasi Rak</label>
              <select class="form-select" name="lokasi">
                <option value="Rak A-01" selected>Rak A-01</option>
                <option value="Rak A-02">Rak A-02</option>
                <option value="Rak B-01">Rak B-01</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Tahun Terbit</label>
              <input type="number" class="form-control" value="2024" name="tahun">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Kategori</label>
              <input type="text" class="form-control" value="Fiksi / Romansa" name="kategori">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Status Ketersediaan</label>
              <select class="form-select" name="status">
                <option value="Tersedia" selected>Tersedia</option>
                <option value="Dipinjam">Dipinjam</option>
                <option value="Hilang">Hilang</option>
              </select>
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label fw-bold">Sinopsis</label>
              <textarea class="form-control" rows="5" name="sinopsis">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</textarea>
            </div>
          </div>

          <div class="mt-4 border-top pt-3">
            <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
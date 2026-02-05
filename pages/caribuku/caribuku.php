<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Cari Koleksi Buku</h4>
      <p class="card-description"> Kelola dan temukan data buku perpustakaan </p>

      <div class="row mb-3">
        <div class="col-md-6">
          <div class="input-group">
            <input type="text" class="form-control" placeholder="Masukkan judul buku atau penulis..." aria-label="Cari Buku">
            <div class="input-group-append">
              <button class="btn btn-sm btn-primary" type="button">Cari</button>
            </div>
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr class="bg-light">
              <th> # </th>
              <th> Judul Buku </th>
              <th> Penulis </th>
              <th> Kategori </th>
              <th> Status Stok </th>
              <th> Lokasi Rak </th>
              <th> Aksi </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><img src="assets/images/buku1.jpg"></td>
              <td> <b>Bandung After Rain</b> </td>
              <td>  Wulan Nur Amalia </td>
              <td> Novel </td>
              <td>
                <div class="progress">
                  <div class="progress-bar bg-success" role="progressbar" style="width: 100%;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small>Tersedia (12)</small>
              </td>
              <td> A-01 </td>
              <td>
                <a href="?page=caribuku&file=detail" class="btn btn-info btn-sm">Detail</a>
                 <a href="?page=caribuku&file=pinjam" class="btn btn-info btn-sm">Pinjam</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
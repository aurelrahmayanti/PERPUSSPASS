
<div class="row">
  <div class="col-12 grid-margin">
    <div class="card shadow-sm border-0" style="border-radius: 15px;">
      <div class="card-body p-4">
        <h5 class="card-title font-weight-bold mb-4"><i class="mdi mdi-filter-variant mr-2 text-primary"></i> Filter Laporan</h5>
        <form class="row align-items-end">
          <div class="col-md-3 mb-3">
            <label class="text-muted small font-weight-bold text-uppercase">Dari Tanggal</label>
            <input type="date" class="form-control bg-light border-0">
          </div>
          <div class="col-md-3 mb-3">
            <label class="text-muted small font-weight-bold text-uppercase">Sampai Tanggal</label>
            <input type="date" class="form-control bg-light border-0">
          </div>
          <div class="col-md-3 mb-3">
            <label class="text-muted small font-weight-bold text-uppercase">Status Peminjaman</label>
            <select class="form-control bg-light border-0">
              <option>Semua Status</option>
              <option>Dipinjam</option>
              <option>Kembali</option>
              <option>Terlambat</option>
            </select>
          </div>
          <div class="col-md-3 mb-3">
            <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm">
              <i class="mdi mdi-magnify mr-1"></i> Filter Data
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12 grid-margin stretch-card">
    <div class="card shadow-sm border-0" style="border-radius: 15px;">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="card-title font-weight-bold mb-0">Data Histori Peminjaman</h5>
          <div>
            <button class="btn btn-outline-danger btn-sm font-weight-bold mr-2">
              <i class="mdi mdi-file-pdf mr-1"></i> Export PDF
            </button>
            <button class="btn btn-outline-success btn-sm font-weight-bold">
              <i class="mdi mdi-file-excel mr-1"></i> Export Excel
            </button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-hover border-bottom">
            <thead class="bg-light">
              <tr class="text-muted">
                <th>NO. TRANSAKSI</th>
                <th>TANGGAL</th>
                <th>PEMINJAM</th>
                <th>TOTAL BUKU</th>
                <th>JATUH TEMPO</th>
                <th>STATUS</th>
                <th class="text-center">AKSI</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="font-weight-bold">TRX-20260129-001</td>
                <td>29 Jan 2026</td>
                <td>
                  <span class="font-weight-bold">Ahmad Zulkarnaen</span><br>
                  <small class="text-muted">#LIB-2024-001</small>
                </td>
                <td class="text-center">2</td>
                <td>05 Feb 2026</td>
                <td><span class="badge badge-info px-3">DIPINJAM</span></td>
                <td class="text-center">
                  <button class="btn btn-light btn-sm text-primary border shadow-sm"><i class="mdi mdi-eye"></i></button>
                  <button class="btn btn-light btn-sm text-dark border shadow-sm"><i class="mdi mdi-printer"></i></button>
                </td>
              </tr>
              <tr>
                <td class="font-weight-bold">TRX-20260120-045</td>
                <td>20 Jan 2026</td>
                <td>
                  <span class="font-weight-bold">Siti Aminah</span><br>
                  <small class="text-muted">#LIB-2024-002</small>
                </td>
                <td class="text-center">1</td>
                <td>27 Jan 2026</td>
                <td><span class="badge badge-success px-3">KEMBALI</span></td>
                <td class="text-center">
                  <button class="btn btn-light btn-sm text-primary border shadow-sm"><i class="mdi mdi-eye"></i></button>
                  <button class="btn btn-light btn-sm text-dark border shadow-sm"><i class="mdi mdi-printer"></i></button>
                </td>
              </tr>
              <tr>
                <td class="font-weight-bold">TRX-20260115-012</td>
                <td>15 Jan 2026</td>
                <td>
                  <span class="font-weight-bold">Budi Setiawan</span><br>
                  <small class="text-muted">#LIB-2024-004</small>
                </td>
                <td class="text-center">3</td>
                <td>22 Jan 2026</td>
                <td><span class="badge badge-danger px-3">TERLAMBAT</span></td>
                <td class="text-center">
                  <button class="btn btn-light btn-sm text-primary border shadow-sm"><i class="mdi mdi-eye"></i></button>
                  <button class="btn btn-light btn-sm text-dark border shadow-sm"><i class="mdi mdi-printer"></i></button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        
      </div>
    </div>
  </div>
</div>

<style>
  /* Menyesuaikan badge warna agar lebih soft */
  .badge-info { background-color: #e3f2fd; color: #0d6efd; border: 1px solid #0d6efd; }
  .badge-success { background-color: #e8f5e9; color: #2e7d32; border: 1px solid #2e7d32; }
  .badge-danger { background-color: #ffebee; color: #d32f2f; border: 1px solid #d32f2f; }
  .table thead th { border-top: none; font-size: 11px; letter-spacing: 1px; }
  .page-link { border-radius: 5px; margin: 0 2px; border: none; background: #f8f9fa; color: #333; }
  .page-item.active .page-link { background: #4b49ac; color: white; }
</style>
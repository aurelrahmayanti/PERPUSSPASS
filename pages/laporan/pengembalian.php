<div class="row">
  <div class="col-12 grid-margin">
    <div class="card shadow-sm border-0" style="border-radius: 15px;">
      <div class="card-body p-4">
        
        
        <hr class="my-4">

        <form class="row align-items-end">
          <div class="col-md-3 mb-3">
            <label class="text-muted small font-weight-bold text-uppercase">Rentang Tanggal</label>
            <div class="input-group">
                <input type="date" class="form-control bg-light border-0">
                <div class="input-group-text bg-light border-0 text-muted">s/d</div>
                <input type="date" class="form-control bg-light border-0">
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <label class="text-muted small font-weight-bold text-uppercase">Kondisi Buku</label>
            <select class="form-control bg-light border-0">
              <option>Semua Kondisi</option>
              <option>Sangat Baik</option>
              <option>Rusak</option>
              <option>Hilang</option>
            </select>
          </div>
          <div class="col-md-4 mb-3">
            <button type="submit" class="btn btn-dark font-weight-bold px-4 shadow-sm" style="background: #2c3e50;">
              <i class="mdi mdi-filter mr-1"></i> Terapkan Filter
            </button>
            <button type="button" class="btn btn-outline-primary font-weight-bold px-4 ml-2" onclick="window.print()">
              <i class="mdi mdi-printer mr-1"></i> Cetak Laporan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card shadow-sm border-0 report-print-area" style="border-radius: 15px;">
      <div class="card-body p-4">
        <div class="print-only text-center mb-5">
            <h3 class="font-weight-bold">LAPORAN PENGEMBALIAN BUKU PERPUSTAKAAN</h3>
            <p class="mb-0">SMKS Pasundan Subang</p>
            <small>Jl. Pasundan No. 1, Subang, Jawa Barat</small>
            <hr>
        </div>

        <div class="table-responsive">
          <table class="table table-hover border">
            <thead class="bg-light">
              <tr class="text-center small font-weight-bold">
                <th>TGL KEMBALI</th>
                <th>NO. REFERENSI</th>
                <th class="text-left">ANGGOTA</th>
                <th class="text-left">JUDUL BUKU</th>
                <th>KONDISI</th>
                <th class="text-right">DENDA</th>
              </tr>
            </thead>
            <tbody>
              <tr class="text-center">
                <td>05/02/2026</td>
                <td class="font-weight-bold text-success">#RET-088</td>
                <td class="text-left">
                    <span class="font-weight-bold">Ahmad Zulkarnaen</span><br>
                    <small class="text-muted">#LIB-2024-001</small>
                </td>
                <td class="text-left">
                    <span>Laskar Pelangi</span>, <span>Filosofi Teras</span>
                </td>
                <td><span class="badge badge-outline-success">Sangat Baik</span></td>
                <td class="text-right font-weight-bold text-danger">Rp 5.000</td>
              </tr>
              <tr class="text-center">
                <td>04/02/2026</td>
                <td class="font-weight-bold text-success">#RET-087</td>
                <td class="text-left">
                    <span class="font-weight-bold">Siti Aminah</span><br>
                    <small class="text-muted">#LIB-2024-002</small>
                </td>
                <td class="text-left">Bumi Manusia</td>
                <td><span class="badge badge-outline-warning">Rusak Ringan</span></td>
                <td class="text-right font-weight-bold text-danger">Rp 15.000</td>
              </tr>
              <tr class="text-center">
                <td>03/02/2026</td>
                <td class="font-weight-bold text-success">#RET-086</td>
                <td class="text-left">
                    <span class="font-weight-bold">Budi Setiawan</span><br>
                    <small class="text-muted">#LIB-2024-004</small>
                </td>
                <td class="text-left">Ensiklopedia Sains Modern</td>
                <td><span class="badge badge-outline-danger">Hilang</span></td>
                <td class="text-right font-weight-bold text-danger">Rp 125.000</td>
              </tr>
            </tbody>
            <tfoot class="bg-light">
                <tr>
                    <td colspan="5" class="text-right font-weight-bold text-uppercase small">Total Penerimaan Denda</td>
                    <td class="text-right font-weight-bold text-success" style="font-size: 1.1rem;">Rp 145.000</td>
                </tr>
            </tfoot>
          </table>
        </div>

        <div class="print-only mt-5">
            <div class="row">
                <div class="col-8"></div>
                <div class="col-4 text-center">
                    <p>Subang, 05 Februari 2026</p>
                    <p class="mb-5">Kepala Perpustakaan,</p>
                    <br>
                    <p class="font-weight-bold text-underline">__________________________</p>
                    <p>NIP. 19820311 201001 1 002</p>
                </div>
            </div>
        </div>

      </div>
    </div>
  </div>
</div>

<style>
  /* Badge Styles */
  .badge-outline-success { color: #28a745; border: 1px solid #28a745; background: transparent; }
  .badge-outline-warning { color: #ffc107; border: 1px solid #ffc107; background: transparent; }
  .badge-outline-danger { color: #dc3545; border: 1px solid #dc3545; background: transparent; }
  
  /* Print Logic */
  .print-only { display: none; }
  
  @media print {
    body { background-color: #fff !important; }
    .no-print, nav, .sidebar, .btn, form, hr, .mdi-file-document-box { display: none !important; }
    .row, .col-12, .card, .card-body { padding: 0 !important; margin: 0 !important; border: none !important; box-shadow: none !important; }
    .print-only { display: block !important; }
    .table-responsive { overflow: visible !important; }
    .table { border: 1px solid #000 !important; width: 100% !important; }
    .table th, .table td { border: 1px solid #ddd !important; padding: 8px !important; color: #000 !important; }
    .badge { border: none !important; padding: 0 !important; font-weight: bold !important; }
  }
</style>
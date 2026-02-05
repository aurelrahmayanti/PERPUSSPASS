<div class="row">
  <div class="col-lg-4 grid-margin stretch-card">
    <div class="card shadow-sm border-0" style="border-radius: 15px;">
      <div class="card-body p-4">
        <h5 class="card-title font-weight-bold mb-4">Input Pengembalian</h5>
        
        <form>
          <div class="form-group mb-3">
            <label class="text-muted small font-weight-bold text-uppercase">Cari No. Transaksi / Anggota</label>
            <div class="input-group">
              <input type="text" class="form-control bg-light border-0" placeholder="Contoh: TRX-20260129..." id="cariTransaksi">
              <div class="input-group-append">
                <button class="btn btn-primary border-0 shadow-sm" type="button" data-bs-toggle="modal" data-bs-target="#modalListAnggota" style="border-radius: 10px;">
  <i class="mdi mdi-account-search mr-1"></i>
</button>
              </div>
            </div>
            <small class="text-muted mt-1 d-block">Masukkan kode transaksi untuk memuat data</small>
          </div>

          <hr>

          <div class="form-group mb-3">
            <label class="text-muted small font-weight-bold text-uppercase">Kondisi Buku</label>
            <select class="form-control bg-light border-0">
              <option>Sangat Baik</option>
              <option>Rusak Ringan (Denda)</option>
              <option>Rusak Berat (Ganti Rugi)</option>
              <option>Hilang</option>
            </select>
          </div>

          <div class="p-3 mb-4 rounded bg-light" style="border-left: 4px solid #ff4747;">
            <label class="text-danger small font-weight-bold text-uppercase mb-1 d-block">Denda Terdeteksi</label>
            <h4 class="font-weight-bold mb-0 text-dark">Rp 5.000</h4>
            <small class="text-muted text-italic">Telat 2 hari (Rp 2.500/hari)</small>
          </div>
          <button type="button" class="btn btn-success btn-block py-3 shadow-sm font-weight-bold" style="border-radius: 10px;" data-bs-toggle="modal" data-bs-target="#modalProsesKembali">
  <i class="mdi mdi-keyboard-return mr-1"></i> Proses Pengembalian
</button>

        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-8 grid-margin stretch-card">
    <div class="card shadow-sm border-0" style="border-radius: 15px; background: #fff;">
      <div class="card-body p-5">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-4 mb-4">
          <div>
            <h4 class="font-weight-bold text-uppercase mb-0 text-success">Bukti Pengembalian</h4>
            <p class="text-muted mb-0 small">No. Referensi: #RET-20260205-088</p>
          </div>
          <div class="text-right">
             <i class="mdi mdi-check-decagram text-success" style="font-size: 2.5rem;"></i>
          </div>
        </div>

        <div class="row mb-4">
          <div class="col-md-6">
            <table class="table-borderless small">
              <tr>
                <td class="pr-3 text-muted">No. Pinjam Asal</td>
                <td class="font-weight-bold">: TRX-20260129-001</td>
              </tr>
              <tr>
                <td class="pr-3 text-muted">Nama Anggota</td>
                <td class="font-weight-bold">: Ahmad Zulkarnaen</td>
              </tr>
            </table>
          </div>
          <div class="col-md-6 text-md-right">
            <table class="table-borderless small d-inline-block text-left">
              <tr>
                <td class="pr-3 text-muted">Tgl Pinjam</td>
                <td class="font-weight-bold">: 29 Jan 2026</td>
              </tr>
              <tr>
                <td class="pr-3 text-muted">Tgl Kembali</td>
                <td class="font-weight-bold text-success">: 05 Feb 2026 (Hari Ini)</td>
              </tr>
            </table>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered">
            <thead class="bg-light text-center">
              <tr>
                <th width="50">No</th>
                <th>Judul Buku</th>
                <th>Kondisi</th>
                <th>Denda</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">1</td>
                <td>
                  <span class="font-weight-bold">Laskar Pelangi</span><br>
                  <small class="text-muted text-uppercase">BUK-0012</small>
                </td>
                <td class="text-center"><span class="badge badge-outline-success">Baik</span></td>
                <td class="text-right font-weight-bold">Rp 2.500</td>
              </tr>
              <tr>
                <td class="text-center">2</td>
                <td>
                  <span class="font-weight-bold">Filosofi Teras</span><br>
                  <small class="text-muted text-uppercase">BUK-0045</small>
                </td>
                <td class="text-center"><span class="badge badge-outline-success">Baik</span></td>
                <td class="text-right font-weight-bold">Rp 2.500</td>
              </tr>
            </tbody>
            <tfoot>
              <tr class="bg-light">
                <td colspan="3" class="text-right font-weight-bold">Total Denda yang Dibayar</td>
                <td class="text-right font-weight-bold text-danger" style="font-size: 1.1rem;">Rp 5.000</td>
              </tr>
            </tfoot>
          </table>
        </div>

        <div class="mt-5 d-flex justify-content-between align-items-center">
          <div class="small text-muted">
              <p class="mb-0">Petugas Penerima: <strong>Budi Darmawan</strong></p>
              <p class="font-italic">"Terima kasih telah mengembalikan buku tepat waktu."</p>
          </div>
          <div class="no-print">
                     <button class="btn btn-primary btn-sm ml-2" onclick="window.print()"><i class="mdi mdi-printer"></i> Cetak Tanda Terima</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .badge-outline-success {
    color: #28a745;
    border: 1px solid #28a745;
    background: transparent;
  }
  .table tfoot td {
    border-top: 2px solid #dee2e6 !important;
  }
</style>

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Buku Telah Dikembalikan!!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Understood</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalListAnggota" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
      
      <div class="modal-header border-0 p-4" style="background: #4b49ac; color: white;">
        <div>
          <h5 class="modal-title font-weight-bold">Daftar Anggota Perpustakaan</h5>
          <p class="mb-0 small opacity-75">Pilih salah satu anggota dari daftar di bawah</p>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-0"> <div class="p-3 bg-light border-bottom">
          <div class="input-group bg-white rounded-pill px-3 border">
            <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-magnify text-muted"></i></span>
            <input type="text" class="form-control border-0 bg-transparent shadow-none" placeholder="Cari nama atau ID Anggota...">
          </div>
        </div>

        <div class="list-group list-group-flush">
          
          <a href="#" class="list-group-item list-group-item-action p-3 border-bottom d-flex align-items-center justify-content-between" data-bs-dismiss="modal">
            <div class="d-flex align-items-center">
              <div class="list-avatar bg-soft-primary text-primary mr-3">AZ</div>
              <div>
                <h6 class="mb-0 font-weight-bold text-dark">Ahmad Zulkarnaen</h6>
                <small class="text-muted">ID: #LIB-2024-001 • Kelas XII TKJ 1</small>
              </div>
            </div>
            <span class="badge badge-outline-primary rounded-pill">Pilih</span>
          </a>

          <a href="#" class="list-group-item list-group-item-action p-3 border-bottom d-flex align-items-center justify-content-between" data-bs-dismiss="modal">
            <div class="d-flex align-items-center">
              <div class="list-avatar bg-soft-success text-success mr-3">SA</div>
              <div>
                <h6 class="mb-0 font-weight-bold text-dark">Siti Aminah</h6>
                <small class="text-muted">ID: #LIB-2024-002 • Kelas XI RPL 2</small>
              </div>
            </div>
            <span class="badge badge-outline-primary rounded-pill">Pilih</span>
          </a>

          <a href="#" class="list-group-item list-group-item-action p-3 border-bottom d-flex align-items-center justify-content-between" data-bs-dismiss="modal">
            <div class="d-flex align-items-center">
              <div class="list-avatar bg-soft-warning text-warning mr-3">BD</div>
              <div>
                <h6 class="mb-0 font-weight-bold text-dark">Budi Darmawan</h6>
                <small class="text-muted">ID: #LIB-2024-003 • Guru / Staf Pengajar</small>
              </div>
            </div>
            <span class="badge badge-outline-primary rounded-pill">Pilih</span>
          </a>

          <a href="#" class="list-group-item list-group-item-action p-3 border-bottom d-flex align-items-center justify-content-between" data-bs-dismiss="modal">
            <div class="d-flex align-items-center">
              <div class="list-avatar bg-soft-danger text-danger mr-3">CS</div>
              <div>
                <h6 class="mb-0 font-weight-bold text-dark">Ccen (Siswa)</h6>
                <small class="text-muted">ID: #LIB-2024-004 • Kelas X Multimedia</small>
              </div>
            </div>
            <span class="badge badge-outline-primary rounded-pill">Pilih</span>
          </a>

        </div>
      </div>

      <div class="modal-footer border-0 p-3">
        <button type="button" class="btn btn-light font-weight-bold" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- pengembalian -->


<div class="modal fade" id="modalProsesKembali" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
      
      <div class="modal-header border-0 p-4" style="background: #4b49ac; color: white; border-radius: 20px 20px 0 0;">
        <div class="d-flex align-items-center">
          <div class="bg-white rounded-circle p-2 mr-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
            <i class="mdi mdi-check-all text-primary" style="font-size: 1.5rem;"></i>
          </div>
          <div>
            <h5 class="modal-title font-weight-bold mb-0">Konfirmasi Pengembalian</h5>
            <small class="opacity-75">Periksa kembali data sebelum diproses</small>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-4 bg-light">
        
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
          <div class="card-body p-3">
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted small">No. Transaksi</span>
              <span class="font-weight-bold text-dark">TRX-20260129-001</span>
            </div>
            <div class="d-flex justify-content-between mb-0">
              <span class="text-muted small">Nama Peminjam</span>
              <span class="font-weight-bold text-dark">Ahmad Zulkarnaen</span>
            </div>
          </div>
        </div>

        <div class="p-3 mb-3 rounded-lg border-left border-danger bg-white shadow-sm" style="border-left-width: 5px !important;">
          <div class="row align-items-center">
            <div class="col-7">
              <label class="text-danger small font-weight-bold text-uppercase mb-0">Total Denda</label>
              <h4 class="font-weight-bold text-dark mb-0">Rp 5.000</h4>
            </div>
            <div class="col-5 text-right">
              <span class="badge badge-soft-danger">Telat 2 Hari</span>
            </div>
          </div>
        </div>

        <div class="form-check custom-checkbox mb-0 p-3 bg-white rounded shadow-sm border">
          <input type="checkbox" class="form-check-input mt-1" id="confirmCheck">
          <label class="form-check-label small text-muted ml-2" for="confirmCheck">
            Saya menyatakan bahwa buku telah diterima dalam kondisi sesuai dan denda (jika ada) telah diselesaikan.
          </label>
        </div>
      </div>

      <div class="modal-footer border-0 p-4 bg-white" style="border-radius: 0 0 20px 20px;">
        <button type="button" class="btn btn-light font-weight-bold px-4" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
        <button type="button" class="btn btn-primary px-4 font-weight-bold" data-bs-dismiss="modal" style="border-radius: 10px; background: #4b49ac;">
          <i class="mdi mdi-content-save-check mr-1"></i> Simpan & Selesai
        </button>
      </div>
    </div>
  </div>
</div>
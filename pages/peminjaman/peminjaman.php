<div class="row">
  <div class="col-lg-4 grid-margin stretch-card">
    <div class="card shadow-sm border-0" style="border-radius: 15px;">
      <div class="card-body p-4">
        <h5 class="card-title font-weight-bold mb-4">Input Peminjaman</h5>
        
        <form>
          <div class="form-group mb-3">
            <label class="text-muted small font-weight-bold text-uppercase">Pilih Anggota</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text bg-light border-0"><i class="mdi mdi-account-multiple text-primary"></i></span>
              </div>
              <select class="form-control bg-light border-0">
                <option selected disabled>-- Pilih Semua Anggota --</option>
                <option>#LIB-2024-001 - Ahmad Zulkarnaen</option>
                <option>#LIB-2024-002 - Siti Aminah</option>
                <option>#LIB-2024-003 - Ccen (Siswa)</option>
                <option>#LIB-2024-004 - Budi Setiawan</option>
              </select>
               
<button class="btn btn-primary border-0 shadow-sm" type="button" data-bs-toggle="modal" data-bs-target="#modalListAnggota" style="border-radius: 10px;">
  <i class="mdi mdi-account-search mr-1"></i>
</button>

            </div>
          </div>

          <div class="form-group mb-3">
            <label class="text-muted small font-weight-bold text-uppercase">Pilih Koleksi Buku</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text bg-light border-0"><i class="mdi mdi-book-open-page-variant text-primary"></i></span>
              </div>
              <select class="form-control bg-light border-0">
                <option selected disabled>-- Pilih Judul Buku --</option>
                <optgroup label="Buku Umum">
                  <option>Laskar Pelangi (Andrea Hirata)</option>
                  <option>Filosofi Teras (Henry Manampiring)</option>
                  <option>Bumi Manusia (Pramoedya A. Toer)</option>
                  <option>Negeri 5 Menara (A. Fuadi)</option>
                </optgroup>
                <optgroup label="Referensi & Jurnal">
                  <option>Jurnal Teknologi Informasi</option>
                  <option>Ensiklopedia Sains Modern</option>
                  <option>Majalah Sains Indonesia</option>
                </optgroup>
              </select>
             <button class="btn btn-primary border-0 shadow-sm" type="button" data-bs-toggle="modal" data-bs-target="#modalListBuku" style="border-radius: 10px; background: #4b49ac;">
  <i class="mdi mdi-book-search mr-1"></i>
</button>
            </div>
          </div>

          <div class="row mb-4">
            <div class="col-6">
              <label class="text-muted small font-weight-bold text-uppercase">Tgl Pinjam</label>
              <input type="text" class="form-control bg-light border-0 text-center font-weight-bold" value="29/01/2026" readonly>
            </div>
            <div class="col-6">
              <label class="text-muted small font-weight-bold text-uppercase">Jatuh Tempo</label>
              <input type="text" class="form-control bg-light border-0 text-center font-weight-bold text-danger" value="05/02/2026" readonly>
            </div>
          </div>

         
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-8 grid-margin stretch-card">
    <div class="card shadow-sm border-0" style="border-radius: 15px; background: #fff;">
      <div class="card-body p-5">
        <div class="text-center border-bottom pb-4 mb-4">
          <h4 class="font-weight-bold text-uppercase mb-0">Sistem Informasi Perpustakaan</h4>
          <p class="text-muted mb-0">SMKS Pasundan Subang</p>
          <small class="text-muted">Jl. Pasundan No. 1, Subang, Jawa Barat</small>
        </div>

        <div class="row mb-4">
          <div class="col-md-6">
            <table class="table-borderless small">
              <tr>
                <td class="pr-3 text-muted">No. Transaksi</td>
                <td class="font-weight-bold">: TRX-20260129-001</td>
              </tr>
              <tr>
                <td class="pr-3 text-muted">Peminjam</td>
                <td class="font-weight-bold">: Aurel Rahma</td>
              </tr>
              <tr>
                <td class="pr-3 text-muted">ID Anggota</td>
                <td class="font-weight-bold text-primary">: #LIB-2024-001</td>
              </tr>
            </table>
          </div>
          <div class="col-md-6 text-md-right">
            <table class="table-borderless small d-inline-block text-left">
              <tr>
                <td class="pr-3 text-muted">Petugas</td>
                <td class="font-weight-bold">: Budi Darmawan</td>
              </tr>
              <tr>
                <td class="pr-3 text-muted">Status</td>
                <td>: <span class="badge badge-success px-2 py-1">DISETUJUI</span></td>
              </tr>
            </table>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-striped border">
            <thead class="bg-light">
              <tr class="text-center">
                <th>No</th>
                <th>Kode Buku</th>
                <th class="text-left">Judul Koleksi</th>
                <th>Tgl Kembali</th>
              </tr>
            </thead>
            <tbody>
              <tr class="text-center">
                <td>1</td>
                <td class="font-weight-bold">BUK-0012</td>
                <td class="text-left">
                  <strong>Laskar Pelangi</strong><br>
                  <small class="text-muted">Andrea Hirata</small>
                </td>
                <td class="text-danger font-weight-bold">05/02/2026</td>
              </tr>
              <tr class="text-center">
                <td>2</td>
                <td class="font-weight-bold">BUK-0045</td>
                <td class="text-left">
                  <strong>Filosofi Teras</strong><br>
                  <small class="text-muted">Henry Manampiring</small>
                </td>
                <td class="text-danger font-weight-bold">05/02/2026</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="mt-5 d-flex justify-content-between align-items-end">
          <div class="small">
              <p class="mb-0 text-muted">Dicetak pada: 29/01/2026 14:00</p>
              <p class="font-italic text-info">"Buku adalah jendela dunia, jaga ia tetap bersih."</p>
          </div>
          <div class="text-center" style="width: 200px;">
              <p class="small mb-5">Tanda Tangan Peminjam,</p>
              <p class="font-weight-bold mb-0">( Aurel Rahma )</p>
          </div>
        </div>

        <div class="mt-4 no-print border-top pt-3 text-right">
         
          <button class="btn btn-primary btn-sm ml-2" onclick="window.print()"><i class="mdi mdi-printer"></i> Cetak Bukti</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- modal -->

<!-- data anggota -->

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


<!-- data buku -->
<div class="modal fade" id="modalListBuku" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
      
      <div class="modal-header border-0 p-4" style="background: #4b49ac; color: white;">
        <div>
          <h5 class="modal-title font-weight-bold">Katalog Koleksi Buku</h5>
          <p class="mb-0 small opacity-75">Pilih buku untuk ditambahkan ke daftar pinjam</p>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-0">
        <div class="p-3 bg-light border-bottom">
          <div class="input-group bg-white rounded-pill px-3 border shadow-none">
            <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-magnify text-primary"></i></span>
            <input type="text" class="form-control border-0 bg-transparent shadow-none" placeholder="Cari judul buku atau kode buku...">
          </div>
        </div>

        <div class="list-group list-group-flush">
          
          <a href="#" class="list-group-item list-group-item-action p-3 d-flex align-items-center justify-content-between" data-bs-dismiss="modal">
            <div class="d-flex align-items-center">
              <div class="list-avatar bg-soft-primary text-primary mr-3">
                <i class="mdi mdi-book-variant"></i>
              </div>
              <div>
                <h6 class="mb-0 font-weight-bold text-dark">Laskar Pelangi</h6>
                <small class="text-muted d-block">Andrea Hirata • <span class="font-weight-bold">BUK-0012</span></small>
                <span class="badge badge-soft-success mt-1" style="font-size: 10px;">Stok: 5 Tersedia</span>
              </div>
            </div>
            <span class="badge badge-outline-primary rounded-pill">Pilih</span>
          </a>

          <a href="#" class="list-group-item list-group-item-action p-3 d-flex align-items-center justify-content-between" data-bs-dismiss="modal">
            <div class="d-flex align-items-center">
              <div class="list-avatar bg-soft-primary text-primary mr-3">
                <i class="mdi mdi-book-variant"></i>
              </div>
              <div>
                <h6 class="mb-0 font-weight-bold text-dark">Filosofi Teras</h6>
                <small class="text-muted d-block">Henry Manampiring • <span class="font-weight-bold">BUK-0045</span></small>
                <span class="badge badge-soft-success mt-1" style="font-size: 10px;">Stok: 2 Tersedia</span>
              </div>
            </div>
            <span class="badge badge-outline-primary rounded-pill">Pilih</span>
          </a>

          <a href="#" class="list-group-item list-group-item-action p-3 d-flex align-items-center justify-content-between" data-bs-dismiss="modal">
            <div class="d-flex align-items-center">
              <div class="list-avatar bg-soft-primary text-primary mr-3">
                <i class="mdi mdi-book-variant"></i>
              </div>
              <div>
                <h6 class="mb-0 font-weight-bold text-dark">Bumi Manusia</h6>
                <small class="text-muted d-block">Pramoedya A. Toer • <span class="font-weight-bold">BUK-0078</span></small>
                <span class="badge badge-soft-danger mt-1" style="font-size: 10px;">Stok: Habis</span>
              </div>
            </div>
            <span class="badge badge-outline-secondary rounded-pill disabled">Limit</span>
          </a>

        </div>
      </div>

      <div class="modal-footer border-0 p-3">
        <button type="button" class="btn btn-light font-weight-bold" data-bs-dismiss="modal">Batal</button>
      </div>
    </div>
  </div>
</div>
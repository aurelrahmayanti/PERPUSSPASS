<div class="col-lg-12 grid-margin stretch-card">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-gradient-primary text-white py-3" style="background: linear-gradient(45deg, #4e73df, #224abe);">
      <h4 class="card-title mb-0 text-white">Manajemen Data Petugas</h4>
      <p class="mb-0 opacity-75" style="font-size: 0.9rem;">Kelola hak akses dan informasi personal staf perpustakaan</p>
    </div>
    
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="text-dark font-weight-bold">Daftar Petugas Aktif</h5>
        
        <button class="btn btn-primary border-0 shadow-sm" type="button" data-bs-toggle="modal" data-bs-target="#modalListAnggota" style="border-radius: 10px;">
  <i class="mdi mdi-plus-circle mr-1"></i>Tambah Petugas
</button>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr class="text-muted text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">
              <th class="border-top-0 text-center" width="70">No.</th>
              <th class="border-top-0">Informasi Petugas</th>
              <th class="border-top-0 text-center">Jabatan / Role</th>
              <th class="border-top-0 text-center">Terakhir Login</th>
              <th class="border-top-0 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-center text-muted">01</td>
              <td>
                <div class="d-flex align-items-center">
                  <div class="position-relative mr-3">
                    <img src="img/user/jalma.png" alt="Petugas" class="rounded-lg" style="width: 60px; height: 60px; object-fit: cover; border: 3px solid #f8f9fc;">
                    <span class="position-absolute" style="bottom: 0; right: 0; height: 12px; width: 12px; background-color: #28a745; border: 2px solid white; border-radius: 50%;"></span>
                  </div>
                  <div>
                    <h6 class="mb-0 font-weight-bold text-dark">Budi Darmawan</h6>
                    <small class="text-muted">budi.d@library.com</small>
                    <div class="mt-1">
                      <span class="badge badge-light-secondary text-muted p-0" style="font-size: 0.75rem;">NIP: 19880412003</span>
                    </div>
                  </div>
                </div>
              </td>
              <td class="text-center">
                <span class="badge shadow-sm" style="background-color: #e3f2fd; color: #0d6efd; border-radius: 8px; padding: 8px 12px;">
                  <i class="mdi mdi-shield-check mr-1"></i> Administrator
                </span>
              </td>
              <td class="text-center">
                <span class="text-dark small">Hari ini</span><br>
                <small class="text-muted">08:45 WIB</small>
              </td>
              <td class="text-center">
                <div class="btn-group shadow-sm" role="group">
                  <a href="?page=petugas&file=edit" type="button" class="btn btn-white btn-sm border" title="Edit Data"><i class="mdi mdi-pencil text-primary"></i></a>
                  <button type="button" class="btn btn-white btn-sm border" title="Reset Password"><i class="mdi mdi-key text-warning"></i></button>
                  <button type="button" class="btn btn-white btn-sm border" title="Hapus Akun"><i class="mdi mdi-delete text-danger"></i></button>
                </div>
              </td>
            </tr>

            <tr>
              <td class="text-center text-muted">02</td>
              <td>
                <div class="d-flex align-items-center">
                  <div class="position-relative mr-3">
                    <img src="img/user/jalmi1.jpg" alt="Petugas" class="rounded-lg" style="width: 60px; height: 60px; object-fit: cover; border: 3px solid #f8f9fc;">
                    <span class="position-absolute" style="bottom: 0; right: 0; height: 12px; width: 12px; background-color: #adb5bd; border: 2px solid white; border-radius: 50%;"></span>
                  </div>
                  <div>
                    <h6 class="mb-0 font-weight-bold text-dark">Rina Septiani</h6>
                    <small class="text-muted">rina.sep@library.com</small>
                    <div class="mt-1">
                      <span class="badge badge-light-secondary text-muted p-0" style="font-size: 0.75rem;">NIP: 19920721009</span>
                    </div>
                  </div>
                </div>
              </td>
              <td class="text-center">
                <span class="badge shadow-sm" style="background-color: #f3e5f5; color: #9c27b0; border-radius: 8px; padding: 8px 12px;">
                  <i class="mdi mdi-account-star mr-1"></i> Pustakawan
                </span>
              </td>
              <td class="text-center">
                <span class="text-dark small">Kemarin</span><br>
                <small class="text-muted">16:20 WIB</small>
              </td>
              <td class="text-center">
                <div class="btn-group shadow-sm" role="group">
                  <a href="?page=petugas&file=edit" type="button" class="btn btn-white btn-sm border"><i class="mdi mdi-pencil text-primary"></i></a>
                  <button type="button" class="btn btn-white btn-sm border"><i class="mdi mdi-key text-warning"></i></button>
                  <button type="button" class="btn btn-white btn-sm border"><i class="mdi mdi-delete text-danger"></i></button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- tambah petugas -->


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
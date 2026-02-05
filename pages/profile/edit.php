<div class="container-fluid">
  <div class="row">
    <div class="col-lg-4 mb-4">
      <div class="card card-dash bg-white shadow-sm p-4 text-center">
        <div class="profile-img-container mb-3">
          <img src="assets/images/sule.jpg" class="rounded-circle img-thumbnail" 
               style="width: 150px; height: 150px; object-fit: cover;" alt="Profile">
        </div>
        <h4 class="text-dark font-weight-bold">Prikitiw</h4>
        <p class="text-muted">Pelawak Handal</p>
        <div class="d-grid gap-2">
          <a href="?page=profile&file=reset" class="btn btn-primary btn-sm rounded-pill">
            <i class="mdi mdi-lock-open"></i> Reset Password
          </a>
          <a href="?page=profile&file=edit" class="btn btn-danger btn-sm rounded-pill">
            <i class="mdi mdi-pencil"></i> Edit Profile
          </a>
        </div>
      </div>
    </div>

    <div class="col-md-6 grid-margin stretch-card">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Basic form elements</h4>
          <p class="card-description">Isi data profil Anda di bawah ini</p>
          
          <form class="forms-sample">
            <div class="form-group mb-3">
              <label for="exampleInputName1">Name</label>
              <input type="text" class="form-control" id="exampleInputName1" placeholder="Name" />
            </div>
            
            <div class="form-group mb-3">
              <label for="exampleInputEmail3">Email address</label>
              <input type="email" class="form-control" id="exampleInputEmail3" placeholder="Email" />
            </div>
            
            <div class="form-group mb-3">
              <label for="exampleInputPassword4">Password</label>
              <input type="password" class="form-control" id="exampleInputPassword4" placeholder="Password" />
            </div>
            
            <div class="form-group mb-4">
              <label for="exampleSelectGender">Gender</label>
              <select class="form-control" id="exampleSelectGender">
                <option selected disabled>Choose Gender...</option>
                <option>Male</option>
                <option>Female</option>
              </select>
            </div>
            
            <div class="d-flex">
              <button type="submit" class="btn btn-primary me-2">Submit</button>
              <a href="?page=profile" class="btn btn-light">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
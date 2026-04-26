<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

  <div class="pagetitle">
    <h1>Profile</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
        <li class="breadcrumb-item active">Profile</li>
      </ol>
    </nav>
  </div><section class="section profile">
    <div class="row">
      <div class="col-xl-8">
        <div class="card">
          <div class="card-body pt-4">
            
            <h5 class="card-title" style="font-size: 24px; color: #012970; font-weight: 600; margin-bottom: 20px;">Profil Pengguna</h5>

            <div class="row mb-3">
              <div class="col-lg-3 col-md-4" style="color: rgba(1, 41, 112, 0.6); font-weight: 600;">Username</div>
              <div class="col-lg-9 col-md-8"><?= session()->get('username'); ?></div>
            </div>

            <div class="row mb-3">
              <div class="col-lg-3 col-md-4" style="color: rgba(1, 41, 112, 0.6); font-weight: 600;">Role</div>
              <div class="col-lg-9 col-md-8"><?= session()->get('role'); ?></div>
            </div>

            <div class="row mb-3">
              <div class="col-lg-3 col-md-4" style="color: rgba(1, 41, 112, 0.6); font-weight: 600;">Email</div>
              <div class="col-lg-9 col-md-8"><?= session()->get('email'); ?></div>
            </div>

            <div class="row mb-3">
              <div class="col-lg-3 col-md-4" style="color: rgba(1, 41, 112, 0.6); font-weight: 600;">Waktu Login</div>
              <div class="col-lg-9 col-md-8"><?= session()->get('waktu_login'); ?></div>
            </div>

            <div class="row mb-3">
              <div class="col-lg-3 col-md-4" style="color: rgba(1, 41, 112, 0.6); font-weight: 600;">Status Login</div>
              <div class="col-lg-9 col-md-8">
                <span class="badge bg-success" style="font-size: 14px; padding: 6px 12px;"><?= session()->get('status_login'); ?></span>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

<?= $this->endSection() ?>
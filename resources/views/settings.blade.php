@extends('template')

@section('content')
    <div class="pagetitle">
      <h1>Website Settings</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/dashboard/admin">Home</a></li>
          <li class="breadcrumb-item active">Settings</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-8">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Edit Global Settings</h5>

              <?php if(session('success')) { ?>
                  <div class="alert alert-success"><?= session('success') ?></div>
              <?php } ?>

              <form action="/admin/settings/edit" method="post" enctype="multipart/form-data">
                @csrf
                
                <div class="row mb-3">
                  <label class="col-sm-3 col-form-label">Business Name</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control" name="BusinessName" value="<?= $settings->BusinessName ?>" required>
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-3 col-form-label">Owner</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control" name="Owner" value="<?= $settings->Owner ?>" required>
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-3 col-form-label">Address</label>
                  <div class="col-sm-9">
                    <textarea class="form-control" name="Address" style="height: 100px" required><?= $settings->Address ?></textarea>
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-3 col-form-label">Logo</label>
                  <div class="col-sm-9">
                    <div class="d-flex align-items-center mb-2">
                        <img src="{{ asset('assets/img/'.$settings->Logo) }}" width="100" class="me-3 border p-1 rounded" alt="Logo">
                        <span class="text-muted small">Current Logo</span>
                    </div>
                    <input class="form-control" type="file" name="Logo">
                    <small class="text-muted">Leave blank to keep current logo.</small>
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-3 col-form-label">Website Icon (Favicon)</label>
                  <div class="col-sm-9">
                    <div class="d-flex align-items-center mb-2">
                        <img src="{{ asset('assets/img/'.$settings->Icon) }}" width="32" class="me-3 border p-1 rounded" alt="Icon">
                        <span class="text-muted small">Current Icon</span>
                    </div>
                    <input class="form-control" type="file" name="Icon">
                    <small class="text-muted">Leave blank to keep current icon.</small>
                  </div>
                </div>

                <div class="row mb-3">
                  <div class="col-sm-9 offset-sm-3">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                  </div>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
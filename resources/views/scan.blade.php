@extends('template')

@section('content')
    <div class="pagetitle">
      <h1>Scan / Verify Ticket</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/dashboard/<?= strtolower(session('Role')) ?>">Home</a></li>
          <li class="breadcrumb-item active">Scan Ticket</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row justify-content-center">
        <div class="col-lg-6">
          
          <?php if(session('success')) { ?>
              <div class="alert alert-success text-center"><?= session('success') ?></div>
          <?php } ?>
          <?php if(session('error')) { ?>
              <div class="alert alert-danger text-center"><?= session('error') ?></div>
          <?php } ?>

          <div class="card">
            <div class="card-body text-center pt-4 pb-4">
              <i class="bi bi-qr-code-scan" style="font-size: 4rem; color: #4154f1;"></i>
              <h5 class="card-title mt-3">Enter Customer Ticket Code</h5>
              <p class="text-muted small mb-4">Ask the customer for their Ticket Code (e.g., TKT-A1B2C3) and type it below.</p>

              <form action="/staff/scan" method="post" class="mt-3">
                @csrf
                <div class="input-group input-group-lg mb-3">
                  <input type="text" class="form-control text-center font-monospace" name="TicketCode" placeholder="TKT-XXXXXX" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">Verify Ticket</button>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
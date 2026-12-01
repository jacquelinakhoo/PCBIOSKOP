@extends('template')

@section('content')
    <div class="pagetitle">
      <h1>Select Seats</h1>
      <h6 class="text-muted"><?= $movie->Title ?> - <?= $schedule->ShowDate ?> at <?= $schedule->ShowTime ?></h6>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body overflow-auto">
              <h5 class="card-title text-center">Screen Area</h5>
              
              <!-- Screen visual -->
              <div class="text-center mb-5 mt-3">
                <div class="bg-secondary text-white py-2 rounded mx-auto" style="max-width: 600px;">
                    SCREEN THIS WAY
                </div>
              </div>

              <form action="/movie/book" method="post">
                @csrf
                <input type="hidden" name="ScheduleID" value="<?= $schedule->ScheduleID ?>">

                <!-- Seat Grid -->
                <div class="d-flex flex-column align-items-center mb-4" style="min-width: 800px;">
                  
                  <?php 
                    // 1. Group the seats into rows of 16
                    $seatsPerRow = 16;
                    $seatRows = array_chunk($seats->toArray(), $seatsPerRow);
                  ?>

                  <?php foreach($seatRows as $index => $row) { 
                      // 2. Generate Row Letter (A, B, C...)
                      $rowLetter = chr(65 + $index); 
                      
                      // 3. Reset the column counter to 1 for every new row
                      $colNumber = 1; 
                  ?>
                      <div class="d-flex justify-content-center align-items-center mb-3 w-100">
                          
                          <!-- LEFT BLOCK (4 seats) -->
                          <div class="d-flex gap-1 justify-content-end" style="width: 30%;">
                              <?php foreach(array_slice($row, 0, 4) as $seat) { renderSeat($seat, $rowLetter, $colNumber++); } ?>
                          </div>

                          <!-- AISLE 1 -->
                          <div style="width: 5%;"></div>

                          <!-- MIDDLE BLOCK (8 seats) -->
                          <div class="d-flex gap-1 justify-content-center" style="width: 30%;">
                              <?php foreach(array_slice($row, 4, 8) as $seat) { renderSeat($seat, $rowLetter, $colNumber++); } ?>
                          </div>

                          <!-- AISLE 2 -->
                          <div style="width: 5%;"></div>

                          <!-- RIGHT BLOCK (4 seats) -->
                          <div class="d-flex gap-1 justify-content-start" style="width: 30%;">
                              <?php foreach(array_slice($row, 12, 4) as $seat) { renderSeat($seat, $rowLetter, $colNumber++); } ?>
                          </div>
                          
                      </div>
                  <?php } ?>

                </div>

                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-primary btn-lg px-5">Confirm Booking</button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
@endsection

<?php 
// 3. Create the seat rendering function
function renderSeat($seat, $rowLetter, $colNumber) {
    // Combine Row Letter and Column Number (e.g., A1, B15)
    $label = $rowLetter . $colNumber;

    if($seat->SeatStatus == 'Booked') { ?>
        <!-- Booked Seat -->
        <div class="btn btn-danger disabled d-flex align-items-center justify-content-center" 
             style="width: 40px; height: 40px; padding: 0; font-size: 12px; border-radius: 8px; flex-shrink: 0; white-space: nowrap;">
            <?= $label ?>
        </div>
    <?php } else { ?>
        <!-- Available Seat -->
        <!-- NOTE: value is still $seat->SeatsID so the DB works perfectly -->
        <input type="checkbox" class="btn-check" name="selected_seats[]" id="seat_<?= $seat->SeatsID ?>" value="<?= $seat->SeatsID ?>" autocomplete="off">
        <label class="btn btn-outline-success d-flex align-items-center justify-content-center" 
               for="seat_<?= $seat->SeatsID ?>" 
               style="width: 40px; height: 40px; padding: 0; font-size: 12px; border-radius: 8px; flex-shrink: 0; white-space: nowrap;">
            <?= $label ?>
        </label>
    <?php } 
}
?>
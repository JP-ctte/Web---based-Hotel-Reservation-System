<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Lexus Dashboard</title>
  <link rel="stylesheet" href="/Admin/Cisco2.0/dash.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
  <style>

  </style>
</head>

<body>
  <div class="Dashboard">

    <?php
    require_once __DIR__ . '/../Admin/Chart/get_stats.php';
    require_once __DIR__ . '/../Admin/Chart/chartjs/booking_stats.php'; // adjust path if needed
    include '../Nav.php';
    ?>

    <main class="content">
      <section class="top-cards" aria-label="Summary cards">
        <article class="card" aria-label="New Booking <?= $newBookingCount ?>">
          <div>
            <div class="number"><?= $newBookingCount ?></div>
            <div class="label">New Booking</div>
          </div>
          <i class="far fa-bookmark" aria-hidden="true"></i>
        </article>

        <article class="card" aria-label="Schedule Room <?= $scheduleRoomCount ?>">
          <div>
            <div class="number"><?= $scheduleRoomCount ?></div>
            <div class="label">Schedule Room</div>
          </div>
          <i class="far fa-calendar-alt" aria-hidden="true"></i>
        </article>

        <article class="card" aria-label="Check In <?= $checkInCount ?>">
          <div>
            <div class="number"><?= $checkInCount ?></div>
            <div class="label">Check In</div>
          </div>
          <i class="fas fa-sign-out-alt" style="transform: rotate(180deg);" aria-hidden="true"></i>
        </article>

        <article class="card" aria-label="Check Out <?= $checkOutCount ?>">
          <div>
            <div class="number"><?= $checkOutCount ?></div>
            <div class="label">Check Out</div>
          </div>
          <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
        </article>
      </section>
    </main>

    <section class="bottom-section" style="display:flex; gap:24px; flex-wrap:wrap;">
      <!-- Available Rooms Card -->
      <article class="available-room-card" aria-label="Available Room">
        <svg aria-hidden="true" viewBox="0 0 200 120" xmlns="http://www.w3.org/2000/svg" width="180" height="120" preserveAspectRatio="xMidYMid meet">
          <path d="M40 100a60 60 0 0 1 120 0" stroke="#4B5563" stroke-opacity="0.3" stroke-linecap="round" stroke-width="20" fill="none" />
          <path d="M40 100a60 60 0 0 1 90-60" stroke="#4B5563" stroke-linecap="round" stroke-width="20" fill="none" />
          <circle cx="130" cy="40" r="10" fill="#0B2447" stroke="#fff" stroke-width="4" />
        </svg>
        <div class="number"><?= $availableRooms ?></div>
        <div class="label">Available Rooms</div>
      </article>

      <!-- Payment Statistics Chart -->
      <article class="chart-container" aria-label="Payment received statistics chart">
        <header class="chart-header">
          <div class="stats-label">Statistics</div>
          <div class="title">Payment received.</div>
          <div class="check-stats">
            <div><span><?= array_sum($checkInCounts) ?></span> <span>Check In</span></div>
            <div><span><?= array_sum($checkOutCounts) ?></span> <span>Check Out</span></div>
          </div>
        </header>
        <div id="chart" data-checkins='<?= json_encode($checkInCounts) ?>'
          data-checkouts='<?= json_encode($checkOutCounts) ?>'
          data-dates='<?= json_encode($dates) ?>'></div>
      </article>
    </section>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  <script src="/Admin/Chart/chartjs/statistics_chart.js"></script>
</body>

</html>
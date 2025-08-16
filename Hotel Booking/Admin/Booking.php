<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Lexus Guest Detail</title>
  <link rel="stylesheet" href="/Admin/Cisco2.0/Booking.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <style>

  </style>
</head>

<body>
  <?php include '../Nav.php'; ?>
  <main>
    <div class="search-button-row">
      <div class="search-form" role="search" aria-label="Search guests">
        <input type="search" placeholder="Search here" aria-label="Search guests" />
        <button type="button" aria-label="Search">
          <i class="fas fa-search"></i>
        </button>
      </div>

      <button class="check-schedule" type="button" aria-label="Check Schedule">
        <i class="fas fa-calendar-alt"></i> Check Schedule
      </button>
    </div>

    <div class="table-container table-vertical-scroll">
      <table>
        <thead>
          <tr>
            <th style="width: 790px;">Room Name <i class="fas fa-sort-down"></i></th>
            <th style="width: 200px;">Room Type <i class="fas fa-sort-down"></i></th>
            <th style="width: 100px;">Room Floor <i class="fas fa-sort-down"></i></th>
            <th style="width: 200px;">Price <i class="fas fa-sort-down"></i></th> <!-- NEW COLUMN -->
            <th style="width: 800px;">Room Facility <i class="fas fa-sort-down"></i></th>
            <th style="width: 200px;">Booked <i class="fas fa-sort-down"></i></th>
            <th></th>
          </tr>
        </thead>
      </table>

      <!-- Scrollable table body -->
      <div class="scroll-body">
        <table>
          <tbody>
            <?php
            $conn = new mysqli("localhost", "root", "", "hotel_booking");
            $result = $conn->query("SELECT * FROM bookings ORDER BY id DESC");

            while ($row = $result->fetch_assoc()) {
              echo "
              <tr>
                <td class='room-name'>
                    <img src='{$row['image_url']}' alt='Room image' />
                    {$row['room_name']}
                </td>
                <td>{$row['room_type']}</td>
                <td>{$row['room_floor']}</td>
                <td>₱" . number_format($row['price'], 2) . "</td> <!-- PRICE DISPLAY -->
                <td class='facility'>{$row['facility']}</td>
                <td>{$row['booked_date']}</td>
                <td class='actions'>...</td>
              </tr>
            ";
            }
            $conn->close();
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>


</body>

</html>
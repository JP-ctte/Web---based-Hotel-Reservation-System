<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Lexus Room List</title>
  <link rel="stylesheet" href="/Admin/Cisco2.0/Guest.css">
  <link rel="stylesheet" href="/Admin/Cisco2.0/nav.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />

</head>

<body>
  <?php include '../Nav.php'; ?>
  <?php session_start(); ?>
  <main>
    <h3>Guest Detail</h3>
    <div class="Details">
      <form class="search-form" role="search" aria-label="Search guest detail">
        <input type="search" class="search-input" placeholder="Search here" aria-label="Search here" />
        <button type="submit" class="search-button" aria-label="Search">
          <i class="fas fa-search"></i>
        </button>
      </form>
    </div>

    <section aria-label="Guest detail table">
      <table>
        <thead>
          <tr>
            <th scope="col">Guest Name</th>
            <th scope="col">Room Type</th>
            <th scope="col">Room Floor</th>
            <th scope="col">Room Facility</th>
            <th scope="col">Status</th>
            <th scope="col"></th>
          </tr>
        </thead>
        <tbody>
          <?php
          $conn = new mysqli("localhost", "root", "", "hotel_booking");
          if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
          }

          $sql = "
        SELECT g.*, b.room_type AS b_room_type, b.room_floor AS b_room_floor, b.facility AS b_facility, 
               b.booked_date AS b_booked_date, b.image_url AS b_image_url
        FROM guests g
        LEFT JOIN (
          SELECT b1.*
          FROM bookings b1
          INNER JOIN (
            SELECT username, MAX(id) AS max_id
            FROM bookings
            GROUP BY username
          ) b2 ON b1.username = b2.username AND b1.id = b2.max_id
        ) b ON g.name = b.username
        ORDER BY g.id DESC
        ";

          $result = $conn->query($sql);

          while ($row = $result->fetch_assoc()):
            $hasBooking = !empty($row['b_room_type']);

            $roomType = $hasBooking ? htmlspecialchars($row['b_room_type']) : htmlspecialchars($row['room_type']);
            $roomFloor = $hasBooking ? htmlspecialchars($row['b_room_floor']) : htmlspecialchars($row['room_floor']);
            $facility = $hasBooking ? htmlspecialchars($row['b_facility']) : htmlspecialchars($row['facility']);
            $status = $hasBooking ? htmlspecialchars($row['b_booked_date']) : htmlspecialchars($row['stay_date']);
            $imageUrl = $hasBooking ? htmlspecialchars($row['b_image_url']) : htmlspecialchars($row['image_url']);
            $isCurrentUser = (isset($_SESSION['username']) && $_SESSION['username'] === $row['name']);
          ?>
            <tr class="guest-row"
              data-name="<?= htmlspecialchars($row['name']) ?>"
              data-roomtype="<?= $roomType ?>"
              data-roomfloor="<?= $roomFloor ?>"
              data-facility="<?= $facility ?>"
              data-status="<?= $status ?>"
              data-image="<?= $imageUrl ?>"
              data-capacity="<?= ($row['adult_count'] + $row['child_count']) ?>"
              <?= $isCurrentUser ? 'style="background-color:#f0f8ff;"' : '' ?>>

              <td>
                <img src="<?= $imageUrl ?>" alt="Guest image" width="64" height="64" />
                <div>
                  <div class="room-number">#<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></div>
                  <div class="room-name"><?= htmlspecialchars($row['name']) ?></div>
                </div>
              </td>
              <td><?= $roomType ?></td>
              <td><?= $roomFloor ?></td>
              <td class="room-facility"><?= $facility ?></td>
              <td><?= $status ?></td>
              <td class="ellipsis" style="position:relative;">
                <i class="fas fa-ellipsis-h action-icon" style="cursor:pointer;"></i>
                <div class="action-menu" style="display:none; position:absolute; right:0; top:20px; background:white; border:1px solid #ccc; padding:5px; box-shadow:0 2px 5px rgba(0,0,0,0.2); z-index:100;">
                  <button class="checkout-btn" style="border:none; background:none; padding:5px; color:red; cursor:pointer;">Check Out</button>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </section>

    <!-- Guest Detail Card Placeholder -->
    <div id="guestDetailCard" style="display:none; margin-top:20px;"></div>

  </main>
  <?php $conn->close(); ?>


  <!-------Guest ---------->
  <script>
    document.querySelectorAll('.guest-row').forEach(row => {
      row.addEventListener('click', () => {
        const name = row.dataset.name;
        const roomType = row.dataset.roomtype;
        const roomFloor = row.dataset.roomfloor;
        const facility = row.dataset.facility;
        const status = row.dataset.status;
        const image = row.dataset.image;
        const capacity = row.dataset.capacity; // ✅ new

        document.getElementById('guestDetailCard').innerHTML = `
      <div class="Guest">
        <p class="guest-text"><strong>Guest</strong> | ${name}</p>
        <div class="card">
          <h2 class="heading-lg">Current Booking</h2>
          <div class="images-row">
            <img src="${image}" alt="${roomType}" class="img-large" width="280" height="140" />
            <img src="${image}" alt="${roomType}" class="img-large" width="280" height="140" />
            <img src="${image}" alt="${roomType}" class="img-large" width="280" height="140" />
          </div>
          <p class="facilities-text">${facility}</p>
          <h3 class="room-facilities-heading">Room Facilities</h3>
          <div class="facilities-row">
            <div class="facility-item">
              <div class="facility-icon"><i class="fas fa-key"></i></div>
              <div class="facility-text"><span>${status}</span><strong>${roomType}</strong></div>
            </div>
            <div class="facility-small"><i class="fas fa-user"></i>
              <div>
                <div>Room Capacity</div>
                <strong>${capacity} <span style="font-weight:400;">Person${capacity > 1 ? 's' : ''}</span></strong>
              </div>
            </div>
            <div class="facility-small"><i class="fas fa-home"></i>
              <div><div>Bed Type</div><strong>Double</strong></div>
            </div>
            <div class="facility-small"><i class="fas fa-calendar-alt"></i>
              <div><div>Booking Date</div><strong>${status}</strong></div>
            </div>
          </div>
        </div>
      </div>
    `;
        document.getElementById('guestDetailCard').style.display = 'block';
      });
    });
  </script>


  <script src="/Admin/Cisco2.0/Cisco3.0/checkout.js"></script>
</body>

</html>
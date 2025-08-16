<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Lexus Room List</title>
  <link rel="stylesheet" href="/Admin/Cisco2.0/Room.css">
  <link rel="stylesheet" href="/Admin/Cisco2.0/Add.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
</head>

<body>
  <div class="Room">
    <?php include '../Nav.php'; ?>
    <?php $counts = include '../Admin/Cisco4.0/get_room_counts.php'; ?>

    <main class="main" role="main">
      <section class="filters-row" aria-label="Room filters and search">
        <div class="filter-buttons" role="group" aria-label="Room status filters">
          <button type="button">All Room (<?php echo $counts['total']; ?>)</button>
          <button type="button">Available Room (<?php echo $counts['available']; ?>)</button>
          <button type="button">Booked (<?php echo $counts['booked']; ?>)</button>
        </div>

        <div class="filter-search" role="search" aria-label="Search rooms">
          <input type="search" placeholder="Search here" aria-label="Search rooms" />
          <button type="button" aria-label="Search" onclick="handleSearch()">
            <i class="fas fa-search" aria-hidden="true"></i>
          </button>
        </div>



        <button class="check-schedule-btn" type="button" aria-label="Check schedule">
          <i class="far fa-calendar-alt" aria-hidden="true"></i>
          <span>Check Schedule</span>
        </button>
      </section>

      <section class="table-container" aria-label="Room list table">
        <div class="table-vertical-scroll">
          <table>
            <thead>
              <tr>
                <th style="width: 260px;">Room Number <i class="fas fa-sort"></i></th>
                <th style="width: 150px;">Room Type <i class="fas fa-sort"></i></th>
                <th style="width: 125px;">Room Floor <i class="fas fa-sort"></i></th>
                <th style="width: 100%;">Description <i class="fas fa-sort"></i></th>
                <th style="width: 180px;">Status <i class="fas fa-sort"></i></th>
              </tr>
            </thead>
          </table>
          <div class="scroll-body">
            <table>
              <tbody id="roomTableBody">
                <?php
                $conn = new mysqli("localhost", "root", "", "hotel_booking");
                if ($conn->connect_error) {
                  die("Connection failed: " . $conn->connect_error);
                }

                // Select rooms, and join latest booking if exists
                $sql = "
                    SELECT 
                       r.*, 
                    b.booked_date 
                    FROM rooms r
                    LEFT JOIN (
                    SELECT room_id, MAX(id) AS max_booking_id
                    FROM bookings
                    GROUP BY room_id
                    ) lb ON r.id = lb.room_id
                    LEFT JOIN bookings b ON b.id = lb.max_booking_id
                    ORDER BY r.id
                    ";

                $result = $conn->query($sql);

                while ($row = $result->fetch_assoc()) {
                  $isBooked = !empty($row['booked_date']);

                  echo '<tr data-status="' . ($isBooked ? 'booked' : 'available') . '">';
                  echo '<td class="room-name-cell">';
                  echo '<img src="' . htmlspecialchars($row['image_url']) . '" class="room-image" />';
                  echo '<span class="room-name-text">' . htmlspecialchars($row['room_number']) . '</span>';
                  echo '</td>';
                  echo '<td class="align-left">' . htmlspecialchars($row['room_type']) . '</td>';
                  echo '<td class="align-left">' . htmlspecialchars($row['room_floor']) . '</td>';
                  echo '<td class="align-left">' . htmlspecialchars($row['room_description']) . '</td>';

                  echo '<td class="align-left"><div style="position: relative;">';
                  if ($isBooked) {
                    echo '<span style="color: #d9534f; font-weight: bold;">Booked</span>';
                    echo '<br><small style="color: #d9534f;">' . htmlspecialchars($row['booked_date']) . '</small>';
                  } else {
                    echo '<span>Available</span>';
                    echo '<i class="fas fa-ellipsis-h ellipsis-icon" style="margin-left: 40px; cursor: pointer;"></i>';
                    echo '<div class="dropdown-menu" style="display: none; position: absolute; top: 25px; right: 0; background: #fff; border: 1px solid #ccc; border-radius: 4px; z-index: 10;">';
                    echo '<button class="delete-btn" data-id="' . $row['id'] . '" style="padding: 5px 10px; border: none; background: red; color: white; cursor: pointer;">Delete</button>';
                    echo '</div>';
                  }
                  echo '</div><div class="status-date"></div></td>';
                  echo '</tr>';
                }

                $conn->close();

                ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </main>
  </div>




  <!-------ADD---------->

  <div class="Add">
    <div class="left">
      <div class="image-box">
        <img id="selectedImage" src="https://storage.googleapis.com/a1aa/image/0974de8f-6038-40d7-8115-90ee914fa5e7.jpg" alt="Preview Image" />
      </div>
      <button type="button" class="btn-select" onclick="document.getElementById('imageInput').click()">Select Image</button>
      <input type="file" id="imageInput" accept="image/*" style="display: none;" onchange="handleImageSelect(event)">
    </div>

    <form action="../Admin/Cisco4.0/save_room.php" method="POST" onsubmit="return prepareImage()" enctype="multipart/form-data">
      <input type="hidden" name="imageURL" id="imageData">

      <div class="row">
        <div class="field">
          <label for="roomNumber">Room Number</label>
          <input id="roomNumber" name="roomNumber" type="text" placeholder="Type here..." required />
        </div>
        <div class="field">
          <label for="roomFloor">Room Floor</label>
          <input id="roomFloor" name="roomFloor" type="text" placeholder="Type here..." required />
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label for="name">Name</label>
          <input id="name" name="name" type="text" placeholder="Type here..." required />
        </div>
        <div class="field">
          <label for="roomType">Room Type</label>
          <select id="roomType" name="roomType" required>
            <option selected disabled>Select Room Type</option>
            <option>Standard Room</option>
            <option>Deluxe Room</option>
            <option>Executive Room</option>
            <option>Family Suite</option>
            <option>Premier Suite</option>
          </select>
        </div>
      </div>

      <div class="field">
        <label for="price">Room Price</label>
        <input id="price" name="price" type="text" placeholder="₱0.00" required />
      </div>

      <div class="field">
        <label for="facility">Room Facilities</label>
        <textarea id="facility" name="facility" placeholder="e.g. Free WiFi, Air Conditioning, Mini Bar" required></textarea>
      </div>

      <div class="field" style="flex:1 1 100%;">
        <label for="roomDescription">Room Description</label>
        <textarea id="roomDescription" name="roomDescription" placeholder="Type here..." required></textarea>
      </div>

      <button type="submit" class="btn-add">Add</button>
    </form>
  </div>


  <script src="/Admin/Cisco2.0/Cisco3.0/Room.js"></script>
  <script src="/Admin/Cisco2.0/Cisco3.0/Filtering.js"></script>
  <script src="/Admin/Cisco2.0/Cisco3.0/delete_room.js"></script>
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lexus Hotel Dagupan</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="/cisco1.0/cisco1P.css">
  <link rel="stylesheet" href="/cisco1.0/cisco2P.css">
  <link rel="stylesheet" href="/cisco1.0/cisco3P.css">
  <link rel="stylesheet" href="/cisco1.0/cisco4P.css">
  <link rel="stylesheet" href="/cisco1.0/intern/accdetails.css">
  <link rel="stylesheet" href="/cisco1.0/intern/mybookings.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <!-- header nav -->
  <?php session_start(); ?>
  <header>
    <nav class="navbar">
      <div class="logo">DAGUPAN</div>
      <ul class="nav-links">
        <li><a href="#" class="active">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact Us</a></li>

        <?php if (isset($_SESSION['username'])): ?>
          <?php
          $userImage = !empty($_SESSION['user_image'])
            ? $_SESSION['user_image']
            : '/asset/manface.jpg';

          // Fallback if user_email not set in session
          if (!isset($_SESSION['user_email'])) {
            // Optionally fetch from DB
            require_once 'config.php'; // your DB connection
            $stmt = $conn->prepare("SELECT email FROM users WHERE username = ?");
            $stmt->bind_param("s", $_SESSION['username']);
            $stmt->execute();
            $stmt->bind_result($email);
            if ($stmt->fetch()) {
              $_SESSION['user_email'] = $email;
            }
            $stmt->close();
          }

          $userEmail = $_SESSION['user_email'] ?? "Not Provided";
          ?>
          <li class="profile" id="profile">
            <img src="<?= htmlspecialchars($userImage) ?>" alt="User Profile" class="profile-img"
              onerror="this.onerror=null;this.src='/asset/profile.png';">
            <div class="profile-details">
              <span class="username"><?= htmlspecialchars($_SESSION['username']) ?></span>
              <span class="contact"><?= htmlspecialchars($userEmail) ?></span>
            </div>
            <div class="dropdown-arrow" id="dropdownArrow">
              <span class="material-icons-outlined">expand_more</span>
            </div>

            <div class="dropdown-menu profile-menu" id="dropdownMenu" role="menu">
              <div class="profile-header">
                <img src="<?= htmlspecialchars($userImage) ?>" alt="User Image">
                <div>
                  <p class="name"><?= htmlspecialchars($_SESSION['username']) ?></p>
                  <p class="email"><?= htmlspecialchars($userEmail) ?></p>
                </div>
              </div>
              <button class="menu-button" id="manageAccountBtn" type="button">
                <i class="fas fa-cog"></i> Manage account
              </button>
              <button class="menu-button" id="myBookingsBtn" type="button">
                <i class="far fa-calendar-alt"></i> My Bookings
              </button>

              <a href="logout.php" class="menu-button" id="logoutBtn">
                <i class="fas fa-sign-out-alt"></i> Logout
              </a>
              <div class="footer">@LEXUS HOTEL</div>
            </div>
          </li>
        <?php else: ?>
          <li><a href="Login.php" class="login-btn">Login</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>

  <!-- Manage Account Modal -->
  <div id="manageAccountModal" class="modal">
    <div class="modal-content">
      <div class="sidebar">
        <h3>Account</h3>
        <p class="subtitle">Manage your account info</p>
        <button class="sidebar-btn active" data-section="profileSection"><i class="fas fa-user"></i> Profile</button>
        <button class="sidebar-btn" data-section="securitySection"><i class="fas fa-shield-alt"></i> Security</button>
      </div>
      <div class="main-content">
        <div class="modal-header">
          <h4 id="modalTitle">Profile details</h4>
          <span class="manage-close-btn" id="closeManageAccount">&times;</span>
        </div>
        <div id="profileSection" class="section-content">
          <div class="profile-section">
            <div class="prof">
              <span>Profile</span>
              <div class="profile-info">
                <img src="<?= htmlspecialchars($userImage) ?>" alt="User Image" class="account-img">
                <span><?= htmlspecialchars($_SESSION['username']) ?></span>
              </div>
              <button class="profile-update-btn">Update profile</button>
            </div>
            <div class="prof">
              <span>Email</span>
              <span><?= htmlspecialchars($userEmail) ?></span>
            </div>
          </div>
        </div>
        <div id="securitySection" class="section-content" style="display:none;">
          <form id="securityForm" method="POST" action="supdate_security.php">
            <div class="form-group">
              <label>Full Name</label>
              <input type="text" name="name" value="<?= htmlspecialchars($_SESSION['username']) ?>">
            </div>
            <div class="form-group">
              <label>Phone Number</label>
              <input type="tel" name="phone" placeholder="Enter phone number">
            </div>
            <div class="form-group">
              <label>Email Address</label>
              <input type="email" name="email" value="<?= htmlspecialchars($userEmail) ?>">
            </div>
            <div class="form-group">
              <label>New Password</label>
              <input type="password" name="password" placeholder="Enter new password">
            </div>
            <div class="form-actions">
              <button type="submit" class="save-btn">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php include __DIR__ . '/fetch_bookings.php'; ?>
  <!-- My Bookings Modal -->
  <div id="myBookingsModal" class="modal">
    <div class="modal-content bookings-content">
      <div class="modal-header">
        <div class="guest-info-top">
          <img src="/asset/manface.jpg" alt="Guest Image" class="guest-img">
          <div>
            <p class="guest-label"><strong>My Bookings</strong></p>
            <p class="guest-email"><?= htmlspecialchars($username ?? 'Not Logged In') ?></p>
          </div>
        </div>
        <span class="closeBookings" id="closeBookings">&times;</span>
      </div>

      <div class="bookings-body">
        <?php if (!empty($bookings)): ?>
          <?php foreach ($bookings as $booking): ?>
            <div class="booking">
              <div class="room-img-wrapper">
                <img src="<?= htmlspecialchars($booking['image_url'] ?: 'https://via.placeholder.com/150') ?>" alt="Room Image">
              </div>
              <div class="room-details">
                <p><strong>Room Name:</strong> <?= htmlspecialchars($booking['room_name']) ?></p>
                <p><strong>Room Type:</strong> <?= htmlspecialchars($booking['room_type']) ?></p>
                <p><strong>Room Capacity:</strong> <?= htmlspecialchars($booking['room_count']) ?></p>
                <p><strong>Persons:</strong> <?= htmlspecialchars($booking['adult_count'] + $booking['child_count']) ?></p>
                <p><strong>Booked Date:</strong> <?= htmlspecialchars($booking['booked_date']) ?></p>
                <p><strong>Room Facility:</strong> <?= htmlspecialchars($booking['facility']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p style="text-align:center; padding: 20px;">You have no bookings yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>




  <script>
    document.getElementById("securityForm").addEventListener("submit", function(e) {
      e.preventDefault();

      const formData = new FormData(this);

      fetch("update_security.php", {
          method: "POST",
          body: formData
        })
        .then(res => res.json())
        .then(data => {
          alert(data.message);
          if (data.status === "success") {
            location.reload(); // Refresh to update displayed name/email
          }
        })
        .catch(err => console.error(err));
    });

    const isLoggedIn = <?= isset($_SESSION['username']) ? 'true' : 'false' ?>;
  </script>




  <!-- Booking box -->
  <main>
    <section class="hero">
      <img src="/asset/back.jpg" alt="Hotel Image" class="hero-img">
    </section>

    <!-- Booking Box -->
    <div class="booking-box floating">
      <div class="booking-item" id="checkInTrigger">
        <i class="fa-solid fa-calendar-days"></i>
        <div>
          <span class="label">Check In</span>
          <span class="value">Sun, Aug 10</span>
        </div>
      </div>

      <div class="divider"></div>

      <div class="booking-item" id="checkOutTrigger">
        <i class="fa-solid fa-calendar-days"></i>
        <div>
          <span class="label">Check Out</span>
          <span class="value">Mon, Aug 11</span>
        </div>
      </div>

      <div class="divider"></div>

      <div class="booking-item" id="guestTrigger">
        <i class="fa-solid fa-user-group"></i>
        <div>
          <span class="label">Rooms/Guests</span>
          <span class="value" id="guestSummary">1 Room, 2 Guests</span>
        </div>
      </div>

      <button class="search-btn">
        <i class="fa-solid fa-magnifying-glass"></i>
      </button>
    </div>


    <div id="guest-wrapper" style="position: absolute; display: none; z-index: 9999;"></div>
    <div id="calendar-wrapper" class="floating-calendar"></div>
  </main>



  <h2>Recommendation</h2>
  <div class="tabs">
    <div class="tab active" onclick="filterRecommendation('Standard Room')">Standard Room</div>
    <div class="tab" onclick="filterRecommendation('Deluxe Room')">Deluxe Room</div>
    <div class="tab" onclick="filterRecommendation('Executive Room')">Executive Room</div>
    <div class="tab" onclick="filterRecommendation('Family Suite')">Family Suite</div>
    <div class="tab" onclick="filterRecommendation('Premier Suite')">Premier Suite</div>
  </div>

  <div class="scroll-container">
    <?php
    $conn = new mysqli("localhost", "root", "", "hotel_booking");
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }

    $roomTypes = ['Standard Room', 'Deluxe Room', 'Executive Room', 'Family Suite', 'Premier Suite'];

    // Current date, to consider bookings that are active now or in the future
    $today = date('Y-m-d');

    foreach ($roomTypes as $index => $type) {
      // Query to exclude rooms that have bookings overlapping today or in the future
      $sql = "SELECT r.id, r.name, r.room_type, r.room_description, r.price, r.image_url, r.facility
          FROM rooms r
          WHERE r.room_type = '" . $conn->real_escape_string($type) . "'
          AND r.id NOT IN (
            SELECT room_id FROM bookings 
            WHERE check_out_exact >= '$today'
          )
          ORDER BY r.id DESC
          LIMIT 20";
      $result = $conn->query($sql);

      echo '<div class="room-group" data-room-type="' . $type . '" style="' . ($index === 0 ? 'display:block;' : 'display:none;') . '">';
      echo '<div class="room-grid">';

      while ($row = $result->fetch_assoc()) {
        $image = htmlspecialchars($row['image_url']);
        $roomName = htmlspecialchars($row['name']);
        $roomType = htmlspecialchars($row['room_type']);
        $desc = htmlspecialchars($row['room_description']);
        $price = '₱' . number_format($row['price'], 2);
        $facility = htmlspecialchars($row['facility']);

        echo '
    <div class="room-card" 
      data-image="' . $image . '" 
      data-roomname="' . $roomName . '" 
      data-title="' . $roomType . '" 
      data-facility="' . $facility . '" 
      data-price="' . $price . '">
      <img src="' . $image . '" alt="' . $roomName . '" class="hero-img">
      <div class="room-info">
        <div class="room-header">
          <div class="room-title">' . $roomName . '</div>
          <div class="rating"><i class="fa-solid fa-star"></i> ' . number_format(rand(45, 50) / 10, 2) . '</div>
        </div>
        <div class="room-desc">' . $desc . '</div>
        <div class="room-footer">
          <div class="room-price">Price: ' . $price . '</div>
          <button class="book-btn">Book Now</button>
        </div>
      </div>
    </div>';
      }

      echo '</div></div>';
    }

    $conn->close();
    ?>

  </div>

  <!-- POPUP -->
  <div id="bookingPopup" class="popup-overlay">
    <div class="popup-content">
      <span class="close-btn">&times;</span>
      <div class="popup-body">
        <!-- Left: Image -->
        <div class="popup-image">
          <img id="popupImage" src="" alt="Room Image" />
        </div>
        <!-- Right: Details -->
        <div class="popup-details">
          <p><strong>Room Name</strong><br><span id="popupRoomName"></span></p>
          <p><strong>Room Type</strong><br><span id="popupTitle"></span></p>
          <p><strong>Booked Date</strong><br><span id="popupDate"></span></p>
          <p><strong>Facilities</strong><br><span id="popupFacility"></span></p>
          <p><strong>Price</strong><br><span id="popupPrice"></span></p>
          <button id="confirm">Confirm</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Your header nav stays same -->





  <!-- About Section -->
  <section id="about">
    <div class="about-content">
      <h1 class="about-title">About Us</h1>
      <div class="hotel-name">LEXUS DAGUPAN HOTEL</div>
      <div class="hotel-description">
        <p>Welcome to Lexus Hotel, your home of comfort and elegance in the heart of Dagupan City.</p>
        <p>Nestled in the vibrant and culturally rich city of Dagupan, Lexus Hotel offers a unique blend of modern luxury and local charm. Whether you're traveling for business, leisure, or a family getaway, our hotel provides a warm and inviting atmosphere designed to make your stay truly memorable.</p>
        <p>From our on-site restaurant offering delicious Pangasinan-inspired cuisine to our versatile function rooms for events and conferences, we cater to all your needs under one roof.</p>
      </div>
    </div>

    <div class="about-image-wrapper">
      <div class="about-image">
        <img src="/asset/back.jpg" alt="Lexus Dagupan Hotel" />
      </div>
    </div>
  </section>

  <!-- second about -->

  <div class="hotel-section" role="main">
    <div class="column left">
      <p>
        From our on-site restaurant offering delicious Pangasinan-inspired cuisine to our versatile function rooms for events and conferences, we cater to all your needs under one roof.
      </p>
      <div class="image-wrapper image-left-1">
        <img
          src="https://storage.googleapis.com/a1aa/image/1b8d61db-1300-44a1-16af-0a07b6558324.jpg"
          alt="Bedroom with dark blue tufted headboard" />
      </div>
      <p>
        Discover the perfect blend of comfort and elegance. Every detail at Lexus Dagupan Hotel is crafted with care to elevate your stay.
      </p>
    </div>

    <div class="column right">
      <div class="image-wrapper image-right-1">
        <img
          src="https://storage.googleapis.com/a1aa/image/f8939f1e-2306-457a-e7c6-17c4449530cf.jpg"
          alt="Blue bedroom with office corner" />
      </div>
      <p>
        Our warm and inviting ambiance ensures your experience is both relaxing and memorable — whether you’re here for business or leisure.
      </p>
      <div class="image-wrapper image-right-2">
        <img
          src="https://storage.googleapis.com/a1aa/image/dc202263-8a92-493e-8678-20f5df0f3567.jpg"
          alt="Cozy bedroom with warm ambiance" />
      </div>
    </div>
  </div>



  <!-- contact -->
  <div id="contact" class="contact-wrapper">
    <div class="contact-container">
      <?php
      $email = "LexusDagupanHotel@gmail.com";
      $phone = "+09238392724";
      $website = "LexusDagupanHotel.com";
      ?>
      <div class="contact-item">
        <div class="contact-label">Email</div>
        <div class="contact-info">
          <a href="mailto:<?= htmlspecialchars($email); ?>"><?= htmlspecialchars($email); ?></a>
        </div>
      </div>

      <div class="contact-item">
        <div class="contact-label">Phone</div>
        <div class="contact-info">
          <a href="tel:<?= htmlspecialchars($phone); ?>"><?= htmlspecialchars($phone); ?></a>
        </div>
      </div>

      <div class="contact-item">
        <div class="contact-label">Visit our website</div>
        <div class="contact-info">
          <a href="https://<?= htmlspecialchars($website); ?>" target="_blank"><?= htmlspecialchars($website); ?></a>
        </div>
      </div>

      <div class="social-icons">
        <a href="#" aria-label="Facebook" title="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" aria-label="Instagram" title="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" aria-label="Twitter" title="Twitter"><i class="fab fa-twitter"></i></a>
      </div>
    </div>

    <div class="contact-image">
      <img
        src="https://storage.googleapis.com/a1aa/image/64fd509b-0763-4d52-28dc-8088e54f7c21.jpg"
        alt="Hotel pool at night with palm trees and lights" />
    </div>
  </div>



  <script src="/intern/calendarJava/calendar.js"></script>
  <script src="/intern/calendarJava/guest.js"></script>
  <script src="/intern/calendarJava/booknow.js"></script>
</body>

</html>
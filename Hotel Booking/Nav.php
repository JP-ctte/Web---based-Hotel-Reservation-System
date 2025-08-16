<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Lexus Dashboard</title>
  <link rel="stylesheet" href="/Admin/Cisco2.0/nav.css">
  <!-- Google Material Icons Outlined -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
</head>

<body>
  <header class="header">
    <div class="logo">LEXUS</div>
    <div class="header-title">Dashboard</div>
    <div class="search-container">
      <input type="text" class="search-input" placeholder="Search here" aria-label="Search here" />
      <i class="fas fa-search search-icon" aria-hidden="true"></i>
    </div>
    <div class="profile">
      <div class="profile-pic" aria-label="User profile picture placeholder"></div>
      <div class="profile-text">
        <div class="profile-name">Justine Lexus</div>
        <div>Admin</div>
      </div>
    </div>
  </header>

  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <nav class="nav" aria-label="Main navigation">
        <a href="/Admin/Dash.php" tabindex="0">
          <span class="material-icons-outlined" aria-hidden="true">dashboard</span>
          <span>Dashboard</span>
        </a>

        <a href="/Admin/Room.php" tabindex="0">
          <span class="material-icons-outlined" aria-hidden="true">key</span>
          <span>Room</span>
        </a>

        <a href="/Admin/Booking.php" tabindex="0">
          <span class="material-icons-outlined" aria-hidden="true">calendar_month</span>
          <span>Booking</span>
        </a>

        <a href="/Admin/Guest.php" tabindex="0">
          <span class="material-icons-outlined" aria-hidden="true">group</span>
          <span>Guest</span>
        </a>

        <a href="/Admin/Setting.php" tabindex="0">
          <span class="material-icons-outlined" aria-hidden="true">settings</span>
          <span>Settings</span>
        </a>
      </nav>
    </aside>
  </div>

  <script src="/Admin/Cisco2.0/Cisco3.0/Nav.js"></script>
</body>

</html>
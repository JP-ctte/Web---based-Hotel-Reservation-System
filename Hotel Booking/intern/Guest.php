<?php
// This file can be included wherever needed in your PHP app
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Room Selector Exact</title>
  <link rel="stylesheet" href="/cisco1.0/intern/guest.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
</head>

<body>
  <!-- pages/guest.php -->
  <div id="guestSelectorContent" class="floating-box">
    <div class="container" role="region" aria-label="Room and guest selector">
      <div class="row">
        <span class="label">Rooms</span>
        <div class="controls">
          <button1 class="btn-minus" data-type="room"><i class="fas fa-minus"></i></button1>
          <span class="count" id="roomCount">1</span>
          <button1 class="btn-plus" data-type="room"><i class="fas fa-plus"></i></button1>
        </div>
      </div>
      <div class="row">
        <span class="label">Adults</span>
        <div class="controls">
          <button1 class="btn-minus" data-type="adult"><i class="fas fa-minus"></i></button1>
          <span class="count" id="adultCount">2</span>
          <button1 class="btn-plus" data-type="adult"><i class="fas fa-plus"></i></button1>
        </div>
      </div>
      <div class="row">
        <span class="label">Children</span>
        <div class="controls">
          <button1 class="btn-minus" data-type="child"><i class="fas fa-minus"></i></button1>
          <span class="count" id="childCount">0</span>
          <button1 class="btn-plus" data-type="child"><i class="fas fa-plus"></i></button1>
        </div>
      </div>
      <button1 class="update-btn" type="button">Update</button1>
    </div>
  </div>

</body>

</html>
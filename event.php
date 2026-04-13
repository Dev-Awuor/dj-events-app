<?php
$events = [
  1 => ["name" => "DJ Afro Night", "dj" => "DJ Maphorisa", "genre" => "Afrobeats", "date" => "April 20, 2026", "venue" => "Carnivore Grounds, Nairobi", "desc" => "The biggest Afrobeats night in East Africa. Come vibe to the best African sounds.", "image" => "data/images/aditya-chinchure-ZhQCZjr9fHo-unsplash.jpg"],
  2 => ["name" => "Trap City Nairobi", "dj" => "DJ Shinski", "genre" => "Hip Hop", "date" => "May 2, 2026", "venue" => "KICC Rooftop, Nairobi", "desc" => "Hard-hitting trap beats and hip hop classics on Nairobi's iconic rooftop.", "image" => "data/images/noiseporn-JNuKyKXLh8U-unsplash.jpg"],
  3 => ["name" => "Sundowner Sessions", "dj" => "DJ Kent", "genre" => "House", "date" => "May 10, 2026", "venue" => "Alchemist Bar, Nairobi", "desc" => "Smooth deep house and afro-house as the sun sets over Nairobi.", "image" => "data/images/pablo-heimplatz-ZODcBkEohk8-unsplash.jpg"],
  4 => ["name" => "Reggae Sundowner", "dj" => "DJ Kym Nickdee", "genre" => "Reggae", "date" => "May 18, 2026", "venue" => "Uhuru Gardens, Nairobi", "desc" => "Pure roots reggae and dancehall in the heart of the city.", "image" => "data/images/rachel-coyne-U7HLzMO4SIY-unsplash.jpg"],
];

$id    = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$event = $events[$id] ?? $events[1];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($event['name']) ?> | DJ Events</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <h1>🎧 DJ EVENTS</h1>
  <nav>
    <a href="index.html">Home</a>
    <a href="bookings.php">All Bookings</a>
  </nav>
</header>

<div class="event-detail">
  <img src="<?= htmlspecialchars($event['image']) ?>" alt="<?= htmlspecialchars($event['name']) ?>" class="event-hero-img">
  
  <span class="genre-tag"><?= htmlspecialchars($event['genre']) ?></span>
  <h2><?= htmlspecialchars($event['name']) ?></h2>
  <p>📅 <?= htmlspecialchars($event['date']) ?></p>
  <p>📍 <?= htmlspecialchars($event['venue']) ?></p>
  <p>🎤 <?= htmlspecialchars($event['dj']) ?></p>
  <p style="margin-top:12px; color:#ccc;"><?= htmlspecialchars($event['desc']) ?></p>

  <hr>
  <h3 style="margin-bottom:18px; color:var(--accent);">Reserve Your Spot</h3>

  <form action="book.php" method="POST" onsubmit="return validateBooking()">
    <input type="hidden" name="event_id"   value="<?= $id ?>">
    <input type="hidden" name="event_name" value="<?= htmlspecialchars($event['name']) ?>">

    <label>Full Name</label>
    <input type="text" id="name" name="name" placeholder="e.g. Lloyd Awuor">

    <label>Email Address</label>
    <input type="email" id="email" name="email" placeholder="e.g. lloyd@email.com">

    <label>Number of Tickets</label>
    <select name="tickets">
      <option value="1">1</option>
      <option value="2">2</option>
      <option value="3">3</option>
      <option value="4">4+</option>
    </select>

    <label>Message (optional notes)</label>
    <textarea id="message" name="message" rows="3" placeholder="Any special requests..."></textarea>

    <button type="submit" id="submitBtn">Confirm Booking</button>
  </form>
</div>

<footer>© 2026 DJ Events App — Built by Lloyd Awuor</footer>
<script src="script.js"></script>
</body>
</html>
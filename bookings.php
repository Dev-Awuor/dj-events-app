<?php
$bookings = [];
$file = 'data/bookings.txt';
if (file_exists($file)) {
  $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    $parts = explode('|', $line);
    if (count($parts) === 6) {
      $bookings[] = $parts;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All Bookings | DJ Events</title>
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

<div class="bookings-wrap">
  <h2>📋 All Bookings</h2>
  <?php if (empty($bookings)): ?>
    <p style="color:#aaa;">No bookings yet.</p>
  <?php else: ?>
  <table>
    <thead>
      <tr>
        <th>Date</th>
        <th>Name</th>
        <th>Email</th>
        <th>Event</th>
        <th>Tickets</th>
        <th>Message</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($bookings as $b): ?>
      <tr>
        <td><?= htmlspecialchars($b[0]) ?></td>
        <td><?= htmlspecialchars($b[1]) ?></td>
        <td><?= htmlspecialchars($b[2]) ?></td>
        <td><?= htmlspecialchars($b[3]) ?></td>
        <td><?= htmlspecialchars($b[4]) ?></td>
        <td><?= htmlspecialchars($b[5]) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<footer>© 2026 DJ Events App — Built by Lloyd Awuor</footer>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.html');
  exit;
}

$name       = htmlspecialchars(trim($_POST['name']      ?? ''));
$email      = htmlspecialchars(trim($_POST['email']     ?? ''));
$event_name = htmlspecialchars(trim($_POST['event_name']?? ''));
$tickets    = htmlspecialchars(trim($_POST['tickets']   ?? '1'));
$message    = htmlspecialchars(trim($_POST['message']   ?? ''));
$timestamp  = date('Y-m-d H:i:s');

// Save to flat file
$line = implode('|', [$timestamp, $name, $email, $event_name, $tickets, $message]) . "\n";
file_put_contents('data/bookings.txt', $line, FILE_APPEND | LOCK_EX);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking Confirmed | DJ Events</title>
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
  <div class="success-msg">
    ✅ Booking confirmed! See you at <strong><?= $event_name ?></strong>, <?= $name ?>!
  </div>
  <p style="color:#aaa;">A confirmation has been recorded for <strong><?= $email ?></strong>.</p>
  <p style="color:#aaa; margin-top:8px;">Tickets booked: <strong><?= $tickets ?></strong></p>
  <br>
  <a href="index.html" style="color:#e94560;">← Back to Events</a>
</div>

<footer>© 2026 DJ Events App — Built by Lloyd Awuor</footer>
</body>
</html>

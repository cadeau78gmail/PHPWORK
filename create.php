<?php
include "db.php";

// Auto assign next seat number
$seat_result = $conn->query("SELECT MAX(seat_number) as last_seat FROM bookings");
$seat_row = $seat_result->fetch_assoc();
$next_seat = ($seat_row['last_seat'] == null) ? 1 : $seat_row['last_seat'] + 1;

$message = "";
$message_type = "";

// Check if venue is full
if($next_seat > 1000) {
    $message = "❌ Sorry, the venue is full! No seats available.";
    $message_type = "error";
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $event = $_POST['event'];
    $seat = $_POST['seat_number'];
    $date = $_POST['date'];

    $sql = "INSERT INTO bookings(name, email, event, seat_number, date) VALUES ('$name', '$email', '$event', '$seat', '$date')";

    if($conn->query($sql)) {
        $message = "✅ Booking added! Your seat is: $seat";
        $message_type = "success";
        // Recalculate next seat
        $seat_result = $conn->query("SELECT MAX(seat_number) as last_seat FROM bookings");
        $seat_row = $seat_result->fetch_assoc();
        $next_seat = $seat_row['last_seat'] + 1;
    } else {
        $message = "❌ Error: " . $conn->error;
        $message_type = "error";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Booking</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { background-color: #0a0a0a; color: #00ff00; font-family: 'Courier New', monospace; text-align: center; padding: 40px 20px; }
    h1 { color: #00ff00; margin-bottom: 30px; font-size: 28px; letter-spacing: 3px; text-shadow: 0 0 10px #00ff00; }
    .message { display: inline-block; padding: 14px 30px; border-radius: 8px; font-size: 15px; margin-bottom: 25px; letter-spacing: 1px; animation: fadeIn 0.5s ease; }
    .success { background-color: #001a00; border: 2px solid #00ff00; color: #00ff00; box-shadow: 0 0 15px rgba(0,255,0,0.3); }
    .error { background-color: #1a0000; border: 2px solid #ff4444; color: #ff4444; box-shadow: 0 0 15px rgba(255,68,68,0.3); }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    form { background-color: #0f0f0f; padding: 30px 40px; border-radius: 10px; display: inline-block; border: 2px solid #00ff00; box-shadow: 0 0 20px rgba(0,255,0,0.2); min-width: 350px; }
    .form-group { margin-bottom: 15px; text-align: left; }
    .form-group label { display: block; margin-bottom: 5px; color: #009900; font-size: 12px; letter-spacing: 2px; }
    .form-group input { width: 100%; padding: 10px 14px; border: 1px solid #00ff00; border-radius: 6px; background-color: #000; color: #00ff00; font-size: 14px; font-family: 'Courier New', monospace; outline: none; transition: 0.3s; }
    .form-group input:focus { box-shadow: 0 0 10px rgba(0,255,0,0.4); }
    .seat-display { background:#001a00; border:2px solid #00ff00; border-radius:6px; padding:10px 14px; color:#00ff00; font-size:20px; font-weight:bold; text-align:center; letter-spacing:3px; }
    button { width: 100%; margin-top: 10px; padding: 12px; background-color: #00ff00; color: #000; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: bold; font-family: 'Courier New', monospace; transition: 0.3s; }
    button:hover { background-color: #00cc00; }
    .btn-back { display: inline-block; margin-bottom: 20px; padding: 10px 20px; background-color: transparent; color: #00ff00; border: 2px solid #00ff00; border-radius: 8px; text-decoration: none; font-family: 'Courier New', monospace; font-size: 14px; transition: 0.3s; }
    .btn-back:hover { background-color: #00ff00; color: #000; }
  </style>
</head>
<body>

  <a href="index.php" class="btn-back">⬅ Back to Dashboard</a>
  <h1>🎶 Add a New Booking</h1>

  <?php if($message != "") { ?>
    <div class="message <?php echo $message_type; ?>"><?php echo $message; ?></div>
  <?php } ?>

  <?php if($next_seat <= 1000): ?>
  <form method="POST" action="create.php">
    <div class="form-group">
      <label>FULL NAME</label>
      <input type="text" name="name" placeholder="Enter full name" required>
    </div>
    <div class="form-group">
      <label>EMAIL ADDRESS</label>
      <input type="email" name="email" placeholder="Enter email" required>
    </div>
    <div class="form-group">
      <label>EVENT NAME</label>
      <input type="text" name="event" placeholder="Enter event name" required>
    </div>
    <div class="form-group">
      <label>YOUR SEAT NUMBER</label>
      <div class="seat-display">🎫 Seat <?php echo $next_seat; ?></div>
      <input type="hidden" name="seat_number" value="<?php echo $next_seat; ?>">
    </div>
    <div class="form-group">
      <label>DATE</label>
      <input type="date" name="date" required>
    </div>
    <button type="submit">💾 Save Booking</button>
  </form>
  <?php endif; ?>

</body>
</html>
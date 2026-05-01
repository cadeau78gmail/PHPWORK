<?php
include "db.php";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $event = $_POST['event'];
    $seat = $_POST['seat_number'];
    $date = $_POST['date'];

    $sql = "UPDATE bookings SET name='$name', email='$email', event='$event', seat_number='$seat', date='$date' WHERE id=$id";

    if($conn->query($sql) === TRUE) {
        echo "<script>alert('Booking updated successfully!'); window.location='read.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Booking</title>
  <style>
    body { background-color: #000; color: #1d211d; font-family: Arial, sans-serif; text-align: center; padding: 30px; }
    h1 { color: #00ff00; margin-bottom: 20px; }
    form { background-color: #111; padding: 20px; border-radius: 10px; display: inline-block; border: 2px solid #00ff00; }
    input { margin: 10px; padding: 10px; border: 1px solid #00ff00; border-radius: 5px; background-color: #000; color: #00ff00; }
    button { background-color: #111; color: #00ff00; border: 2px solid #00ff00; padding: 10px 20px; cursor: pointer; border-radius: 6px; transition: 0.3s; }
    button:hover { background-color: #00ff00; color: #000; }
  </style>
</head>
<body>
  <h1>✏️ Edit Booking</h1>
  <?php
  $id = $_GET['id'];
  $result = $conn->query("SELECT * FROM bookings WHERE id=$id");
  $row = $result->fetch_assoc();
  ?>
  <form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br>
    <input type="text" name="event" value="<?php echo $row['event']; ?>" required><br>
    <input type="text" name="seat_number" value="<?php echo $row['seat_number']; ?>" required><br>
    <input type="date" name="date" value="<?php echo $row['date']; ?>" required><br>
    <button type="submit">Update Booking</button>
  </form>
</body>
</html>
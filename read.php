<?php
include "db.php";
$search = "";
if(isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM bookings WHERE name LIKE '%$search%' OR event LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM bookings";
}
$result = $conn->query($sql);
$total = $result->num_rows;
?>
<!DOCTYPE html>
<html>
<head>
  <title>View Bookings</title>
  <style>
    body { background:#000; color:#00ff00; font-family:Arial; padding:20px; text-align:center; }
    table { width:90%; margin:auto; border-collapse:collapse; border:2px solid #00ff00; }
    th,td { border:1px solid #00ff00; padding:10px; }
    th { background:#001a00; }
    tr:hover td { background:#001a00; }
    input { padding:10px; width:300px; background:#000; border:2px solid #00ff00; color:#00ff00; border-radius:6px; }
    .btn { padding:8px 14px; border:2px solid #00ff00; color:#00ff00; background:#000; border-radius:6px; text-decoration:none; margin:3px; display:inline-block; }
    .btn:hover { background:#00ff00; color:#000; }
    .del { border-color:#ff4444; color:#ff4444; }
    .del:hover { background:#ff4444; color:#000; }
  </style>
</head>
<body>
  <h1>🎶 All Bookings</h1>

  <form method="GET" action="read.php">
    <input type="text" name="search" placeholder="Search name or event..." value="<?php echo $search; ?>">
    <button class="btn" type="submit">🔍 Search</button>
    <?php if($search != "") echo "<a class='btn del' href='read.php'>✕ Clear</a>"; ?>
  </form>

  <br>
  <div style="display:flex; justify-content:space-between; width:90%; margin:auto;">
    <a class="btn" href="index.php">⬅ Dashboard</a>
    <span>Total: <?php echo $total; ?> booking(s)</span>
    <a class="btn" href="create.php">➕ Add Booking</a>
  </div>
  <br>

  <table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Event</th><th>Seat</th><th>Date</th><th>Actions</th></tr>
    <?php if($total > 0): while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['email']; ?></td>
      <td><?php echo $row['event']; ?></td>
      <td><?php echo $row['seat_number']; ?></td>
      <td><?php echo $row['date']; ?></td>
      <td>
        <a class="btn" href="update.php?id=<?php echo $row['id']; ?>">✏️ Edit</a>
        <a class='btn btn-delete' href='delete.php?id=<?php echo $row["id"]; ?>' onclick='return confirm("Are you sure you want to delete this booking?")'>🗑️ Delete</a>
      </td>
    </tr>
    <?php endwhile; else: ?>
    <tr><td colspan="7">⚠ No bookings found</td></tr>
    <?php endif; ?>
  </table>
</body>
</html>
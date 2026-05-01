<?php
session_start();
include "db.php";

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle logout
if(isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";
$edit_id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;

if(isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    if($conn->query("DELETE FROM bookings WHERE id=$delete_id")) {
        $message = "✅ Booking deleted successfully.";
        $message_type = "success";
        if($edit_id === $delete_id) {
            $edit_id = 0;
        }
    } else {
        $message = "❌ Could not delete booking: " . $conn->error;
        $message_type = "error";
    }
}

if($_SERVER["REQUEST_METHOD"] === "POST") {
    if(isset($_POST['action']) && $_POST['action'] === 'add') {
        $name = $conn->real_escape_string(trim($_POST['name']));
        $email = $conn->real_escape_string(trim($_POST['email']));
        $event = $conn->real_escape_string(trim($_POST['event']));
        $seat = intval($_POST['seat_number']);
        $date = $conn->real_escape_string($_POST['date']);

        if($seat > 1000) {
            $message = "❌ The venue is full. No seats remain.";
            $message_type = "error";
        } else {
            $sql = "INSERT INTO bookings (name, email, event, seat_number, date) VALUES ('$name', '$email', '$event', '$seat', '$date')";
            if($conn->query($sql)) {
                $message = "✅ Booking added successfully. Seat #$seat reserved.";
                $message_type = "success";
            } else {
                $message = "❌ Error saving booking: " . $conn->error;
                $message_type = "error";
            }
        }
    }

    if(isset($_POST['action']) && $_POST['action'] === 'update') {
        $id = intval($_POST['id']);
        $name = $conn->real_escape_string(trim($_POST['name']));
        $email = $conn->real_escape_string(trim($_POST['email']));
        $event = $conn->real_escape_string(trim($_POST['event']));
        $seat = intval($_POST['seat_number']);
        $date = $conn->real_escape_string($_POST['date']);

        $sql = "UPDATE bookings SET name='$name', email='$email', event='$event', seat_number='$seat', date='$date' WHERE id=$id";
        if($conn->query($sql)) {
            $message = "✅ Booking updated successfully.";
            $message_type = "success";
            $edit_id = $id;
        } else {
            $message = "❌ Update failed: " . $conn->error;
            $message_type = "error";
        }
    }
}

$edit_booking = null;
if($edit_id > 0) {
    $result_edit = $conn->query("SELECT * FROM bookings WHERE id=$edit_id");
    $edit_booking = $result_edit->fetch_assoc();
    if(!$edit_booking) {
        $edit_id = 0;
    }
}

$sql = "SELECT * FROM bookings ORDER BY id DESC";
$result = $conn->query($sql);
$total = $result ? $result->num_rows : 0;

$seat_result = $conn->query("SELECT MAX(seat_number) as last_seat FROM bookings");
$seat_row = $seat_result->fetch_assoc();
$next_seat = ($seat_row['last_seat'] === null) ? 1 : intval($seat_row['last_seat']) + 1;
if($next_seat > 1000) {
    $next_seat = 1001;
}

$booked = 0;
$remaining = 0;
$percentage = 0;
$count_result = $conn->query("SELECT COUNT(*) as total FROM bookings");
if($count_result) {
    $row = $count_result->fetch_assoc();
    $booked = intval($row['total']);
    $remaining = max(0, 1000 - $booked);
    $percentage = round(($booked / 1000) * 100);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Booking Manager</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: #f5f8ff; color: #0f172a; font-family: 'Inter', 'Segoe UI', sans-serif; }
    a { color: inherit; text-decoration: none; }

    .page-wrap { min-height: 100vh; padding: 24px; }
    .top-bar {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 16px;
      margin-bottom: 24px;
      flex-wrap: wrap;
      position: relative;
    }

    .brand {
      text-align: center;
      font-size: 26px;
      font-weight: 900;
      color: #2563eb;
      line-height: 1.3;
    }

    .brand small {
      display: block;
      font-size: 14px;
      font-weight: 700;
      color: #0f172a;
      margin-top: 4px;
    }

    .logout-btn {
      position: absolute;
      right: 0;
      top: 50%;
      transform: translateY(-50%);
      padding: 12px 24px;
      background: #0f172a;
      color: #ffffff;
      border-radius: 999px;
      font-weight: 700;
      white-space: nowrap;
    }

    .layout {
      display: grid;
      grid-template-columns: 320px 1fr 320px;
      gap: 24px;
      align-items: stretch;
    }

    .panel {
      display: flex;
      flex-direction: column;
      min-height: 100%;
      max-height: 720px;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 24px;
      box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
      padding: 24px;
    }
    .panel h3 {
      font-size: 18px;
      letter-spacing: 0.4px;
      color: #0f172a;
      margin-bottom: 18px;
    }
    .panel p { color: #475569; line-height: 1.7; }

    .card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 24px;
      padding: 24px;
      margin-bottom: 24px;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
    }
    .card strong {
      display: block;
      margin-bottom: 14px;
      color: #0f172a;
      letter-spacing: 0.2px;
      font-size: 16px;
    }

    .form-group { margin-bottom: 16px; }
    .form-group label {
      display: block;
      margin-bottom: 8px;
      color: #334155;
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 0.8px;
    }
    .form-group input,
    .form-group select {
      width: 100%;
      padding: 14px 16px;
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      border-radius: 14px;
      color: #0f172a;
      font-size: 14px;
    }
    .form-group input:focus,
    .form-group select:focus {
      outline: 2px solid rgba(59, 130, 246, 0.35);
      border-color: #93c5fd;
    }
    .button-row {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      justify-content: stretch;
      align-items: center;
    }
    .button-row button,
    .button-row .btn-link {
      flex: 1;
      border: 0;
      border-radius: 999px;
      padding: 14px 16px;
      cursor: pointer;
      font-weight: 700;
      transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .button-row button:hover,
    .button-row .btn-link:hover { transform: translateY(-1px); }

    .btn-primary { background: #2563eb; color: #ffffff; box-shadow: 0 10px 24px rgba(37, 99, 235, 0.24); }
    .btn-secondary { background: #f8fafc; color: #334155; border: 1px solid #cbd5e1; }
    .btn-delete { background: #0f172a; color: #ffffff; }
    .btn-small { padding: 8px 12px; font-size: 13px; }

    .dashboard-summary {
      display: grid;
      grid-template-columns: repeat(2, minmax(120px, 1fr));
      gap: 14px;
      margin-bottom: 18px;
    }
    .stat-card {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 20px;
      padding: 14px 16px;
      min-height: 84px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 6px;
    }
    .stat-card span {
      display: block;
      font-size: 11px;
      letter-spacing: 0.8px;
      color: #64748b;
      text-transform: uppercase;
    }
    .stat-card strong {
      font-size: 24px;
      color: #0f172a;
      letter-spacing: 0.2px;
    }
    .chart-panel {
      text-align: center;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 24px;
      padding: 16px;
      margin-bottom: 16px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }
    .chart-panel h3 {
      margin-bottom: 10px;
      color: #0f172a;
      font-size: 15px;
      letter-spacing: 0.4px;
    }
    .chart-panel canvas {
      width: 100%;
      max-width: 180px;
      height: auto;
      margin: 0 auto;
      display: block;
    }

    .table-wrap {
      flex: 1;
      max-height: 430px;
      overflow: auto;
      border-radius: 24px;
      border: 1px solid #e2e8f0;
      background: #ffffff;
      box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 780px;
    }
    th, td {
      padding: 16px 14px;
      text-align: left;
      border-bottom: 1px solid #e2e8f0;
      color: #334155;
      font-size: 14px;
    }
    th {
      color: #0f172a;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      font-size: 12px;
      background: #f8fafc;
    }
    tr:hover { background: #f8fafc; }

    .badge {
      display: inline-flex;
      padding: 8px 12px;
      border-radius: 999px;
      font-size: 12px;
      color: #0f172a;
      background: #dbeafe;
      font-weight: 700;
    }

    .alert {
      border-radius: 18px;
      padding: 16px 20px;
      margin-bottom: 20px;
      border: 1px solid transparent;
      line-height: 1.6;
      box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
    }
    .alert.success { background: #ecfdf5; border-color: #86efac; color: #164e63; }
    .alert.error { background: #fee2e2; border-color: #fca5a5; color: #7f1d1d; }

    .empty-state { padding: 40px 0; color: #64748b; }
  </style>
</head>
<body>
  <div class="page-wrap">
    <div class="top-bar">
      <div class="brand">
        Concert Booking Manager
        <small>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></small>
      </div>
      <a href="index.php?logout=1" class="logout-btn">Logout</a>
    </div>

    <?php if($message !== ""): ?>
      <div class="alert <?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="layout">
      <div>
        <div class="card">
          <strong>➕ Add New Booking</strong>
          <form method="POST" action="index.php">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
              <label>Name</label>
              <input type="text" name="name" placeholder="Customer name" required>
            </div>
            <div class="form-group">
              <label>Email</label>
              <input type="email" name="email" placeholder="Customer email" required>
            </div>
            <div class="form-group">
              <label>Event</label>
              <input type="text" name="event" placeholder="Event name" required>
            </div>
            <div class="form-group">
              <label>Seat Number</label>
              <input type="text" value="Seat #<?php echo $next_seat <= 1000 ? $next_seat : 'Full'; ?>" disabled>
              <input type="hidden" name="seat_number" value="<?php echo $next_seat; ?>">
            </div>
            <div class="form-group">
              <label>Date</label>
              <input type="date" name="date" required>
            </div>
            <div class="button-row">
              <button type="submit" class="btn-primary" <?php echo $next_seat > 1000 ? 'disabled' : ''; ?>>Save Booking</button>
            </div>
          </form>
        </div>
      </div>

      <div>
        <div class="panel">

          <div class="dashboard-summary">
            <div class="stat-card">
              <span>Total bookings</span>
              <strong><?php echo $total; ?></strong>
            </div>
            <div class="stat-card">
              <span>Seats booked</span>
              <strong><?php echo $booked; ?></strong>
            </div>
            <div class="stat-card">
              <span>Seats remaining</span>
              <strong><?php echo $remaining; ?></strong>
            </div>
            <div class="stat-card">
              <span>Venue capacity</span>
              <strong>1000</strong>
            </div>
          </div>
          <div class="chart-panel">
            <h3>Booking Capacity</h3>
            <canvas id="donutChart" width="220" height="220"></canvas>
            <div class="button-row" style="margin-top: 24px;">
              <a class="btn-primary" href="view-bookings.php" style="padding: 14px 20px; display: inline-block; text-align: center; border-radius: 999px; font-weight: 700; box-shadow: 0 10px 24px rgba(37, 99, 235, 0.24); transition: transform 0.18s ease;">View Bookings</a>
            </div>
          </div>
        </div>
      </div>

      <div>
        <div class="card">
          <strong>✏️ Edit Booking</strong>
          <?php if($edit_booking): ?>
            <form method="POST" action="index.php">
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="id" value="<?php echo $edit_booking['id']; ?>">
              <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($edit_booking['name']); ?>" required>
              </div>
              <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($edit_booking['email']); ?>" required>
              </div>
              <div class="form-group">
                <label>Event</label>
                <input type="text" name="event" value="<?php echo htmlspecialchars($edit_booking['event']); ?>" required>
              </div>
              <div class="form-group">
                <label>Seat Number</label>
                <input type="number" name="seat_number" value="<?php echo intval($edit_booking['seat_number']); ?>" required>
              </div>
              <div class="form-group">
                <label>Date</label>
                <input type="date" name="date" value="<?php echo htmlspecialchars($edit_booking['date']); ?>" required>
              </div>
              <div class="button-row">
                <button type="submit" class="btn-primary">Update Booking</button>
                <a class="btn-secondary btn-link" href="index.php">Clear</a>
              </div>
            </form>
          <?php else: ?>
            <p class="empty-state">Choose a booking from the table in the middle to edit its details.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <script>
    const chartCanvas = document.getElementById('donutChart');
    if(chartCanvas) {
      const ctx = chartCanvas.getContext('2d');
      const cx = chartCanvas.width / 2;
      const cy = chartCanvas.height / 2;
      const radius = 72;
      const thickness = 18;
      const booked = <?php echo $booked; ?>;
      const totalSeats = 1000;
      const filledAngle = (booked / totalSeats) * Math.PI * 2;

      function drawChart(value) {
        ctx.clearRect(0, 0, chartCanvas.width, chartCanvas.height);
        ctx.beginPath();
        ctx.arc(cx, cy, radius, 0, Math.PI * 2);
        ctx.strokeStyle = '#2563eb';
        ctx.lineWidth = thickness;
        ctx.stroke();

        ctx.beginPath();
        ctx.arc(cx, cy, radius, -Math.PI / 2, -Math.PI / 2 + value);
        ctx.strokeStyle = '#60a5fa';
        ctx.lineWidth = thickness;
        ctx.shadowColor = '#60a5fa';
        ctx.shadowBlur = 16;
        ctx.stroke();
        ctx.shadowBlur = 0;

        ctx.fillStyle = '#0f172a';
        ctx.font = 'bold 26px Segoe UI';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(booked + '/' + totalSeats, cx, cy - 8);

        ctx.font = '14px Segoe UI';
        ctx.fillStyle = '#0f172a';
        ctx.fillText('Booked seats', cx, cy + 20);
      }

      let currentAngle = 0;
      function animateChart() {
        if(currentAngle < filledAngle) {
          drawChart(Math.min(currentAngle, filledAngle));
          currentAngle += 0.05;
          requestAnimationFrame(animateChart);
        } else {
          drawChart(filledAngle);
        }
      }
      animateChart();
    }
  </script>
</body>
</html>
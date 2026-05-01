<?php
session_start();
include "db.php";

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

if(isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    if($conn->query("DELETE FROM bookings WHERE id=$delete_id")) {
        $message = "✅ Booking deleted successfully.";
        $message_type = "success";
    } else {
        $message = "❌ Could not delete booking: " . $conn->error;
        $message_type = "error";
    }
}

$search_sql = "";
if($search !== "") {
    $escaped = $conn->real_escape_string($search);
    $search_sql = " WHERE name LIKE '%$escaped%' OR event LIKE '%$escaped%' OR email LIKE '%$escaped%' ";
}

$sql = "SELECT * FROM bookings" . $search_sql . " ORDER BY id DESC";
$result = $conn->query($sql);
$total = $result ? $result->num_rows : 0;
?>
<!DOCTYPE html>
<html>
<head>
  <title>View Bookings - Concert Booking</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: #f5f8ff; color: #0f172a; font-family: 'Inter', 'Segoe UI', sans-serif; }
    a { color: inherit; text-decoration: none; }
    .page-wrap { min-height: 100vh; padding: 24px; }
    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      margin-bottom: 24px;
      flex-wrap: wrap;
    }
    .brand { font-size: 26px; letter-spacing: 0.4px; color: #0f172a; }
    .brand small { display: block; font-size: 13px; color: #475569; margin-top: 6px; }
    .search-box {
      display: inline-flex;
      width: 100%;
      max-width: 460px;
      border: 1px solid #cbd5e1;
      border-radius: 999px;
      overflow: hidden;
      background: #ffffff;
      box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08);
    }
    .search-box input {
      flex: 1;
      padding: 14px 18px;
      border: none;
      background: transparent;
      color: #0f172a;
      font-size: 15px;
      outline: none;
    }
    .search-box button {
      border: none;
      padding: 0 20px;
      background: #2563eb;
      color: #ffffff;
      font-weight: 700;
      cursor: pointer;
    }
    .btn-primary {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 0;
      border-radius: 999px;
      padding: 14px 24px;
      background: #2563eb;
      color: #ffffff;
      font-weight: 700;
      cursor: pointer;
      transition: transform 0.18s ease, box-shadow 0.18s ease;
      box-shadow: 0 10px 24px rgba(37, 99, 235, 0.24);
    }
    .btn-primary:hover { transform: translateY(-1px); }
    .btn-secondary {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 0;
      border-radius: 999px;
      padding: 12px 20px;
      background: #f8fafc;
      color: #334155;
      font-weight: 700;
      cursor: pointer;
      border: 1px solid #cbd5e1;
    }
    .alert { border-radius: 18px; padding: 16px 20px; margin-bottom: 20px; border: 1px solid transparent; line-height: 1.6; box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06); }
    .alert.success { background: #ecfdf5; border-color: #86efac; color: #164e63; }
    .alert.error { background: #fee2e2; border-color: #fca5a5; color: #7f1d1d; }
    .table-wrap { overflow: auto; border-radius: 24px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08); }
    table { width: 100%; border-collapse: collapse; min-width: 780px; }
    th, td { padding: 16px 14px; text-align: left; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 14px; }
    th { color: #0f172a; letter-spacing: 0.8px; text-transform: uppercase; font-size: 12px; background: #f8fafc; }
    tr:hover { background: #f8fafc; }
    .btn-small { display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; padding: 8px 12px; font-size: 13px; font-weight: 700; }
    .btn-secondary.btn-small { background: #f8fafc; color: #334155; border: 1px solid #cbd5e1; }
    .btn-delete { background: #0f172a; color: #ffffff; }
    .action-buttons { display: flex; gap: 10px; flex-wrap: wrap; }
    .empty-state { padding: 40px 0; color: #64748b; }
  </style>
</head>
<body>
  <div class="page-wrap">
    <div class="top-bar">
      <div class="brand">
        Booking List
        <small>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></small>
      </div>

      <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; width: 100%; max-width: 740px;">
        <form class="search-box" method="GET" action="view-bookings.php" style="flex: 1; min-width: 240px;">
          <input type="text" name="search" placeholder="Search by name, event or email..." value="<?php echo htmlspecialchars($search); ?>">
          <button type="submit">Search</button>
        </form>
        <a class="btn-primary" href="index.php">Dashboard</a>
        <a class="btn-primary" href="index.php">Add Booking</a>
        <a class="btn-secondary" href="index.php?logout=1">Logout</a>
      </div>
    </div>

    <?php if($message !== ""): ?>
      <div class="alert <?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Event</th>
            <th>Seat</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if($total > 0 && $result): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['event']); ?></td>
                <td><?php echo htmlspecialchars($row['seat_number']); ?></td>
                <td><?php echo htmlspecialchars($row['date']); ?></td>
                <td>
                  <div class="action-buttons">
                    <a class="btn-secondary btn-small" href="index.php?edit=<?php echo $row['id']; ?>">Edit</a>
                    <a class="btn-secondary btn-small btn-delete" href="view-bookings.php?delete_id=<?php echo $row['id']; ?>&search=<?php echo urlencode($search); ?>" onclick="return confirm('Delete this booking?');">Delete</a>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7" class="empty-state" style="text-align:center;">No bookings found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
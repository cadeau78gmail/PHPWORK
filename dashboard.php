<!DOCTYPE html>
<html>
<head>
  <title>Concert Booking Dashboard</title>
  <style>
    body {
      background-color: #000; /* black background */
      color: #00ff00; /* neon green text */
      font-family: Arial, sans-serif;
      text-align: center;
      padding: 50px;
    }

    h1 {
      color: #00ff00;
      margin-bottom: 30px;
    }

    .btn {
      background-color: #111; /* dark black button */
      color: #00ff00; /* green text */
      border: 2px solid #00ff00;
      padding: 15px 30px;
      margin: 10px;
      cursor: pointer;
      font-size: 18px;
      border-radius: 8px;
      transition: 0.3s;
    }

    .btn:hover {
      background-color: #00ff00;
      color: #000; /* invert colors on hover */
    }

    .container {
      background-color: #111;
      padding: 40px;
      border-radius: 10px;
      display: inline-block;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>🎶 Concert Booking Dashboard</h1>
    <button class="btn" onclick="window.location.href='index.php'">Add Booking</button>
    <button class="btn" onclick="window.location.href='read.php'">View Bookings</button>
  </div>
</body>
</html>

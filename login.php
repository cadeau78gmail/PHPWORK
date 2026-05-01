<?php
session_start();
include "db.php";

// Create users table if it doesn't exist
$create_table = "CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  reset_token VARCHAR(255) NULL,
  reset_token_expires DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($create_table);

$message = "";
$message_type = "";
$active_tab = "login";

// Handle login
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login_btn'])) {
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = $_POST['password'];
    
    $sql = "SELECT id, username, password FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: index.php");
            exit();
        } else {
            $message = "❌ Invalid email or password.";
            $message_type = "error";
            $active_tab = "login";
        }
    } else {
        $message = "❌ Invalid email or password.";
        $message_type = "error";
        $active_tab = "login";
    }
}

// Handle signup
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup_btn'])) {
    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['signup_email']));
    $password = $_POST['signup_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if(strlen($username) < 3) {
        $message = "❌ Username must be at least 3 characters.";
        $message_type = "error";
        $active_tab = "signup";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "❌ Invalid email address.";
        $message_type = "error";
        $active_tab = "signup";
    } elseif(strlen($password) < 6) {
        $message = "❌ Password must be at least 6 characters.";
        $message_type = "error";
        $active_tab = "signup";
    } elseif($password !== $confirm_password) {
        $message = "❌ Passwords do not match.";
        $message_type = "error";
        $active_tab = "signup";
    } else {
        // Check if email already exists
        $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
        if($check && $check->num_rows > 0) {
            $message = "❌ Email already registered.";
            $message_type = "error";
            $active_tab = "signup";
        } else {
            // Hash password and create account
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
            
            if($conn->query($sql)) {
                $message = "✅ Account created successfully! Please log in.";
                $message_type = "success";
                $active_tab = "login";
            } else {
                $message = "❌ Error creating account: " . $conn->error;
                $message_type = "error";
                $active_tab = "signup";
            }
        }
    }
}

// Redirect if already logged in
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login / Sign Up - Zenith Concert Booking</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { 
      color: #0f172a;
      font-family: 'Inter', 'Segoe UI', sans-serif;
      min-height: 100vh;
      display: flex;
      margin: 0;
      padding: 0;
    }
    
    .login-wrapper {
      display: flex;
      width: 100%;
      min-height: 100vh;
    }

    .left-section {
      flex: 1;
      background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
      min-height: 100vh;
    }

    .brand-text {
      font-size: 56px;
      font-weight: 700;
      color: white;
      text-align: center;
      letter-spacing: -1px;
      line-height: 1.2;
      text-transform: capitalize;
    }

    .right-section {
      flex: 1;
      background: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
      min-height: 100vh;
    }

    .auth-container {
      width: 100%;
      max-width: 420px;
      background: #ffffff;
      border-radius: 28px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
      overflow: hidden;
    }

    .auth-header {
      background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
      color: #ffffff;
      padding: 36px 28px;
      text-align: center;
    }

    .auth-header h1 {
      font-size: 26px;
      letter-spacing: 0.4px;
      margin-bottom: 6px;
      font-weight: 700;
    }

    .auth-header p {
      font-size: 13px;
      opacity: 0.92;
    }

    .auth-content {
      padding: 36px 28px;
    }

    .tabs {
      display: flex;
      gap: 8px;
      margin-bottom: 28px;
      border-bottom: 2px solid #e2e8f0;
      padding-bottom: 0;
    }

    .tab-btn {
      flex: 1;
      padding: 14px 16px;
      background: none;
      border: none;
      border-bottom: 3px solid transparent;
      color: #64748b;
      font-weight: 600;
      cursor: pointer;
      font-size: 14px;
      transition: all 0.3s;
      margin-bottom: -2px;
    }

    .tab-btn.active {
      color: #2563eb;
      border-bottom-color: #2563eb;
    }

    .tab-btn:hover {
      color: #2563eb;
    }

    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: #0f172a;
      margin-bottom: 8px;
      letter-spacing: 0.3px;
    }

    .form-group input {
      width: 100%;
      padding: 14px 16px;
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      border-radius: 14px;
      color: #0f172a;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    .form-group input:focus {
      outline: none;
      border-color: #93c5fd;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
      background: #ffffff;
    }

    .btn-submit {
      width: 100%;
      padding: 14px 20px;
      background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
      color: #ffffff;
      border: none;
      border-radius: 999px;
      font-weight: 700;
      cursor: pointer;
      font-size: 15px;
      transition: transform 0.18s ease, box-shadow 0.18s ease;
      box-shadow: 0 10px 24px rgba(37, 99, 235, 0.24);
      letter-spacing: 0.4px;
    }

    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 32px rgba(37, 99, 235, 0.32);
    }

    .alert {
      border-radius: 14px;
      padding: 14px 16px;
      margin-bottom: 20px;
      border-left: 4px solid transparent;
      line-height: 1.5;
      font-size: 13px;
    }

    .alert.success {
      background: #ecfdf5;
      border-left-color: #10b981;
      color: #065f46;
    }

    .alert.error {
      background: #fef2f2;
      border-left-color: #ef4444;
      color: #991b1b;
    }

    .forgot-password {
      text-align: right;
      margin-top: 8px;
    }

    .forgot-password a {
      font-size: 12px;
      color: #2563eb;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s;
    }

    .forgot-password a:hover {
      color: #1e40af;
    }

    @media (max-width: 1024px) {
      .login-wrapper {
        flex-direction: column;
      }

      .left-section {
        min-height: auto;
        padding: 60px 20px;
        order: 2;
      }

      .right-section {
        min-height: auto;
        padding: 40px 20px;
        order: 1;
      }

      .brand-text {
        font-size: 42px;
      }
    }

    @media (max-width: 768px) {
      .brand-text {
        font-size: 36px;
      }

      .auth-container {
        max-width: 100%;
      }
    }
  </style>
</head>
<body>
    <div class="login-wrapper">
        <!-- Left Section -->
        <div class="left-section">
            <div class="brand-text">zenith concert booking</div>
        </div>

        <!-- Right Section -->
        <div class="right-section">
            <div class="auth-container">
                <div class="auth-header">
                    <h1>Welcome Back</h1>
                    <p>Sign in to your account to manage bookings</p>
                </div>

                <div class="auth-content">
                    <?php if($message !== ""): ?>
                        <div class="alert <?php echo $message_type; ?>"><?php echo $message; ?></div>
                    <?php endif; ?>

                    <div class="tabs">
                        <button class="tab-btn <?php echo $active_tab == 'login' ? 'active' : ''; ?>" onclick="switchTab('login')">Sign In</button>
                        <button class="tab-btn <?php echo $active_tab == 'signup' ? 'active' : ''; ?>" onclick="switchTab('signup')">Sign Up</button>
                    </div>

                    <!-- Login Tab -->
                    <div id="login" class="tab-content <?php echo $active_tab == 'login' ? 'active' : ''; ?>">
                        <form method="POST">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" placeholder="your@email.com" required>
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" placeholder="Enter password" required>
                                <div class="forgot-password">
                                    <a href="forgot-password.php">Forgot Password?</a>
                                </div>
                            </div>
                            <button type="submit" name="login_btn" class="btn-submit">Sign In</button>
                        </form>
                    </div>

                    <!-- Signup Tab -->
                    <div id="signup" class="tab-content <?php echo $active_tab == 'signup' ? 'active' : ''; ?>">
                        <form method="POST">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" placeholder="Choose a username" required>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="signup_email" placeholder="your@email.com" required>
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="signup_password" placeholder="At least 6 characters" required>
                            </div>
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" name="confirm_password" placeholder="Confirm password" required>
                            </div>
                            <button type="submit" name="signup_btn" class="btn-submit">Create Account</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            document.getElementById(tab).classList.add('active');
            document.querySelector(`button[onclick="switchTab('${tab}')"]`).classList.add('active');
        }
    </script>
</body>
</html>

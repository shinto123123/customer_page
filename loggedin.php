<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db = "mini_project";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_SESSION['email'] ?? '';

$name = '';
$is_subscribed = false;

if ($email) {
    // Get user name
    $stmt = $conn->prepare("SELECT cust_id, name FROM tbl_customer WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($cust_id, $name);
    $stmt->fetch();
    $stmt->close();

    // Check for active subscription
    if (!empty($cust_id)) {
        $stmt = $conn->prepare("SELECT * FROM tbl_subscription WHERE cust_id = ? AND status = 'Active' AND end_date >= CURDATE()");
        $stmt->bind_param("i", $cust_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $is_subscribed = true;
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Service Appointment Website</title>
  <link rel="stylesheet" href="/mini_project/home.css">
  <link rel="stylesheet" href="loggedin.css">
</head>
<body>

  <header class="navbar">
<div class="logo">
          <a href="home.php">
            <img src="logonew.png" alt="Click2Fix Logo"/>
          </a>
        </div>    <nav class="nav-links">
      <a href="status.php">View Complaints</a>
      <a href="#">Pricing</a>
      <a href="#">About us</a>
      <a href="#">Contact us</a>
    </nav>
    <div class="user-actions">
      <?php if ($is_subscribed): ?>
        <span class="subscription-btn" style="background-color: #4caf50; color: white; padding: 10px 15px; border-radius: 5px;">You're a Subscriber</span>
      <?php else: ?>
        <a href="subscription_management.php" class="subscription-btn">Subscribe</a>
      <?php endif; ?>
      <a href="#" class="help-btn">Help</a>
      <div class="profile-photo" onclick="toggleDropdown()">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Profile" />
        <div class="profile-name"><?php echo htmlspecialchars($name); ?></div>

        <div id="dropdown-menu" class="dropdown-menu">
          <a href="settings.php">Settings</a>
          <a href="/mini_project/home.php">Logout</a>
        </div>
      </div>
    </div>
  </header>

  <h1 class="viewname">Hi <?php echo htmlspecialchars($name); ?></h1>

  <section class="hero">
    <div class="hero-text">
      <h1>Service<br>Appointment Scheduling</h1>
      <p>
        Register Complaints, improve your services, 24/7 online booking, client reminders.
      </p>
      <blockquote style="font-style: italic; color: #4c8bf5; margin-bottom: 18px;">
        "Service your home appliances now"
      </blockquote>
      <a href="register_complaint.php" class="btn-primary">Register your Complaint </a>
    </div>
    <div class="hero-image">
<div class="hero-actions">
  <div class="action-card">
    <img src="https://cdn-icons-png.flaticon.com/512/1828/1828817.png" alt="Register" class="card-icon"/>
    <h3>Register Complaint</h3>
    <p>Quickly log a new service request in just one step.</p>
    <a href="register_complaint.php" class="btn-primary">Register</a>
  </div>

  <div class="action-card">
    <img src="https://cdn-icons-png.flaticon.com/512/709/709699.png" alt="Status" class="card-icon"/>
    <h3>View Status</h3>
    <p>Track your service complaints in real-time.</p>
    <a href="status.php" class="btn-primary">View</a>
  </div>

  <div class="action-card">
    <img src="https://cdn-icons-png.flaticon.com/512/1828/1828940.png" alt="Help" class="card-icon"/>
    <h3>Help & Support</h3>
    <p>Need assistance? Reach us anytime for quick help.</p>
    <a href="help.php" class="btn-primary">Get Help</a>
  </div>
</div>


    </div>
  </section>

  <script src="loggedin.js"></script>
</body>
</html>



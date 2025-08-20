<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Click2Fix - Appliance Repair Service</title>
    <link rel="stylesheet" href="home.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Audiowide&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <!-- Navbar -->
    <header class="navbar">
      <div class="navbar-left">
        <div class="logo">
          <a href="home.php">
            <img src="logonew.png" alt="Click2Fix Logo"/>
          </a>
        </div>
      </div>

      <nav class="nav-links">
        <a href="#services">Services</a>
        <a href="#membership">Pricing</a>
        <a href="#about">About Us</a>
        <a href="#contact">Contact</a>
      </nav>

      <div class="navbar-icons">
        <a href="login.php" class="icon-btn">Log In</a>
        <a href="signup.html" class="icon-btn signup-btn">Sign Up</a>
      </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
      <div class="hero-container">
        <!-- Left: Text -->
        <div class="hero-text">
          <h1>
            <span class="brand-name">Click2Fix</span>
            <br />
            <span id="hero-subtitle">We Repair. You Relax.</span>
          </h1>
          <p>Book online or by phone — we got you covered !!</p>
          <a href="signup.html" class="btn-primary">Book Your Repair Now</a>
        </div>

        <!-- Right: Animated SVG -->
        <div class="hero-image">
          <img src="home.svg" alt="My SVG" width="400">

        </div>
      </div>
    </section>
<!-- Services Section -->
<section class="services" id="services">
  <h2>Our Services</h2>
  <div class="services-list">
    <?php
    $conn = new mysqli("localhost", "root", "", "mini_project");
    if ($conn->connect_error) {
        echo "<p class='error'>Database connection failed.</p>";
    } else {
        $sql = "SELECT title, description, image FROM tbl_services ORDER BY service_id DESC";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="service-card fade-in">';
                if (!empty($row['image'])) {
                    echo '<img src="admin_login/uploads/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['title']) . '" class="service-icon">';
                }
                echo '<h3>' . htmlspecialchars($row['title']) . '</h3>';
                echo '<p>' . htmlspecialchars($row['description']) . '</p>';
                echo '</div>';
            }
        } else {
            echo "<p>No services found.</p>";
        }
        $conn->close();
    }
    ?>
  </div>
</section>

<!-- About Section -->
<section class="about" id="about">
  <h2>About Our Company</h2>
  <p>Service Appointment Scheduler is your trusted partner for all home appliance repairs and maintenance. With years of experience and a team of certified professionals, we ensure quick, reliable, and affordable services.</p>
</section>

<!-- Membership Section -->
<section class="membership" id="membership">
  <h2>Membership Plans</h2>
  <div class="plans-wrapper">
    <?php
    $conn = new mysqli("localhost", "root", "", "mini_project");
    if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
    $sql = "SELECT membership_name, duration, price FROM tbl_membership";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='plan-card fade-in'>";
            echo "<h3>" . htmlspecialchars($row['membership_name']) . "</h3>";
            echo "<p>" . (int)$row['duration'] . " Days</p>";
            echo "<div class='price'>₹" . number_format($row['price'], 2) . "</div>";
            echo "<button>Choose</button>";
            echo "</div>";
        }
    } else {
        echo "<p>No membership plans available.</p>";
    }
    $conn->close();
    ?>
  </div>
</section>

<!-- Footer -->
<footer class="footer" id="contact">
  <div class="footer-content">
    <span>&copy; 2025 Service Appointment Scheduler. All rights reserved.</span>
  </div>
</footer>

<script>
window.addEventListener('scroll', () => {
  const navbar = document.querySelector('.navbar');
  navbar.classList.toggle('scrolled', window.scrollY > 50);
});
</script>

</body>
</html>

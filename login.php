<?php
session_start();

$error = ''; // Default value

// DB connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "mini_project";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT cust_id, name, password FROM tbl_customer WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['email'] = $email;
            $_SESSION['name'] = $name;
            $_SESSION['id'] = $id;
            $_SESSION['cust_id'] = $id;

            // ✅ Log login activity
            $ip = $_SERVER['REMOTE_ADDR'];
            $stmt_log = $conn->prepare("INSERT INTO login_activities (user_type, user_id, username, ip_address) VALUES ('customer', ?, ?, ?)");
            $stmt_log->bind_param("iss", $id, $name, $ip);
            $stmt_log->execute();
            $stmt_log->close();

            header("Location: /mini_project/signedup/loggedin.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Invalid email or password.";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Service Appointment Scheduler</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<header class="navbar">
        <div class="logo">
          <a href="home.php">
            <img src="logonew.png" alt="Click2Fix Logo"/>
          </a>
        </div>    
        <nav class="nav-links">
        <a href="#">Services</a>
        <a href="#">Pricing</a>
        <a href="#">About us</a>
        <a href="#">Contact us</a>
    </nav>
    <div class="auth-buttons">
        <a href="login.php" class="login">Log In</a>
        <a href="signup.html" class="signup">Sign Up</a>
    </div>
</header>

<section class="login-section">
    <form class="login-form" action="login.php" method="POST">
        <h2>Log In</h2>
        <?php if (!empty($error)): ?>
            <div class="error-message" style="color:red;"><?php echo $error; ?></div>
        <?php endif; ?>
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn-primary">Log In</button>
        <p class="login-signup-link">
            Don't have an account?
            <a href="signup.html">Sign Up</a>
        </p>
    </form>
</section>

</body>
</html>

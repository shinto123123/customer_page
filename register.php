<?php
session_start(); // Start session

// DB connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "mini_project";

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data safely
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Basic validation
if (empty($name) || empty($email) || empty($password)) {
    die("All fields are required.");
}

// ✅ Check if email already exists
$check = $conn->prepare("SELECT cust_id FROM tbl_customer WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("Email already registered. Please use another or log in.");
}
$check->close();

// Hash password securely
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert new customer
$sql = "INSERT INTO tbl_customer (name, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $email, $hashed_password);

if ($stmt->execute()) {
    // Get inserted customer ID
    $cust_id = $stmt->insert_id;

    // Set session variables
    $_SESSION['cust_id'] = $cust_id;
    $_SESSION['email'] = $email;
    $_SESSION['name'] = $name;

    // ✅ Log signup activity
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt_log = $conn->prepare("INSERT INTO login_activities (user_type, user_id, username, ip_address) VALUES ('customer', ?, ?, ?)");
    $stmt_log->bind_param("iss", $cust_id, $name, $ip);
    $stmt_log->execute();
    $stmt_log->close();

    // Redirect to logged-in page
    header("Location: /mini_project/signedup/loggedin.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

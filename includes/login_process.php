<?php
session_start();

require_once "db_connect.php";

// Only allow login form submissions
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/login.html");
    exit;
}

// Get login details from the form
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$selectedRole = $_POST["role"] ?? "";

// Check that all required fields are provided
if (empty($email) || empty($password) || empty($selectedRole)) {
    header("Location: ../pages/login.html?error=1");
    exit;
}

// Find the account using its emails address
$sql = "SELECT user_id, full_name, email, password_hash, role
        FROM users
        WHERE email = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

// Verify account, password and selected role
if (
    $user &&
    password_verify($password, $user["password_hash"]) &&
    $user["role"] === $selectedRole
) {
    // Create a new session for the logged-in user
    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["user_id"];
    $_SESSION["full_name"] = $user["full_name"];
    $_SESSION["email"] = $user["email"];
    $_SESSION["role"] = $user["role"];

    // Redirect according to the user's actual database role
    if ($user["role"] === "COACH") {
        header("Location: ../pages/dashboard.html");
        exit;
    }

    if ($user["role"] === "PARENT") {
        header("Location: ../pages/parentdashboard.html");
        exit;
    }
}

// Login failed
header("Location: ../pages/login.html?error=1");
exit;
?>
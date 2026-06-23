<?php
session_start();
require 'db_connection.php'; // DB connection

// Check if login form submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // Get login form values (from input name="email_or_roll" and "password")
  $email_or_roll = $_POST['email_or_roll'] ?? '';
  $password = $_POST['password'] ?? '';

  // Prepare SQL to find user by email OR roll_no
  $sql = "SELECT * FROM users_info WHERE email = ? OR roll_no = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ss", $email_or_roll, $email_or_roll);
  $stmt->execute();
  $result = $stmt->get_result();

  // Check if user exists
  if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['first_name'] = $user['first_name'];
      $_SESSION['email'] = $user['email'];

      echo "<script>alert('Login successful!'); window.location.href='index.html';</script>";
    } else {
      echo "<script>alert('❌ Invalid password'); window.history.back();</script>";
    }

  } else {
    echo "<script>alert('❌ User not found'); window.history.back();</script>";
  }

  $stmt->close();
  $conn->close();

} else {
  echo "<script>alert('Invalid access'); window.location.href='Login.html';</script>";
}
?>

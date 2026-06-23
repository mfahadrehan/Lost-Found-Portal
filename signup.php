<?php
require 'db_connection.php'; // Connect to DB

// Only run if form submitted via POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // Validate input exists
  if (
    isset($_POST['first_name'], $_POST['last_name'], $_POST['roll_no'],
          $_POST['email'], $_POST['password'], $_POST['confirm_password'])
  ) {

    // Get form data
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $roll_no = trim($_POST['roll_no']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Check passwords match
    if ($password !== $confirm) {
      echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
      exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check for duplicate roll_no or email
    $check = $conn->prepare("SELECT id FROM users_info WHERE roll_no = ? OR email = ?");
    $check->bind_param("ss", $roll_no, $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
      echo "<script>alert('Roll No or Email already exists!'); window.history.back();</script>";
      $check->close();
      exit();
    }
    $check->close();

    // Insert new user
    $sql = "INSERT INTO users_info (first_name, last_name, roll_no, email, password)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $first_name, $last_name, $roll_no, $email, $hashed_password);

    if ($stmt->execute()) {
      echo "<script>alert('Registration successful!'); window.location.href='Login.html';</script>";
    } else {
      echo "<script>alert('Database error: {$stmt->error}'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();

  } else {
    echo "<script>alert('Missing form data!'); window.history.back();</script>";
  }

} else {
  // Block access if not a POST request
  echo "<script>alert('Invalid access!'); window.location.href='Signup.html';</script>";
}
?>

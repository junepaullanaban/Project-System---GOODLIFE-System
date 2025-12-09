<?php
// Include the database connection
include('db_connect.php');

// Get form data
$username = $_POST['username'];
$password = $_POST['password'];

// Retrieve the user from the database
$query = "SELECT id, username, password_hash FROM users WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($id, $db_username, $password_hash);
$stmt->fetch();

// Verify the password
if ($stmt->num_rows > 0 && password_verify($password, $password_hash)) {
    echo "Login successful!";
    // Start session and redirect user
    session_start();
    $_SESSION['user_id'] = $id;
    header('Location: user.php');
} else {
    echo "Invalid username or password.";
}
?>

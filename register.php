<?php
// Include the database connection
include('db_connect.php');

// Get form data
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// Hash the password before storing it
$password_hash = password_hash($password, PASSWORD_BCRYPT);

// Insert the new user into the database
$query = "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("sss", $username, $email, $password_hash);

// Execute the query and check for success
if ($stmt->execute()) {
    // Show success message and redirect to login page
    echo "<script>
        alert('Registration successful! You will be redirected to the login page.');
        window.location.href = 'login.html';
    </script>";
} else {
    echo "Error: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>

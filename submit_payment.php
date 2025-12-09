<?php
// submit_payment.php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "goodlife_memorial_chapel"; // Make sure you have a database named 'payment_db'

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$email = $_POST['email'];
$phone = $_POST['phone'];
$payment_method = $_POST['payment_method'];
$amount = $_POST['amount'];
$status = "Pending"; // Payment is initially pending

// Prepare SQL query to insert payment data into the database
$sql = "INSERT INTO payments (email, phone, payment_method, amount, status)
        VALUES ('$email', '$phone', '$payment_method', '$amount', '$status')";

// Check if the query was successful
if ($conn->query($sql) === TRUE) {
    // Redirect to Payment History page (assuming it's called payment_history.php)
    header("Location: paymenthistory.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close the database connection
$conn->close();
?>
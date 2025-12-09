<?php
// transaction_action.php
session_start(); // Start the session for storing flash messages

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "goodlife_memorial_chapel";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form was submitted with the 'action' field set
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transaction_id = $_POST['transaction_id'];
    $action = $_POST['action'];

    if ($action === 'accept') {
        // Update payment status to 'completed'
        $sql = "UPDATE payments SET status = 'completed' WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $transaction_id);

        if ($stmt->execute()) {
            $_SESSION['toast'] = [
                'type' => 'success',
                'message' => 'Payment successfully accepted! The transaction has been marked as completed.'
            ];
        } else {
            $_SESSION['toast'] = [
                'type' => 'error',
                'message' => 'Failed to accept payment. Please try again later.'
            ];
        }
        $stmt->close();
    } elseif ($action === 'reject') {
        $rejection_reason = $_POST['rejection_reason'];

        // Update payment status to 'rejected' with rejection reason
        $sql = "UPDATE payments SET status = 'rejected', rejection_reason = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $rejection_reason, $transaction_id);

        if ($stmt->execute()) {
            $_SESSION['toast'] = [
                'type' => 'success',
                'message' => 'Payment successfully rejected. Reason has been recorded.'
            ];
        } else {
            $_SESSION['toast'] = [
                'type' => 'error',
                'message' => 'Failed to reject payment. Please try again later.'
            ];
        }
        $stmt->close();
    }

    // Redirect to the payment history page
    header("Location: paymenthistory.php");
    exit();
}

// Close the database connection
$conn->close();
?>

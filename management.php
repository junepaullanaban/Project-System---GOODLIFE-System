<?php
// transaction_history.php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "goodlife_memorial_chapel";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch transaction records
$sql = "SELECT * FROM payments ORDER BY transaction_date DESC";
$result = $conn->query($sql);

// Check if any records are returned
if ($result->num_rows > 0) {
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta http-equiv='X-UA-Compatible' content='IE=edge'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Transaction History</title>
        <style>
            body {
                font-family: 'Arial', sans-serif;
                background-color: #f7f7f7;
                margin: 0;
                padding: 0;
            }

            .container {
                max-width: 1200px;
                margin: 40px auto;
                padding: 20px;
                background-color: #fff;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            h1 {
                text-align: center;
                color: #333;
                margin-bottom: 30px;
                font-size: 32px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }

            table th, table td {
                padding: 15px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }

            table th {
                background-color: #4CAF50;
                color: white;
                font-size: 16px;
            }

            table td {
                font-size: 14px;
                color: #555;
            }

            table tr:hover {
                background-color: #f1f1f1;
            }

            .status {
                padding: 5px 10px;
                border-radius: 5px;
                text-align: center;
                font-weight: bold;
            }

            .status.pending {
                background-color: #ffcc00;
                color: white;
            }

            .status.completed {
                background-color: #4CAF50;
                color: white;
            }

            .status.failed {
                background-color: #f44336;
                color: white;
            }

            .table-container {
                overflow-x: auto;
            }

            .action-btn {
                padding: 8px 15px;
                background-color: #007bff;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                text-align: center;
            }

            .action-btn:hover {
                background-color: #0056b3;
            }

            .accept-btn {
                background-color: #28a745;
            }

            .reject-btn {
                background-color: #dc3545;
            }

            .accept-btn:hover {
                background-color: #218838;
            }

            .reject-btn:hover {
                background-color: #c82333;
            }

            /* Hide the rejection form initially */
            .rejection-form {
                display: none;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>Transaction History</h1>";

    // Optional success message
    if (isset($_GET['status']) && $_GET['status'] == 'success') {
        echo "<p style='color: green; text-align: center;'>Transaction status updated successfully.</p>";
    }

    echo "<div class='table-container'>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Payment Method</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>";

    // Output each record as a table row
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['transaction_date'] . "</td>
                <td>" . $row['email'] . "</td>
                <td>" . $row['phone'] . "</td>
                <td>" . ucfirst($row['payment_method']) . "</td>
                <td>₱" . number_format($row['amount'], 2) . "</td>
                <td><span class='status " . strtolower($row['status']) . "'>" . ucfirst($row['status']) . "</span></td>
                <td>
                    <!-- Form for accept/reject action -->
                    <form method='POST' action='transaction_action.php'>
                        <input type='hidden' name='transaction_id' value='" . $row['id'] . "'>

                        <!-- Action Buttons -->
                        <button type='submit' name='action' value='accept' class='action-btn accept-btn'>Accept</button>
                        <button type='button' class='action-btn reject-btn' id='reject-" . $row['id'] . "'>Reject</button>
                    </form>

                    <!-- Rejection Reason Form (hidden initially) -->
                    <form method='POST' action='transaction_action.php' id='rejectForm-" . $row['id'] . "' class='rejection-form'>
                        <input type='hidden' name='transaction_id' value='" . $row['id'] . "'>
                        <textarea name='rejection_reason' placeholder='Enter rejection reason'></textarea><br>
                        <button type='submit' name='action' value='reject' class='action-btn reject-btn'>Submit Reason</button>
                    </form>
                </td>
              </tr>";
    }

    echo "      </tbody>
                </table>
            </div>
        </div>

        <script>
            // JavaScript to toggle visibility of the rejection reason form
            document.querySelectorAll('.reject-btn').forEach(button => {
                button.addEventListener('click', function() {
                    var row = this.closest('tr');
                    var rejectionForm = row.querySelector('.rejection-form');
                    rejectionForm.style.display = 'block';
                });
            });
            
        </script>
    </body>
    </html>";

} else {
    echo "No transactions found.";
}

// Close the database connection
$conn->close();
?>
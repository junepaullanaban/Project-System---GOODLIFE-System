<?php
session_start();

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

// Fetch payment records
$sql = "SELECT * FROM payments ORDER BY transaction_date DESC";
$result = $conn->query($sql);

// Display the page
echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Payment History</title>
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

        .status-btn {
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .status-btn.accept {
            background-color: #4CAF50;
            color: white;
        }

        .status-btn.reject {
            background-color: #f44336;
            color: white;
        }

        .status-btn:hover {
            opacity: 0.8;
        }

        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #fff;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.3s, transform 0.3s;
            z-index: 1000;
        }
        .toast.success {
            border-left: 5px solid green;
        }
        .toast.error {
            border-left: 5px solid red;
        }
        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <!-- Toast Message -->
    ";
if (isset($_SESSION['toast'])) {
    $toast = $_SESSION['toast'];
    echo "<div class='toast {$toast['type']}'>
            <p>{$toast['message']}</p>
          </div>";
    unset($_SESSION['toast']); // Clear the toast after displaying
}

echo "
    <div class='container'>
        <h1>Payment History</h1>
        <div class='table-container'>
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
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['transaction_date']}</td>
                <td>{$row['email']}</td>
                <td>{$row['phone']}</td>
                <td>" . ucfirst($row['payment_method']) . "</td>
                <td>₱" . number_format($row['amount'], 2) . "</td>
                <td><span class='status " . strtolower($row['status']) . "'>" . ucfirst($row['status']) . "</span></td>
                <td>";
        if ($row['status'] === 'pending') {
            echo "<form action='transaction_action.php' method='POST' style='display:inline-block;'>
                    <input type='hidden' name='transaction_id' value='{$row['id']}'>
                    <input type='hidden' name='action' value='accept'>
                    <button type='submit' class='status-btn accept'>Accept</button>
                  </form>
                  <form action='transaction_action.php' method='POST' style='display:inline-block; margin-left: 10px;'>
                    <input type='hidden' name='transaction_id' value='{$row['id']}'>
                    <input type='hidden' name='action' value='reject'>
                    <textarea name='rejection_reason' placeholder='Enter rejection reason'></textarea>
                    <button type='submit' class='status-btn reject'>Reject</button>
                  </form>";
        }
        echo "</td></tr>";
    }
} else {
    echo "<tr><td colspan='7'>No payments found.</td></tr>";
}
echo "      </tbody>
            </table>
        </div>
    </div>

    <script>
        // Auto-hide the toast after 3 seconds
        document.addEventListener('DOMContentLoaded', () => {
            const toast = document.querySelector('.toast');
            if (toast) {
                toast.classList.add('show');
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 3000);
            }
        });
    </script>
</body>
</html>";

$conn->close();
?>

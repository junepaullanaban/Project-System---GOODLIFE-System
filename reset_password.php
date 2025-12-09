<?php
// Database connection
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "goodlife_memorial_chapel";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['token'])) {
    $token = $_GET['token'];

    // Validate the token
    $stmt = $conn->prepare("SELECT user_id, expires_at FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $reset = $result->fetch_assoc();

        // Check if token is expired
        if (new DateTime() > new DateTime($reset['expires_at'])) {
            echo "This link has expired.";
            exit;
        }

        // Show reset password form
        echo "
        <form action='update_password.php' method='POST'>
            <input type='hidden' name='token' value='$token'>
            <label for='password'>New Password:</label>
            <input type='password' id='password' name='password' required><br><br>

            <button type='submit'>Reset Password</button>
        </form>
        ";
    } else {
        echo "Invalid token.";
    }
}
?>

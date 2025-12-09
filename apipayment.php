<?php
// Enable CORS if needed
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Only POST requests are allowed."]);
    exit;
}

// Check required fields
$requiredFields = ['email', 'phone', 'payment_method', 'amount'];
foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        http_response_code(400);
        echo json_encode(["error" => "Missing required field: $field"]);
        exit;
    }
}

// Sanitize and extract
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$phone = $_POST['phone'];
$payment_method = $_POST['payment_method'];
$amount = floatval($_POST['amount']);
$reference = $_POST[$payment_method . '_reference'] ?? '';
$screenshotFile = $_FILES[$payment_method . '_screenshot'] ?? null;

// Save uploaded screenshot (if any)
$screenshotPath = '';
if ($screenshotFile && $screenshotFile['error'] === 0) {
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $filename = basename($screenshotFile['name']);
    $targetPath = $uploadDir . time() . "_" . $filename;
    if (move_uploaded_file($screenshotFile['tmp_name'], $targetPath)) {
        $screenshotPath = $targetPath;
    } else {
        echo json_encode(["error" => "Failed to upload screenshot."]);
        exit;
    }
}

// Simulate saving to database (replace with actual DB logic)
$response = [
    "status" => "success",
    "message" => "Payment submitted successfully.",
    "data" => [
        "email" => $email,
        "phone" => $phone,
        "payment_method" => $payment_method,
        "amount" => $amount,
        "reference" => $reference,
        "screenshot_path" => $screenshotPath
    ]
];

echo json_encode($response);

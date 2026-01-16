<?php
header("Content-Type: application/json");

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = "";

/* Required fields */
if (empty($name) || empty($email) || empty($phone) || empty($subject) || empty($message)) {
    echo json_encode(["message" => "All fields are required", "success" => false]);
    exit;
}

/* Validation */
if (strlen($name) < 6) {
    $errors .= "Name must be greater than 5 characters,";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors .= "Please enter a valid email,";
}

if (!preg_match('/^\+?\d{10,15}$/', $phone)) {
    $errors .= "Invalid phone number,";
}

if (strlen($subject) < 10) {
    $errors .= "Subject must be greater than 10 characters,";
}

if (strlen($message) < 30) {
    $errors .= "Message must be greater than 30 characters,";
}

if ($errors !== "") {
    echo json_encode([
        "message" => rtrim($errors, ","),
        "success" => false
    ]);
    exit;
}

/* Database connection */
$conn = new mysqli(
    "db.fr-pari1.bengt.wasmernet.com",
    "a890400970b4800092c62a05eeea",
    "0694a890-4009-71fc-8000-31acc0d66b54",
    "userfeedbacks",
    10272
);

if ($conn->connect_error) {
    echo json_encode(["message" => "Database connection failed", "success" => false]);
    exit;
}
else{
/* Prepared statement */
$sql = "INSERT INTO contact_messages_two (name, email, phone, subject, message)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["message" => "Prepare failed", "success" => false]);
    exit;
}

/* Bind parameters */
$stmt->bind_param(
    "sssss",
    $name,
    $email,
    $phone,
    $subject,
    $message
);

/* Execute */
if ($stmt->execute()) {
    echo json_encode([
        "message" => "Successfully submitted",
        "success" => true
    ]);
} else {
    echo json_encode([
        "message" => "Insert failed",
        "success" => false
    ]);
}

$conn->close();
}
?>
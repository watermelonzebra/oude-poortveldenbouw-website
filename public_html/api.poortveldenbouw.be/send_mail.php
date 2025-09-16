<?php

// Set a common API key for authentication.
// It's a good practice to use a secret environment variable in a production environment.
// For now, hardcode it in this file.
define('API_KEY', 'iSm5SxyO7sAE6DYVYDZeSnFxpT1rXbVOMesPEYBruQJDOGldSJvPWa4MUzB65JbEotjY3B6QFQ2ztGXzvciQ8fFSbi9HZHXjz5ZEj5jRagzyNzo2JA3PGbUCnUNkz6DA');

// Handle the preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// --- Require the PHPMailer library ---
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

// --- API Key Authentication ---
// Check if the X-API-Key header is present
$apiKeyHeader = isset($_SERVER['HTTP_X_API_KEY']) ? $_SERVER['HTTP_X_API_KEY'] : null;

if (empty($apiKeyHeader) || $apiKeyHeader !== API_KEY) {
    http_response_code(401); // Unauthorized
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized: Invalid or missing API key.']);
    exit();
}

// --- Request Body Validation and Sanitize ---
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!isset($data['name']) || !isset($data['email']) || !isset($data['message'])) {
    http_response_code(400); // Bad Request
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid input. Please fill out all required fields.']);
    exit();
}

// Honeypot field for spam prevention
if (!empty($data['website'])) {
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'Thank you for your message!']);
    exit();
}

$name = htmlspecialchars(trim($data['name']));
$email = filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL);
$message = htmlspecialchars(trim($data['message']));

// --- PHPMailer Configuration and Sending ---
$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'mail.poortveldenbouw.be'; // Replace with your SMTP server from CPanel
    $mail->SMTPAuth = true;
    $mail->Username = 'testmailer@poortveldenbouw.be'; // Replace with your CPanel email
    $mail->Password = 'testmailer_123'; // Replace with your CPanel email password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;

    // Recipients
    $mail->setFrom($mail->Username, $name);
    $mail->addAddress('simonbuyck1@outlook.com', 'Simon Buyck'); // The email address to receive messages

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'New Message from Website Contact Form';
    $mail->Body    = "
        <p>You have received a new message from your website's contact form.</p>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Message:</strong><br>{$message}</p>";
    $mail->AltBody = "Name: {$name}\nEmail: {$email}\nMessage: {$message}";

    $mail->send();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'Thank you for your message! We will get back to you shortly.']);
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Message could not be sent. Mailer Error: ' . $mail->ErrorInfo]);
}

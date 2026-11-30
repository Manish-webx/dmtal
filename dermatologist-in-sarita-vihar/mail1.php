<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.html");
    exit();
}

// Form Data (matching dermatologist-in-sarita-vihar/index.html fields)
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$location = trim($_POST['location'] ?? 'Delhi — Sarita Vihar (Pocket J)');
$message = trim($_POST['message'] ?? '');

// Server-side validation: Name must only contain text (letters and spaces, min 2 chars)
if (empty($name) || !preg_match("/^[a-zA-Z\s.'-]{2,60}$/", $name)) {
    echo "<script>
        alert('Please enter a valid name containing only letters and spaces.');
        window.history.back();
    </script>";
    exit();
}

// Server-side validation: Phone must be only numbers, exactly 10 digits
$cleanPhone = preg_replace('/\D/', '', $phone);
if (strlen($cleanPhone) !== 10) {
    echo "<script>
        alert('Please enter a valid 10-digit phone number.');
        window.history.back();
    </script>";
    exit();
}
$phone = $cleanPhone;

// Server-side validation: Disallow links & URLs in the message field
$urlPattern = '/(?:[a-zA-Z]+:\/\/|www\.)[^\s]*|(?<!@)\b[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*\.(?:com|org|net|in|co|io|ai|biz|info|xyz|me|online|site|tech|store|app|dev|cloud|pro|link|top|vip|icu|live|click|mobi|ly|gl|be|tv|to|cc|edu|gov)\b(?:\/[^\s]*)?/i';
if (!empty($message) && preg_match($urlPattern, $message)) {
    echo "<script>
        alert('Links and website URLs are not allowed in the message field. Please go back and remove them.');
        window.history.back();
    </script>";
    exit();
}

// ================= CRM API =================

$crmData = [
    'name' => $name,
    'phone' => $phone,
    'location' => $location,
    'message' => $message,
];

try {
    $ch = curl_init('https://software.dermatales.com/api/leads');

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($crmData));

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
    ]);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

    $crmResponse = curl_exec($ch);
    $crmHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);
} catch (\Throwable $th) {
    // CRM API call failed gracefully without interrupting email flow
}

// ================= END CRM API =================


$mail = new PHPMailer(true);

$body = "";
$body .= '<h4>New Lead – DermaTales Sarita Vihar</h4>';
$body .= '<h5>Client Details:</h5>';
$body .= 'Name: ' . htmlspecialchars($name) . "<br>";
$body .= 'Phone Number: ' . htmlspecialchars($phone) . "<br>";
$body .= 'Location: ' . htmlspecialchars($location) . "<br>";
$body .= 'Concern: ' . htmlspecialchars($message) . "<br>";


try {
    // SMTP Settings
    $mail->isSMTP();
    $mail->Host = 'smtp.hostinger.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'info@cognivicdigital.com';
    $mail->Password = 'Info@987--';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;
    // Email Settings
    $mail->setFrom('info@cognivicdigital.com', $name ?: 'LP Lead');
    $mail->addAddress('manishkushwahaf7@gmail.com', $name ?: 'LP Lead');
    $mail->addAddress('dermatales@gmail.com', $name ?: 'LP Lead');
    $mail->addAddress('contact@dermatales.com', $name ?: 'LP Lead');
    $mail->Subject = 'New Lead – DermaTales Sarita Vihar';
    $mail->MsgHTML($body);
    $mail->IsHTML(true);

    $mail->send();
    header("Location: thank-you.html");
    exit();
} catch (Exception $e) {
    echo "<script>
        alert('Mail Error: {$mail->ErrorInfo}');
        window.location.href = 'index.html';
    </script>";
}
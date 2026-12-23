<?php
// Update this to the email address where you want to receive enquiries.
$recipient = 'hello@muazoyebisi.com';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.php#contact');
  exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$topic = trim($_POST['topic'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $topic === '' || $message === '' || strlen($message) > 3000) {
  header('Location: index.php?status=error#contact');
  exit;
}

$subject = 'Website enquiry: ' . $topic;
$body = "Name: {$name}\nEmail: {$email}\nTopic: {$topic}\n\nMessage:\n{$message}";
$headers = "From: website@" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . "\r\n";
$headers .= "Reply-To: {$email}\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if (@mail($recipient, $subject, $body, $headers)) {
  header('Location: index.php?status=success#contact');
} else {
  header('Location: index.php?status=error#contact');
}
exit;

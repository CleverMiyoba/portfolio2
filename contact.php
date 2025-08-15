<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');
if (!$name || !$email || !$message) { header('Location: index.php?sent=0'); exit; }
$pdo = db();
$stmt = $pdo->prepare('INSERT INTO messages (name,email,subject,message) VALUES (?,?,?,?)');
$stmt->execute([$name,$email,$subject,$message]);

// attempt mail
if (defined('ENABLE_MAIL') && ENABLE_MAIL) {
    $to = SITE_OWNER_EMAIL;
    $sub = '[Portfolio] ' . ($subject ?: 'New message');
    $body = "Name: $name\nEmail: $email\n\n$message";
    $headers = 'From: ' . $email . '\r\nReply-To: ' . $email;
    @mail($to, $sub, $body, $headers);
}
header('Location: index.php?sent=1');
exit;
?>
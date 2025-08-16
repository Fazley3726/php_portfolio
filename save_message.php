<?php
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

if (!check_csrf($_POST['csrf'] ?? '')) {
    http_response_code(403);
    exit('Invalid CSRF token.');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    header('Location: contact.php?error=1');
    exit;
}

$messages = load_json(MESSAGES_FILE);
$messages[] = [
    'id' => uniqid('msg_', true),
    'name' => $name,
    'email' => $email,
    'message' => $message,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
    'created_at' => date('c'),
];

save_json(MESSAGES_FILE, $messages);

header('Location: contact.php?sent=1');
exit;
?>

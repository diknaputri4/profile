<?php
// newsletter.php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');

// Validasi email
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?status=invalid');
    exit;
}

// Simpan ke file teks (atau ganti dengan koneksi database)
$file = 'subscribers.txt';
$emails = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES) : [];

if (in_array($email, $emails)) {
    header('Location: index.php?status=already');
    exit;
}

file_put_contents($file, $email . PHP_EOL, FILE_APPEND | LOCK_EX);
header('Location: index.php?status=success');
exit;
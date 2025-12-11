<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$user = $conn->query("SELECT password FROM users WHERE id = $user_id")->fetch_assoc();

if (isset($_POST['change_password'])) {
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if (!password_verify($old, $user['password'])) {
        header("Location: profile.php?error=Password lama salah!");
        exit();
    } elseif ($new !== $confirm) {
        header("Location: profile.php?error=Konfirmasi password tidak cocok!");
        exit();
    } elseif (strlen($new) < 6) {
        header("Location: profile.php?error=Password minimal 6 karakter!");
        exit();
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password = '$hashed' WHERE id = $user_id");
        header("Location: profile.php?success=Password berhasil diubah!");
        exit();
    }
}
?>
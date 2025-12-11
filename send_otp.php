<?php
// send_otp.php → VERSI WHATSAPP ONLY (HOSTINGER 2025)
ob_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['action']) || $_POST['action'] !== 'send_otp_register') {
    exit();
}

ob_clean();

$nama   = trim($_POST['nama']);
$alamat = trim($_POST['alamat']);
$email  = trim($_POST['email']);
$phone  = trim($_POST['phone']);
$password = $_POST['password'];

// Validasi
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email tidak valid!']);
    exit();
}
if (!preg_match('/^08[0-9]{8,11}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => 'Nomor HP harus diawali 08 dan 10-13 digit!']);
    exit();
}
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter!']);
    exit();
}

// Cek duplikat email atau nomor HP
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
$stmt->bind_param("ss", $email, $phone);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email atau nomor HP sudah terdaftar!']);
    exit();
}
$stmt->close();

// Generate OTP 6 digit
$otp = sprintf("%06d", mt_rand(100000, 999999));

// Simpan ke session
session_start();
$_SESSION['reg_otp']         = $otp;
$_SESSION['reg_otp_expires'] = date("Y-m-d H:i:s", time() + 300); // 5 menit
$_SESSION['reg_data']        = $_POST;
$_SESSION['register_step']   = 2;

// Buat pesan WhatsApp
$pesan = "*Kode OTP Registrasi Klik Kantin*%0A%0A" .
         "Halo *$nama*!%0A%0A" .
         "Kode OTP kamu:%0A" .
         "*$otp*%0A%0A" .
         "Kode berlaku 5 menit.%0A" .
         "Jangan berikan kode ini ke siapa pun!%0A%0A" .
         "— Tim Klik Kantin";

$wa_link = "https://wa.me/62" . ltrim($phone, '0') . "?text=" . $pesan;

echo json_encode([
    'success'  => true,
    'message'  => 'OTP berhasil dikirim ke WhatsApp kamu!',
    'wa_link'  => $wa_link
]);
exit();
?>
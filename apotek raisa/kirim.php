<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $subjek  = htmlspecialchars($_POST['subject']);
    $pesan   = htmlspecialchars($_POST['message']);

    $to = "rayhansmkn1@gmail.com"; // Ganti dengan email Anda
    $subject = "Pesan dari Website: $subjek";
    $message = "
    Nama: $nama
    Email: $email
    Pesan:
    $pesan
    ";

    $headers = "From: $nama <$email>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    if (mail($to, $subject, $message, $headers)) {
        echo json_encode(["status" => "success", "message" => "Pesan berhasil dikirim!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Pesan gagal dikirim."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Akses ditolak!"]);
}

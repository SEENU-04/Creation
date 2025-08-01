<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $phone   = htmlspecialchars($_POST['phone']);
    $service = htmlspecialchars($_POST['service']);
    $date    = htmlspecialchars($_POST['date']);
    $time    = htmlspecialchars($_POST['time']);

    $mail = new PHPMailer(true);

    try {
        // SMTP Config
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Correct SMTP host
        $mail->SMTPAuth   = true;
        $mail->Username   = 'matricsmartdeveloper@gmail.com';        // Your Gmail
        $mail->Password   = 'imwbsudsqcrinxyu';                       // App password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender & Recipient
        $mail->setFrom($email, $name);
        $mail->addAddress('matricsmartdeveloper@gmail.com');         // Where to receive

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = "New Appointment Request";
        $mail->Body    = "
            <h2>New Appointment Booking</h2>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Phone:</strong> {$phone}</p>
            <p><strong>Service:</strong> {$service}</p>
            <p><strong>Preferred Date:</strong> {$date}</p>
            <p><strong>Preferred Time:</strong> {$time}</p>
        ";

        $mail->send();
        echo "<script>alert('Appointment submitted successfully!'); window.location.href='thank-you.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('Mailer Error: {$mail->ErrorInfo}'); window.history.back();</script>";
    }
}
?>

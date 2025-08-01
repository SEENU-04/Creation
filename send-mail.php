<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mail = new PHPMailer(true);
    
    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'matricsmartdeveloper@gmail.com';         // your Gmail
        $mail->Password   = 'imwb suds qcri nxyu';          // app password here (no spaces)

        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender & recipient
        $mail->setFrom($_POST['email'], $_POST['name']);
        $mail->addAddress('matricsmartdeveloper@gmail.com'); // your receiving email

        // Content
        $mail->isHTML(true);
        $mail->Subject = "New Question from Website: " . $_POST['subject'];
        $mail->Body    = "
            <h3>New Question Received</h3>
            <p><strong>Name:</strong> {$_POST['name']}</p>
            <p><strong>Email:</strong> {$_POST['email']}</p>
            <p><strong>Subject:</strong> {$_POST['subject']}</p>
            <p><strong>Question:</strong><br>{$_POST['question']}</p>
        ";

        $mail->send();
        echo "<script>alert('Message sent successfully!'); window.location.href='thank-you.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('Mailer Error: {$mail->ErrorInfo}'); window.history.back();</script>";
    }
}
?>

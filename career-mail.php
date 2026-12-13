<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include PHPMailer files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/POP3.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';       
        $mail->SMTPAuth = true;
        $mail->Username = 'rohanshinde4242@gmail.com';
        $mail->Password = 'lysk lszj uqsv yzip';  
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587; 
    // Sender and recipient
    $mail->setFrom('your-email@gmail.com', 'Website Careers');
$mail->addAddress('sales@hindustandigitalservices.com');
$mail->addAddress('marketing@prachifixtures.com');

    // Attach resume
    $mail->addAttachment($_FILES['resume']['tmp_name'], $_FILES['resume']['name']);

    // Content
    $mail->isHTML(false);
    $mail->Subject = "New Job Application from " . $_POST['name'];
    $mail->Body    = 
        "Name: " . $_POST['name'] . "\n" .
        "Email: " . $_POST['email'] . "\n" .
        "Phone: " . $_POST['phone'] . "\n" .
        "Position: " . $_POST['position'] . "\n" .
        "Message: " . $_POST['message'];

     $mail->send();
    echo "<script>alert('Application sent successfully!'); window.location.href = 'index.php';</script>";
} catch (Exception $e) {
    echo "<script>alert('Failed to send. Mailer Error: {$mail->ErrorInfo}'); window.location.href = 'index.php';</script>";
}


?>

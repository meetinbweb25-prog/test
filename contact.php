<?php


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// ================= CAPTCHA =================
if (empty($_POST['g-recaptcha-response'])) {
    die("Captcha not attempted. Please try again.");
}

$secret_key = "6LesHbosAAAAACJwNSaIiIPxivxYKrVRg-lNL8fg"; 
$response = $_POST['g-recaptcha-response'];

$verify = file_get_contents(
    "https://www.google.com/recaptcha/api/siteverify?secret=$secret_key&response=$response"
);

$captcha_success = json_decode($verify);

if (!$captcha_success->success) {
    die("Captcha verification failed.");
}

// ================= FORM DATA =================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = $_POST['company'] ?? '';
    $product = $_POST['product'] ?? '';   
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    // $message = $_POST['message'] ?? '';

    // ================= VALIDATION =================
    $errors = [];

    if (empty(trim($name))) {
        $errors[] = "Company name is required";
    }

    if (empty(trim($email))) {
        $errors[] = "Email is required";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    if (empty(trim($phone))) {
        $errors[] = "Phone is required";
    }

    // if (!preg_match('/^[0-9]{10}$/', $phone)) {
    //     $errors[] = "Invalid phone number";
    // }
    $phone = preg_replace('/\D/', '', $phone); // remove non-digits

if (strlen($phone) < 10 || strlen($phone) > 15) {
    $errors[] = "Invalid phone number";
}

    // if (empty(trim($message))) {
    //     $errors[] = "Message is required";
    // }

    // STOP if errors
    if (!empty($errors)) {
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
        exit;
    }

    // ================= ADMIN EMAIL =================
    try {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ashvin.empbweb@gmail.com';
        $mail->Password = 'eprs hgak jcgt fnuv'; 
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('krupal.bweb@gmail.com', 'Stanmesh');

        // Admin Emails
        $mail->addAddress('krupal.bweb@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = 'New Enquiry Received';

        $mail->Body = "
            <h3>New Enquiry</h3>
            <b>Company:</b> $name <br>
            <b>Product:</b> $product <br> 
            <b>Email:</b> $email <br>
            <b>Phone:</b> $phone <br>
           
        ";

        $mail->send();

    } catch (Exception $e) {
        echo "Admin Mail Error: " . $mail->ErrorInfo;
        exit;
    }

    // ================= USER EMAIL =================
    try {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ashvin.empbweb@gmail.com';
        $mail->Password = 'YOUR_APP_PASSWORD';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('krupal.bweb@gmail.com', 'Stanmesh');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "Thank you for contacting us";

        $mail->Body = "
            Dear $name,<br><br>
            Thank you for contacting us.<br><br>
            <b>Your Product:</b> $product <br><br> 
            We will get back to you shortly.<br><br>
            Regards,<br>
            Stanmesh Team
        ";

        $mail->send();

    } catch (Exception $e) {
        echo "User Mail Error: " . $mail->ErrorInfo;
        exit;
    }

    // ================= SUCCESS =================
    header("Location: thankyou.php");
    exit;
}
?>
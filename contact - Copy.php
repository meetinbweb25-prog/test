<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$captcha_response = $_POST['g-recaptcha-response'];
$secret_key = "6LesHbosAAAAACJwNSaIiIPxivxYKrVRg-lNL8fg";
$verify_url = "https://www.google.com/recaptcha/api/siteverify";
$data = array(
    'secret' => $secret_key,
    'response' => $captcha_response
);
$options = array(
    'http' => array(
        'method' => 'POST',
        'header' => 'Content-Type: application/x-www-form-urlencoded',
        'content' => http_build_query($data)
    )
);

if (empty($_POST['g-recaptcha-response'])) {
    echo "Captcha not attempted. Please try again.";
    exit;
}

$context = stream_context_create($options);
$response = file_get_contents($verify_url, false, $context);
$response_keys = json_decode($response, true);

if ($response_keys["success"]) {
// reCAPTCHA verification successful, process your form data here
// Example: echo "Form submitted successfully!";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = $_POST['company'] ?? '';
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    $subject = $_POST['subject'] ?? '';
    // $message = $_POST['message'] ?? '';

    // Validation errors
    $errors = [];

    // Required field validation
    if (empty(trim($name))) {
        $errors[] = 'Name is required.';
    }

    if (empty(trim($email))) {
        $errors[] = 'Email address is required.';
    }

    if (empty(trim($phone))) {
        $errors[] = 'Phone number is required.';
    }

    if (empty(trim($subject))) {
        $errors[] = 'Please select a subject.';
    }

    // if (empty(trim($message))) {
    //     $errors[] = 'Message is required.';
    // }

    // Email format validation
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }

    // Phone number validation (10–20 digits, allows + - space ())
    if (!empty($phone) && !preg_match('/^\+?[0-9\s\-()]{10,20}$/', $phone)) {
        $errors[] = 'Invalid phone number format.';
    }

    // If validation fails
    if (!empty($errors)) {
        echo '<ul>';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul>';
    }


    // Admin Email
 // Create object FIRST
$mail = new PHPMailer(true);

// THEN configure
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'ashvin.empbweb@gmail.com';
$mail->Password = 'eprs hgak jcgt fnuv';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

// THEN set sender
$mail->setFrom('krupal.bweb@gmail.com', 'Stanmesh');

// THEN add admin email
$mail->addAddress('krupal.bweb@gmail.com');

// Subject
$mail->Body = '<!DOCTYPE html>
        <html>
        <head>
            <title> Mail to Admin  </title>
        </head>
        <body>
            <div bgcolor="#FFFFFF" marginwidth="0" marginheight="0">
                <table width="100%" border="5" align="center" cellpadding="0" cellspacing="0" style="border-color: #2e4495; padding: 10px">
                    <tr>
                        <td>
                            <table width="100%" style="padding: 5px">
                            <tbody>
                            <tr>
                                <td colspan="3">
                                    <img src="https://portfolio.barodaweb.com/Dev/stanmesh/l1/images/logo1.png" alt="" title="" style="max-width: 200px" />
                                </td>
                            </tr>
                            <tr>
                            <td style="width: 100px" colspan="2">
                                <h3>Contact Details of:
                                     <label style="font-size: 14px; font-weight: bold">' . $name . '</label>
                                </h3>
                            </td>
                            <td style="width: 290px">
                                <h5 style="font-size: 15px; float: right; text-align: right">Date:&nbsp;' . date("d/m/Y") . '</h5>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">
                                <hr />
                            </td>
    
                        </tr>
                        <tr>
                            <td>
                                <table width="780" style="padding-left: 10px">
                                    <tr>
                                        <td style="width: 460px">
                                            <span style="font-size: 14px; font-weight: bold;">Name</span>
                                        </td>
                                        <td style="width: 90px">
                                            <span style="font-size: 14px; font-weight: bold; margin-left: 10px;">:</span>
                                        </td>
                                        <td style="width: 3500px">
                                            <label style="font-size: 14px;">' . $name . '</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 460px">
                                            <span style="font-size: 14px; font-weight: bold">Email</span>
                                        </td>
                                        <td style="width: 90px">
                                            <span style="font-size: 14px; font-weight: bold; margin-left: 10px;">:</span>
                                        </td>
                                        <td style="width: 3500px">
                                            <label style="font-size: 14px;">' . $email . '</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 460px">
                                            <span style="font-size: 14px; font-weight: bold">Phone</span>
                                        </td>
                                        <td style="width: 90px">
                                            <span style="font-size: 14px; font-weight: bold; margin-left: 10px;">:</span>
                                        </td>
                                        <td style="width: 3500px">
                                            <label style="font-size: 14px;">' . $phone . '</label>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td style="width: 460px">
                                            <span style="font-size: 14px; font-weight: bold;">Subject</span>
                                        </td>
                                        <td style="width: 90px">
                                            <span style="font-size: 14px; font-weight: bold; margin-left: 10px;">:</span>
                                        </td>
                                        <td style="width: 3500px">
                                            <label style="font-size: 14px;">' . $subject . '</label>
                                        </td>
                                    </tr>

                                    // <tr>
                                    //     <td style="width: 460px">
                                    //         <span style="font-size: 14px; font-weight: bold;">Message</span>
                                    //     </td>
                                    //     <td style="width: 90px">
                                    //         <span style="font-size: 14px; font-weight: bold; margin-left: 10px;">:</span>
                                    //     </td>
                                    //     <td style="width: 3500px">
                                    //         <label style="font-size: 14px;">' . $message . '</label>
                                    //     </td>
                                    // </tr>
    
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">
                                <hr />
                            </td>
                        </tr>
    
                        <tr>
                            <td colspan="3">
                                <h3>"Stanmesh Private Limited"</h3>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">
                                <span style="font-size: 11px; color: #545353">
                                    <b>Please do not reply to this email address as this is an automated email.</b></span>
                            </td>
                        </tr>
                            <!-- Rest of your email content here -->
                        </tbody>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>
        </body>
        </html>';


        if ($attachment_tmp_name != '') {
            $mail->addStringAttachment(file_get_contents($attachment_tmp_name), $attachment_name);
        }
        $mail->send();
        echo 'Admin message has been sent.';
    } catch (Exception $e) {
        echo 'Message could not be sent to admin. Mailer Error: ' . $mail->ErrorInfo;
    }

    // Confirmation Email to User
    $mail = new PHPMailer(true);
    try {
        $mail->SMTPDebug = SMTP::DEBUG_OFF;
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ashvin.empbweb@gmail.com'; // Same SMTP username
        $mail->Password = 'eprs hgak jcgt fnuv '; // Same SMTP password or App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->setFrom('krupal.bweb@gmail.com', 'Stanmesh Private Limited');
        $mail->addAddress($email, "$name"); // The user who filled the form

        $mail->isHTML(true);
        $mail->Subject = "Thank you for contacting Stanmesh Private Limited!";
        // Here you can include the HTML content you've provided for the user email
        $mail->isHTML(true); // Tell PHPMailer to use HTML
        $mail->Body = '<!DOCTYPE html>
        <html xmlns="http://www.w3.org/1999/xhtml">
        <head>
            <title> Mail to Client </title>
        </head>
        <body>
            <div bgcolor="#FFFFFF" marginwidth="0" marginheight="0">
                <table width="100%" border="5" align="center" cellpadding="0" cellspacing="0" style="border-color:#2e4495; padding: 10px;">
                    <tr>
                        <td>
                            <table width="100%" style="padding: 5px">
                                <tbody>
                                    <tr>
                                        <td colspan="3">
    
                                            <img src="https://portfolio.barodaweb.com/Dev/stanmesh/l1/images/logo1.png" alt="" title="" style="max-width: 200px" />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 100px" colspan="2">
                                            <h3>
                                              Dear <label style="font-size: 14px; font-weight: bold">' . $name . ',</label>
                                            </h3>
                                        </td>
                                        <td style="width: 290px">
                                            <h5 style="font-size: 15px; float: right; text-align: right">Date:&nbsp;&nbsp;' . date("d/m/Y") . '</h5>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3">
                                            <hr style="border-color:#0a0f4e;" />
                                        </td>
                                    </tr>
                                    <td colspan="3">
                                         We Stanmesh Private Limited Team thank you for contacting us with "Stanmesh Private Limited" through our Contact form on our website.<br /><br />
                                                Please be rest assured that your enquiry will have our best attention and we shall get in touch with you shortly.<br /><br />
                                                If you do not receive a response from us within two working days we request you to write to us on <a href="wiremesh@haverstandard.com">
                                                wiremesh@haverstandard.com</a><br /><br />
                                                We look forward to building a strong business association with your organization.
                                                <br /><br />
                                                Best Regards,<br /><br /><br />
                                                Team  "Stanmesh Private Limited"
                                        </td>
                                     <tr>
                                        <td colspan="3">
                                               <hr style="border-color:#2e4495;" />
                                            <h3> "Stanmesh Private Limited".</h3>
    
    
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3">
                                            <span style="font-size: 11px; color:#2e4495">
                                                <b>Please do not reply to this email address as this is an automated email.</b></span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
    
                        </td>
                    </tr>
                </table>
    
            </div>
        </body>
        </html>';

        $mail->send();
        echo 'Confirmation message has been sent to the user.';
    } catch (Exception $e) {
        echo 'Confirmation message could not be sent. Mailer Error: ' . $mail->ErrorInfo;
    }

    // Confirmation Email to User
    $mail = new PHPMailer(true);
    try {
        // Your existing email sending code...

        // Redirect after sending email
        header('Location: thankyou.php');
        exit; // Ensure script execution stops after redirection
    } catch (Exception $e) {
        echo 'Confirmation message could not be sent. Mailer Error: ' . $mail->ErrorInfo;
    }
}
} else {
    echo 'Invalid Form Submission';
}
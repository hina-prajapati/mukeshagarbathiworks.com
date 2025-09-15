<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './vendor/phpmailer/phpmailer/src/Exception.php';
require './vendor/phpmailer/phpmailer/src/PHPMailer.php';
require './vendor/phpmailer/phpmailer/src/SMTP.php';

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['g-recaptcha-response'])) {
        // Collect form data
        $name  = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $product = $_POST['product'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $msg   = $_POST['msg'] ?? '';


        if ($name == "" || $email == "" || $product == "" || $phone == "") {
            echo json_encode(['status' => 'error', 'message' => 'Please fill all the required fields']);
            exit();
        }

        // Prepare PHPMailer
        $mail = new PHPMailer(true);
        try {
          
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";
            $mail->Port = 587; // Use 465 for SSL
            $mail->SMTPSecure = 'tls'; // Use 'ssl' for port 465
            $mail->SMTPAuth = true;
            $mail->Username = "anchal.prajapati@solutionplanets.com";
            $mail->Password = 'Dec@2024'; // Use the app-specific password here

            // Send email to Admin
            $mail->setFrom("anchal.prajapati@solutionplanets.com", "Mukesh Agarbathi");
            $mail->addAddress('anchal.prajapati@solutionplanets.com', 'Mukesh Agarbathi');
            $mail->Subject = 'New Enquiry received from Mukesh Agarbathi.com';
            $mail->Body = "Hello Team, \n\nNew Enquiry received from Mukesh Agarbathi.com \nBelow are the details:\nFirst Name:  " . $fname . "\nLast Name:  " . $lname . "\nEmail:  " . $email . "\nMobile:  " . $mobile . "\n\nThis email was sent from Mukesh Agarbathi.com";
            $mail->send();

            // Send email to user
            $mail->clearAddresses();
            $mail->setFrom("anchal.prajapati@solutionplanets.com", "Mukesh Agarbathi");
            $mail->addAddress($email, $name);
            $mail->Subject = 'Thank you for your Enquiry on Mukesh Agarbathi.com';
            $mail->Body = "Hello " . $name . ", \n\nThank you for your Enquiry on Mukesh Agarbathi. Our representative will get in touch with you soon.\n\n Regards,\nMukesh Agarbathi";

            $mail->send();
            echo json_encode(['status' => 'success', 'message' => 'Thank You for your Enquiry! We will get in touch with you soon.']);
        } catch (Exception $e) {
            error_log('Mailer Error: ' . $mail->ErrorInfo);
            echo json_encode(['status' => 'error', 'message' => 'Mailer Error: ' . $mail->ErrorInfo]);
        }
    } 
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request Method']);
}
?>

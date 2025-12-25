<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$error = "";

// Validate First Name
if (!isset($_POST['firstName']) || $_POST['firstName'] == "") {
    $error .= "\nFull Name is required";
} else {
    if (!preg_match('/^[a-zA-Z\s]*$/', $_POST['firstName'])) {
        $error .= "\nEnter valid Full Name";
    }
}

// Validate Email
if (!isset($_POST['email']) || $_POST['email'] == "") {
    $error .= " \nEmail Id is required";
} else {
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $error .= " \nEnter valid Email Id";
    }
}

// Validate Message
if (!isset($_POST['message']) || $_POST['message'] == "" || trim($_POST['message']) == "") {
    $error .= " \nMessage is required";
}

// Validate Date of Birth
if (!isset($_POST['dob']) || $_POST['dob'] == "") {
    $error .= " \nDate of Birth is required";
}

// Validate Location
if (!isset($_POST['location']) || $_POST['location'] == "") {
    $error .= " \nLocation is required";
}

// Validate Therapy Type
if (!isset($_POST['therapyType']) || $_POST['therapyType'] == "") {
    $error .= " \nTherapy Type is required";
}

// Validate Appointment Date
if (!isset($_POST['appointmentDate']) || $_POST['appointmentDate'] == "") {
    $error .= " \nAppointment Date is required";
}

// If no errors, proceed
if ($error == "") {
    extract($_POST);

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username   = 'netcomenquiry@gmail.com'; 
        $mail->Password   = 'nxhcgknjdzgthqpa';   
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        // Prepare the main email (to yourself)
        $message_body = "<html><body><table border=5px>";
        $message_body .= "<tr><td colspan='2' style='color : #C50B33; font-size : 20px; '><b>Request For Contact Form</b></td></tr>";
        $message_body .= "<tr><td>Contact's Full Name : </td><td>" . $_POST['firstName'] . "</td></tr>";
        $message_body .= "<tr><td>Contact's Email : </td><td>" . $_POST['email'] . "</td></tr>";
        $message_body .= "<tr><td>Contact's Phone : </td><td>" . $_POST['phone'] . "</td></tr>";
        $message_body .= "<tr><td>Contact's Date of Birth : </td><td>" . $_POST['dob'] . "</td></tr>";
        $message_body .= "<tr><td>Contact's Location : </td><td>" . $_POST['location'] . "</td></tr>";
        $message_body .= "<tr><td>Contact's Therapy Type : </td><td>" . $_POST['therapyType'] . "</td></tr>";
        $message_body .= "<tr><td>Preferred Appointment Date : </td><td>" . $_POST['appointmentDate'] . "</td></tr>";
        
        // Availability
        $message_body .= "<tr><td>Availability: </td><td>" . implode(', ', $_POST['availability']) . "</td></tr>";

        // Preferred Time Slots
        $message_body .= "<tr><td>Preferred Time Slots: </td><td>" . implode(', ', $_POST['timeSlots']) . "</td></tr>";

        // Message
        $message_body .= "<tr><td>Message: </td><td>" . $_POST['message'] . "</td></tr>";
        $message_body .= "</table></body></html>";

        // Set email sender and recipient
        $mail->setFrom('contact@balance-bliss.in', 'Balance Bliss');
        $mail->addAddress('anivira1999@gmail.com'); // Your email
        $mail->addAddress('contact@balance-bliss.in'); 
        $mail->Subject = 'Balance Bliss - New Contact Request';
        $mail->isHTML(true);
        $mail->Body = $message_body;

        // Send first email (to yourself)
        if ($mail->send()) {
            echo "** Thank you for reaching out to us. We will contact you soon. ** ";
        } else {
            echo "Sorry, error occurred while sending form details. ";
        }

        // Clear all recipients for the next email
        $mail->clearAllRecipients();

        // Send thank you email to the user
        $mail->addAddress($_POST['email']);  // User's email
        $mail->Subject = 'Balance Bliss - Thank You';
        $mail->isHTML(true);
        $mail->Body = "<html><body><h2>Thank you for contacting Balance Bliss!</h2><p>We have received your message and will get back to you shortly.</p></body></html>";

        if ($mail->send()) {
            echo ""; // No need for additional output, can leave blank
        } else {
            echo "Error sending thank you email to user.";
        }
    } catch (Exception $e) {
        echo "Mailer Error: " . $mail->ErrorInfo;
    }
} else {
    echo $error; // Display validation error messages
}
?>

<?php
include "auth.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize inputs
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    // Store in database
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    $db_success = $stmt->execute();

    // Send via email
    $to = "youremail@example.com"; // replace with your email
    $subject = "New Contact Message from $name";
    $email_message = "Name: $name\nEmail: $email\n\nMessage:\n$message";
    $headers = "From: $email";

    $mail_success = mail($to, $subject, $email_message, $headers);

    // Check results
    if ($db_success && $mail_success) {
        // Redirect back to contact page with success message
        header("Location: contact.php?success=1");
        exit;
    } else {
        echo "Sorry, something went wrong. Please try again.";
    }
}
?>

<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Composer autoload
require __DIR__ . '/vendor/autoload.php';
// Config file
require __DIR__ . '/conf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validate input
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit("<p style='color:red;'>Please enter a valid name and email.</p>");
    }

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->SMTPDebug = SMTP::DEBUG_OFF;
        $mail->isSMTP();
        $mail->Host       = $conf['smtp_host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $conf['smtp_user'];
        $mail->Password   = $conf['smtp_pass'];
        $mail->SMTPSecure = $conf['smtp_secure'];
        $mail->Port       = $conf['smtp_port'];

        // Recipients
        $mail->setFrom($conf['smtp_user'], 'Task App');
        $mail->addAddress($email, $name);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to Task App';
        $mail->Body    = "
            <p>Hello <b>" . htmlspecialchars($name) . "</b>,</p>
            <p>You have successfully registered an account with <b>Task App</b>.</p>
            <p>Please <a href='#'>click here</a> to verify your account.</p>
            <p>Regards,<br>Task App Team</p>
        ";
        $mail->AltBody = "Hello $name,\n\nYou have successfully registered an account with Task App.\nPlease visit the verification link.\n\nRegards,\nTask App Team";

        // Send email
        $mail->send();

        // Save to database
        $conn = new mysqli(
            $conf['db_host'],
            $conf['db_user'],
            $conf['db_pass'],
            $conf['db_name']
        );

        if ($conn->connect_error) {
            die("DB connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $email);
        $stmt->execute();

        $stmt->close();
        $conn->close();

        echo "<p style='color:green; font-weight:bold;'>✅ Welcome email sent and user saved successfully!</p>";
        echo "<p><a href='usersList.php'>View Users</a></p>";

    } catch (Exception $e) {
        echo "<p style='color:red;'>❌ Message could not be sent. Mailer Error: {$mail->ErrorInfo}</p>";
    }
} else {
    echo "Invalid request.";
}

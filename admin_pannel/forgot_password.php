<?php
session_start();
require("dbconnection.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_username = mysqli_real_escape_string($conn, $_POST["username"]);
    $input_email = mysqli_real_escape_string($conn, $_POST["email"]);

    // Using prepared statements to prevent SQL injection
    $sql = "SELECT c.email FROM admindetails a JOIN commondetails c ON a.common_id = c.common_id WHERE a.username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $input_username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $email);
    mysqli_stmt_fetch($stmt);
    $_SESSION['otp_username'] = $input_username;
    $_SESSION['check_email'] = "hello, $input_username check email .OTP send successfully in your email";

    if ($email) {
        if ($input_email === $email) {

            $otp = rand(100000, 999999);

 

            // Create an instance; passing `true` enables exceptions
            $mail = new PHPMailer(true);

            try {
                // Server settings
                // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
                $mail->isSMTP();                                            // Send using SMTP
                $mail->Host       = 'smtp.gmail.com';                        // Set the SMTP server to send through
                $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
                $mail->Username   = 'rushiraj.dabhi.if@gmail.com';                  // SMTP username
                $mail->Password   = 'rmeilxqcxhvkcfjd';                     // SMTP password (app-specific password if 2FA is enabled)
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            // Enable implicit TLS encryption
                $mail->Port       = 465;                                    // TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

                // Recipients
                $mail->setFrom('rushiraj.dabhi.if@gmail.com', 'rushirajsinh');
                $mail->addAddress($input_email, $input_username);           // Add a recipient

                // Content
                $mail->isHTML(true);                                        // Set email format to HTML
                $mail->Subject = 'Your OTP Code';
                $mail->Body    = "Your OTP code is <b>$otp</b>";
                $mail->AltBody = "Your OTP code is $otp";

                $mail->send();
                $_SESSION['otp'] = $otp;
            $_SESSION['otp_email'] = $input_email;
            $_SESSION['otp_username'] = $input_username;
            $_SESSION['check_email'] = "Hello, $input_username! Check email. OTP sent successfully to your email.";
            $_SESSION["sendOTP"] = true;
                echo "<div class='alert'>OTP has been sent to your email.</div>";
                header("location:sendOTP.php");
            } catch (Exception $e) {
                echo "<div class='alert'>Message could not be sent. Mailer Error: {$mail->ErrorInfo}</div>";
            }
        } else {
            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>Invalid email</strong> Make sure the email is correct.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>';
        }
    } else {
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Invalid username</strong> Make sure the username is correct.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
              </div>';
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send OTP</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <style>
        body,
        html {
            height: 100%;
        }

        form {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
        }

        .container {
            position: relative;
            background-color: #ffffff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
            width: 400px;
        }

        .container h1 {
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" name="form" method="POST">
        <div class="container">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Username" value="<?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Send OTP</button>
            </div>
        </div>
    </form>
</body>

</html>
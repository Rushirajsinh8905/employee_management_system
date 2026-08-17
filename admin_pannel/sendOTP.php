<?php
require("dbconnection.php");  
session_start();              
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    error_log("Posted OTP: " . $_POST["OTPcheck"]);

    $input_otp = mysqli_real_escape_string($conn, $_POST["OTPcheck"]); 

    // Verify OTP
    if (isset($_SESSION['otp']) && $_SESSION['otp'] == $input_otp) {

        error_log("OTP match found");
        
        $_SESSION['otp_verified'] = true;
        header("Location: reset_password.php");
        exit();  
    } else {
        // Debugging: OTP does not match
        error_log("OTP does not match");

        $_SESSION['error_message'] = "Invalid OTP. Please try again.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit(); 
    }
}

if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);  
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>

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
    <?php
    if (isset($_SESSION["sendOTP"])) {
        $message = $_SESSION['check_email'];
        echo "<div class='col-md-6 offset-md-3'>
                    <div class='alert alert-primary alert-dismissible show' role='alert'>
                        <strong>$message</strong>
                        <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                            <span aria-hidden='true'>&times;</span>
                        </button>
                    </div>
                </div>";
        unset($_SESSION["sendOTP"]);
        unset($_SESSION["check_email"]);
    }
    ?>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" name="form" method="POST">
        <div class="container">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($_SESSION['otp_username'] ?? ''); ?>" readonly>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['otp_email']  ?? ''); ?>" readonly>
            </div>
            <div class="form-group">
                <label for="OTPcheck">Enter OTP sent to your email</label>
                <input type="text" class="form-control" id="OTPcheck" name="OTPcheck" placeholder="Enter OTP" required>
            </div>
            <?php if ($error_message) : ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Verify</button>
            </div>
        </div>
    </form>
</body>

</html>

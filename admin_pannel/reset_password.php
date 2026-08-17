<?php
session_start();
if (!isset($_SESSION["otp_username"])) {
    header('location: admin_login.php');
    exit();
}
require("dbconnection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_SESSION['otp_username'];
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    $_SESSION['username'] = $username;
    $_SESSION['reset_message'] = "Congratulations, $username Your password updated successfully!..";
    if ($new_password === $confirm_password) {
        // Hash the password using SHA-256
        $hashed_password = hash('sha256', $new_password);

        // Prepare SQL statement
        $sql = "UPDATE admindetails SET password = ? WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $hashed_password, $username);

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            echo "<div class='alert alert-success'>Password updated successfully!</div>";
            $_SESSION["reset_password"] = true;
            header("location: admin_login.php"); // Redirect to login page after successful password reset
            exit(); // Make sure to exit after redirecting
        } else {
            echo "<div class='alert alert-danger'>Failed to update password. Please try again.</div>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<div class='alert alert-danger'>make sure you enter same password. Please try again.</div>";
    }

    mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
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
                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($_SESSION['otp_username']); ?>" readonly>
            </div>
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter new password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Reset Password</button>
            </div>
        </div>
    </form>
</body>

</html>
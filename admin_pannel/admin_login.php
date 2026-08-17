<?php
session_start();
require("dbconnection.php");
$input_username = "";
$input_password = "";
$login_error = "";
if (isset($_SESSION['username'])) {
    header('location:dashboard.php');
    exit();
}
?>
<?php
if (isset($_SESSION["is_change"])) {
    $message = $_SESSION['change_message'];
    echo "<div class='col-md-6 offset-md-3'>
                <div class='alert alert-primary alert-dismissible show' role='alert'>
                    <strong>$message</strong>
                    <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                        <span aria-hidden='true'>&times;</span>
                    </button>
                </div>
              </div>";
    unset($_SESSION["is_change"]);
    unset($_SESSION["change_message"]);
}
?>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_username = mysqli_real_escape_string($conn, $_POST["username"]);
    $input_password = mysqli_real_escape_string($conn, $_POST["password"]);
    $sql = "SELECT password FROM admindetails WHERE username='$input_username'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $stored_hash = $row['password'];
            if (hash_equals($stored_hash, hash('sha256', $input_password))) {
                $_SESSION['username'] = $input_username;
                $_SESSION['admin_login'] = "Welcome $input_username to Invisible Fiction!";
                $_SESSION["isfirst"] = "true";

                header("Location: dashboard.php");
                exit();
            } else {
                $login_error = "Invalid password. Please make sure your password is correct.";
            }
        } else {
            $login_error = "Invalid username. Please make sure your username is correct.";
        }
    } else {
        $login_error = "Error executing query. Please try again later.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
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



    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <div class="container">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required value="<?php echo htmlspecialchars($input_username); ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
            <?php if (!empty($login_error)) : ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong><?php echo $login_error; ?></strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <a href="forgot_password.php">Forgot Password?</a>
        </div>
    </form>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>

</html>
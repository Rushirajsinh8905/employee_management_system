<?php
session_start();
require("dbconnection.php");

if (!isset($_SESSION["username"])) {
  header('location:admin_login.php');
}
?>
<?php 
$input_username = $_SESSION ["username"];
$_SESSION['change_message']="Congratulations, Admin Your password updated successfully!..";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $current_password = mysqli_real_escape_string($conn, $_POST["current_password"]);
    $new_password = mysqli_real_escape_string($conn, $_POST["new_password"]);
    $confirm_password = mysqli_real_escape_string($conn, $_POST["confirm_password"]);

    if ($new_password !== $confirm_password) {
        echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
          <strong>Passwords do not match!</strong> Please ensure the new passwords match.
          <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
            <span aria-hidden='true'>&times;</span>
          </button>
        </div>";
    } else {
        $sql = "SELECT password FROM admindetails WHERE username='$input_username'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $stored_hash = $row['password'];

            if (hash_equals($stored_hash, hash('sha256', $current_password))) {
                $new_hashed_password = hash('sha256', $new_password);
                $update_sql = "UPDATE admindetails SET password='$new_hashed_password' WHERE username='$input_username'";
                $_SESSION["is_change"] = true;
                unset($_SESSION["username"]);
                header("location: admin_login.php"); 
                if (mysqli_query($conn, $update_sql)) {
                    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                      <strong>Password changed successfully!</strong>
                      <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                        <span aria-hidden='true'>&times;</span>
                      </button>
                    </div>";
                } else {
                    echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                      <strong>Error updating password!</strong> Please try again.
                      <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                        <span aria-hidden='true'>&times;</span>
                      </button>
                    </div>";
                }
            } else {
                echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                  <strong>Invalid current password!</strong> Please try again.
                  <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                    <span aria-hidden='true'>&times;</span>
                  </button>
                </div>";
            }
        } else {
            echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
              <strong>Invalid username!</strong> Please try again.
              <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                <span aria-hidden='true'>&times;</span>
              </button>
            </div>";
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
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
    <title>Change Password</title>
</head>

<body>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
        <div class="container">
            <h1>Change Password</h1>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required value="<?php echo htmlspecialchars($input_username); ?>" readonly>
            </div>
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Current Password" required>
            </div>
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="New Password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm New Password" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <?php if (!empty($login_error)) : ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong><?php echo $login_error; ?></strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </form>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

</html>

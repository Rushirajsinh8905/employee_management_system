<?php

$servername = "localhost";
$username = "ifstaging_employees";
$password = "U]V{nR.x6&$%";
$dbname = "ifstaging_employees";

$conn = mysqli_connect($servername, $username, $password, $dbname);

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
?>
<div class="container">
  <?php
  if (isset($_SESSION["is_edit"])) {
    $message = $_SESSION['edit'];
    echo "<div class='col-md-6 offset-md-3'>
                <div class='alert alert-primary alert-dismissible show' role='alert'>
                    <strong>$message</strong>
                    <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                        <span aria-hidden='true'>&times;</span>
                    </button>
                </div>
              </div>";
    unset($_SESSION["is_edit"]);
    unset($_SESSION["edit"]);
  }
  ?>
</div>

<div class="container">
  <?php
  if (isset($_SESSION["isfirst"])) {
    $message = $_SESSION['admin_login'];
    echo "<div class='col-md-6 offset-md-3'>
                <div class='alert alert-primary alert-dismissible show' role='alert'>
                    <strong>$message</strong>
                    <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                        <span aria-hidden='true'>&times;</span>
                    </button>
                </div>
              </div>";
    unset($_SESSION["isfirst"]);
    unset($_SESSION["admin_login"]);
  }
  ?>
</div>
<?php
if (isset($_SESSION['username'])) {
  // Prepare the SQL statement
  $username = mysqli_real_escape_string($conn, $_SESSION['username']);
  $sql = "SELECT em.admin_id, em.common_id, d.img 
          FROM admindetails em
          LEFT JOIN commondetails cd ON em.common_id = cd.common_id
          LEFT JOIN documents d ON cd.common_id = d.common_id
          WHERE em.username = '$username'";

  // Execute the query
  $result = mysqli_query($conn, $sql);

  // Check if the query was successful and there are results
  if ($result && mysqli_num_rows($result) > 0) {
      // Fetch the result as an associative array
      $row = mysqli_fetch_assoc($result);

      // Display admin_id and common_id
      // echo "Admin ID: " . htmlspecialchars($row['admin_id']) . "<br>";
      // echo "Common ID: " . htmlspecialchars($row['common_id']) . "<br>";

      // Check if an image exists
      if ($row['img']) {
          $document_img = '/loginsystem/uploads/images/' . htmlspecialchars($row['img']);
      } else {
          echo "No image found.<br>";
      }
  } else {
      echo "No records found or query failed.<br>";
  }
} else {
  echo "User is not logged in.";
}
?>

<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
    <li class="nav-item active">
      <a class="nav-link" href="dashboard.php">Home <span class="sr-only">(current)</span></a>
    </li>
  </ul>
  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <li class="nav-item dropdown">
      <!-- Dropdown toggle button -->
      <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <div class="image">
          <img src="<?php echo $document_img; ?>" alt="Document Image" width="40" height="40">
        </div>
      </a>
      <!-- Dropdown menu -->
      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
        <a class="dropdown-item" href="change_password.php">Change password</a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="logout.php">Logout</a>
      </div>
    </li>
  </ul>
</nav>

<!-- Include Bootstrap's JS and Popper.js -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
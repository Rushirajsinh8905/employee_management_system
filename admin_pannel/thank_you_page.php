<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            text-align: center;
            padding-top: 50px;
        }
        .message {
            background-color: #fff;
            border: 1px solid #ccc;
            padding: 20px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
    <meta http-equiv="refresh" content="5;url=index.php">
</head>
<body>
    <div class="message">
        <h2>Thank You!</h2>
        <?php
        // Check if parameters exist in GET request
        if (isset($_GET['fname'], $_GET['lname'], $_GET['email'])) {
            $fname = htmlspecialchars($_GET['fname']);
            $lname = htmlspecialchars($_GET['lname']);
            echo "<p>{$fname} {$lname}, your registration was successful.</p>";
        } else {
            echo "<p>Error: Required parameters not found.</p>";
        }
        ?>
    </div>
</body>
</html>

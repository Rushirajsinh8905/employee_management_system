<?php

$insert = false;
$update = false;
$delete = false;
$servername = "localhost";
$username = "ifstaging_employees";
$password = "U]V{nR.x6&$%";
$dbname = "ifstaging_employees";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['title']) && isset($_POST['disc'])) {
        $title = $_POST['title'];
        $disc = $_POST['disc'];

        if ($title == NULL || $disc == NULL) {
            echo "Insert data first then add";
            return false;
        }

        $sql = "INSERT INTO notes (title, discription) VALUES ('$title', '$disc')";

        if (!mysqli_query($conn, $sql)) {
            echo "Error in inserting data: " . mysqli_error($conn);
        } else {
            $insert = true;
        }
    }

    if (isset($_POST['edit_id'])) {
        $edit_id = $_POST['edit_id'];
        $edit_title = $_POST['edit_title'];
        $edit_disc = $_POST['edit_disc'];

        $sql = "UPDATE notes SET title='$edit_title', discription='$edit_disc' WHERE id=$edit_id";
        if (mysqli_query($conn, $sql)) {
            $update = true;
        }
    }

    if (isset($_POST['delete_id'])) {
        $delete_id = $_POST['delete_id'];

        $sql = "DELETE FROM notes WHERE id=$delete_id";
        if (mysqli_query($conn, $sql)) {
            $delete = true;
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="//cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
    <title>iNotes</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#">iNotes</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Contact Us</a>
                </li>
            </ul>
            <form class="form-inline my-2 my-lg-0">
                <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
            </form>
        </div>
    </nav>

    <?php if ($insert) : ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Inserted</strong> Your data inserted successfully.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>


    <?php if ($delete) : ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>deleted</strong> Your data deleted successfully.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>


    <?php if ($update) : ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>updated</strong> Your data updated successfully.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>


    <div class="container my-5">
        <h3>Add A Note</h3>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <div class="form-group">
                <label for="title">Notes Title</label>
                <input type="text" class="form-control" id="title" name="title">
            </div>
            <div class="form-group">
                <label for="disc">Note Description</label>
                <textarea class="form-control" id="disc" name="disc" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Add Note</button>
        </form>
    </div>
    <hr>

    <div class="container my-5">
        <table class="table" id="mytable">
            <thead>
                <tr>
                    <th scope="col">S_NO</th>
                    <th scope="col">TITLE</th>
                    <th scope="col">DESCRIPTION</th>
                    <th scope="col">Handle</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM notes";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <th scope='row'>" . $row['id'] .  "</th>
                        <td>" . $row['title'] .  "</td>
                        <td>" . $row['discription'] .  "</td>
                        <td> 
                            <button class='edit btn btn-sm btn-primary' data-id='" . $row['id'] . "' data-title='" . $row['title'] . "' data-disc='" . $row['discription'] . "'>Edit</button> 
                            <button class='delete btn btn-sm btn-danger' data-id='" . $row['id'] . "'>Delete</button>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Optional JavaScript -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="//cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#mytable').DataTable();
        });

        // Handle the edit button click
        $('.edit').on('click', function() {
            var id = $(this).data('id');
            var title = $(this).data('title');
            var disc = $(this).data('disc');

            $('#editmodal').find('input[name="edit_id"]').val(id);
            $('#editmodal').find('input[name="edit_title"]').val(title);
            $('#editmodal').find('textarea[name="edit_disc"]').val(disc);
            $('#editmodal').modal('show');
        });

        // Handle the delete button click
        $('.delete').on('click', function() {
            if (confirm("Are you sure you want to delete this note?")) {
                var id = $(this).data('id');
                $('<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">' +
                    '<input type="hidden" name="delete_id" value="' + id + '"></form>').appendTo('body').submit();
            }
        });
    </script>

    <!-- Edit Modal -->
    <div class="modal fade" id="editmodal" tabindex="-1" role="dialog" aria-labelledby="editmodalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editmodalTitle">Edit Note</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                        <input type="hidden" name="edit_id">
                        <div class="form-group">
                            <label for="edit_title">Notes Title</label>
                            <input type="text" class="form-control" id="edit_title" name="edit_title">
                        </div>
                        <div class="form-group">
                            <label for="edit_disc">Note Description</label>
                            <textarea class="form-control" id="edit_disc" name="edit_disc" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
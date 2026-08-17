
<?php include('includes/header.php'); ?>
<?php include('includes/sitebar.php'); ?>
<?php include('includes/admin_navbar.php'); ?>
<?php include('dbconnection.php');

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM admindetails");
$total_admins = mysqli_fetch_assoc($result)['total'];
?>
<?php
if (!isset($_SESSION["username"])) {
    header('location:admin_login.php');
  } 
?>

<style>
    #id{
        text-align: center;
    }
    .inactive-row {
        background-color: #f2f2f2;

    }
</style>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Admins Details </h1>
                    <h3>Total Connected Admin : <?php echo $total_admins; ?></h3>

                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashbord.php">Home</a></li>
                        <li class="breadcrumb-item active">Admin Details</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <div class="card">
        <?php
        $sql = "SELECT
            em.admin_id,cd.common_id, cd.email, cd.fname, cd.mname,cd.working_status, cd.lname, cd.mobile_no, ca.c_address, em.reg_date AS inter_reg_date, d.img AS document_img
            FROM
                admindetails em
                LEFT JOIN commondetails cd ON em.common_id = cd.common_id
                LEFT JOIN current_addresses ca ON cd.common_id = ca.common_id
                LEFT JOIN documents d ON cd.common_id = d.common_id";

        $result = mysqli_query($conn, $sql);

        if (!$result) {
            die("Error executing query: " . mysqli_error($conn));
        }
        ?>
        <!-- /.card-header -->

        <div class="card-body">
            <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>admin_id</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <!-- <th>Document Image</th> -->
                        <th>Mobile No</th>
                        <!-- <th>inter Registration Date</th> -->
                        <th>Working_status</th>
                        <th>Operations</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                        <tr>
                            <td id="id" ><?php echo htmlspecialchars($row['admin_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['fname'] . ' ' . $row['mname'] . ' ' . $row['lname']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <!-- <td>
                                <? //php
                                //$img_path = htmlspecialchars($row['document_img']);
                                // echo 'Stored path: ' . $img_path . '<br>'; // Print the stored path for debugging

                                //$full_img_path = '/loginsystem/uploads/images/' . $img_path;
                                // echo 'Full path: ' . $full_img_path . '<br>'; // Print the full path for debugging
                                //echo '<img src="' . $full_img_path . '" alt="Document Image" width="100px"hight="100px">';
                                // if (!empty($img_path) && file_exists($full_img_path)) {
                                //     echo '<img src="' . $full_img_path . '" alt="Document Image"width="10px"hight="10px">';
                                // } else {
                                //     // echo 'Image not available or path incorrect';
                                 // }
                                ?>
                            </td> -->
                            <td><?php echo htmlspecialchars($row['mobile_no']); ?></td>
                            <td id="id" ><button class="status-toggle btn btn-sm <?php echo $row['working_status'] == 'active' ? 'btn-success' : 'btn-danger'; ?>" data-id="<?php echo $row['admin_id']; ?>">
                                    <?php echo $row['working_status'] == 'active' ? 'Active' : 'Inactive'; ?>
                                </button></td>
                            <td id="id">
                                <button class="view btn btn-sm btn-info" onclick="handleView(<?php echo $row['admin_id']; ?>)"><i class="fas fa-eye"></i></button>
                                <button class="edit btn btn-sm btn-primary" onclick="handleEdit(<?php echo $row['admin_id']; ?>)"><i class="fas fa-edit"></i></button>
                                <?php if (isset($row['common_id'])) : ?>
                                    <a href="generate_pdf_admin.php?admin_id=<?php echo $row['admin_id']; ?>&common_id=<?php echo $row['common_id']; ?>" class="btn btn-sm btn-success" style="font-size: 20px;" target="_blank"><i class="fa fa-cloud-download"></i></a>
                                <?php else : ?>
                                    <span class="text-danger">Common ID not available</span>
                                <?php endif; ?>
                            </td>
                            
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
mysqli_close($conn);
include('includes/footer.php');
?>


<script>
    function handleView(admin_id) {
        // console.log("View clicked for inter ID: " + admin_id);
        window.location.href = 'view_admin.php?admin_id=' + admin_id;
    }


    function handleEdit(admin_id) {
        // Handle edit logic here, for example redirecting to edit page or displaying modal
        // console.log("Edit clicked for inter ID: " + admin_id);
        window.location.href = 'edit_admin.php?admin_id=' + admin_id;
    }
</script>
<?php
include('dbconnection.php'); // Include your database connection script
session_start();
?>
<?php
if (!isset($_SESSION["username"])) {
    header('location:admin_login.php');
}
?>
<?php
// Ensure inter_id is provided and is a valid number
if (isset($_GET['intern_id']) && is_numeric($_GET['intern_id'])) {
    $intern_id = $_GET['intern_id'];

    // Query to fetch detailed information of the intern
    $sql = "SELECT 
                em.*, 
                cd.*, 
                ca.*, 
                d.*, 
                pa.*, 
                lg.*, 
                re.*
            FROM 
                interdetails em
                LEFT JOIN commondetails cd ON em.common_id = cd.common_id
                LEFT JOIN current_addresses ca ON cd.common_id = ca.common_id
                LEFT JOIN documents d ON cd.common_id = d.common_id
                LEFT JOIN permanent_addresses pa ON cd.common_id = pa.common_id
                LEFT JOIN languagesknown lg ON cd.common_id = lg.common_id
                LEFT JOIN relations re ON cd.common_id = re.common_id
            WHERE 
                em.inter_id = $intern_id";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Fetching and sanitizing data
        $inter_id = htmlspecialchars($row['inter_id']);
        $email = htmlspecialchars($row['email']);
        $fullname = htmlspecialchars($row['fname'] . ' ' . $row['mname'] . ' ' . $row['lname']);
        $mobile_no = htmlspecialchars($row['mobile_no']);
        $intern_reg_date = htmlspecialchars($row['reg_date']);
        $intern_reg_date = date('d-m-Y', strtotime($intern_reg_date));

        $document_img = '/loginsystem/uploads/images/' . htmlspecialchars($row['img']);
        $document_signature = '/loginsystem/uploads/signature/' . htmlspecialchars($row['signature']);
        $document_aadhar_cards = '/loginsystem/uploads/aadhar_cards/' . htmlspecialchars($row['aadhar_card']);
        $document_pan_cards = '/loginsystem/uploads/pan_cards/' . htmlspecialchars($row['pan_card']);
        $document_college_permissions = '/loginsystem/uploads/college_permissions/' . htmlspecialchars($row['college_permission']);
        $document_resume = '/loginsystem/uploads/resume/' . htmlspecialchars($row['resume']);
        if($row['leave_pdf'])
        {
            $document_leave_pdf = '/loginsystem/uploads/leave_pdf/'. htmlspecialchars($row['leave_pdf']);
        }
        // Personal details
        $dob = htmlspecialchars($row['dob']);
        $place_of_birth = htmlspecialchars($row['place_of_birth']);
        $gender = htmlspecialchars($row['gender']);
        $physical_problem = htmlspecialchars($row['physical_problem']);
        $physical_problem_type = htmlspecialchars($row['physical_problem_type']);
        $blood_group = htmlspecialchars($row['blood_group']);
        $marital_status = htmlspecialchars($row['marital_status']);
        $working_status = htmlspecialchars($row['working_status']);

        // Internship details
        $college_name = htmlspecialchars($row['college_name']);
        $college_mobile_no = htmlspecialchars($row['college_mobile_no']);
        $college_email = htmlspecialchars($row['college_email']);
        $internship_duration = htmlspecialchars($row['internship_duration']);
        $semester = htmlspecialchars($row['semester']);

        //date
        $date_of_joining = htmlspecialchars($row["date_of_joining"]);
        $date_of_ending = htmlspecialchars($row["date_of_ending"]);
       

        // Skills
        $specialization = htmlspecialchars($row['specialization']);
        $working_subject = htmlspecialchars($row['working_sub']);
        $work_experience = htmlspecialchars($row['work_experience']);


        // Current address
        $c_address = htmlspecialchars($row['c_address']);
        $c_pincode = htmlspecialchars($row['c_pincode']);
        $c_city = htmlspecialchars($row['c_city']);

        // Permanent address
        $p_address = htmlspecialchars($row['p_address']);
        $p_pincode = htmlspecialchars($row['p_pincode']);
        $p_city = htmlspecialchars($row['p_city']);

        // Parent/Guardian details
        $parent_name = htmlspecialchars($row['name']);
        $parent_relationship = htmlspecialchars($row['relationship']);
        $parent_mobile = htmlspecialchars($row['parent_mobile_no']);

        
        $parent_occupation = htmlspecialchars($row['occupation']);
        $parent_department = htmlspecialchars($row['department']);

        // Passport details
        $passport_no = htmlspecialchars($row['passport_no']);
        $place_of_issue = htmlspecialchars($row['place_of_issue']);
        $date_of_issue = htmlspecialchars($row['date_of_issue']);

        $valid_till = htmlspecialchars($row['valid_till']);
        
        $special_endorsement = htmlspecialchars($row['special_endorsement']);

        // Additional documents
        $aadhar_no = htmlspecialchars($row['aadhar_no']);
        $pan_no = htmlspecialchars($row['pan_no']);

        if($row['reason_for_leave'])
        {
            $reason_for_leave = htmlspecialchars($row['reason_for_leave']);
        }
        $dob = date('d-m-Y', strtotime($dob));
        $date_of_joining = date('d-m-Y', strtotime($date_of_joining));
        $date_of_ending = date('d-m-Y', strtotime($date_of_ending));
        $valid_till = date('d-m-Y', strtotime($valid_till));
        $date_of_issue = date('d-m-Y', strtotime($date_of_issue));

        // Language known can be an array, so handle them accordingly
        $languages_known = htmlspecialchars($row['lang_name']);
        $languages_known = explode(',', $languages_known); // Assuming language_known is comma-separated

    } else {
        // Handle case where inter_id doesn't exist
        die('Intern not found.');
    }
} else {
    // Handle case where inter_id is missing or invalid
    die('Invalid intern ID.');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Internship Details</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <style>
        .intern-details {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        }

        .intern-details h2 {
            font-size: 24px;
            margin-bottom: 15px;
        }

        .intern-details img {
            height: 300px;
            width: 300px;
            margin-bottom: 15px;
        }

        .intern-details p {
            font-size: 16px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="intern-details">
            <h2>Internship Details</h2>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Intern ID :</strong> <?php echo $inter_id; ?></p>
                    <p><strong>Working Status :</strong> <?php echo $working_status ?></p>
                    <p><strong>Email :</strong> <?php echo $email; ?></p>
                    <p><strong>Full Name :</strong> <?php echo $fullname; ?></p>
                    <p><strong>Mobile No :</strong> <?php echo $mobile_no; ?></p>
                    <p><strong>Joining Date : </strong><?php echo $date_of_joining ?></p>
                    <p><strong>Ending Date : </strong><?php echo ($date_of_ending != '0000-00-00') ? $date_of_ending : '-'; ?></p>
                    <p><strong>Intern Registration Date :</strong> <?php echo $intern_reg_date; ?></p>
                </div>
                <div class="col-md-6 text-center">
                    <img src="<?php echo $document_img; ?>" alt="Document Image">
                </div>
            </div>
            <hr>
            <h3>Personal Details</h3>
            <p><strong>Date Of Birth :</strong> <?php echo $dob; ?></p>
            <p><strong>Place Of Birth :</strong> <?php echo $place_of_birth; ?></p>
            <p><strong>Gender :</strong> <?php echo $gender; ?></p>
            <p><strong>Blood Group :</strong> <?php echo $blood_group; ?></p>
            <p><strong>Marital Status :</strong> <?php echo ($marital_status === "yes") ? "Married" : "Not Married"; ?></p>
            <p><strong>Any Physical Problems? :</strong> <?php echo $physical_problem; ?></p>
             <?php if ($physical_problem === 'yes' && $physical_problem_type !== '') : ?>
                <p><strong>Type of Physical Problems? :</strong> <?php echo $physical_problem_type; ?></p>
            <?php endif; ?>
           
            <hr>
            <h3>Skills</h3>
            <p><strong>Specialization :</strong> <?php echo $specialization; ?></p>
            <p><strong>Department :</strong> <?php echo $working_subject; ?></p>
            <p><strong>Work Experience :</strong> <?php echo $work_experience; ?></p>
            <hr>
            <h3>Current Address</h3>
            <p><strong>Address :</strong> <?php echo $c_address; ?></p>
            <p><strong>Pincode :</strong> <?php echo $c_pincode; ?></p>
            <p><strong>City :</strong> <?php echo $c_city; ?></p>
            <hr>
            <h3>Permanent Address</h3>
            <p><strong>Address :</strong> <?php echo $p_address; ?></p>
            <p><strong>Pincode :</strong> <?php echo $p_pincode; ?></p>
            <p><strong>City :</strong> <?php echo $p_city; ?></p>
            <hr>
            <h3>Parent/Guardian Details</h3>
            <p><strong>Name :</strong> <?php echo $parent_name; ?></p>
            <p><strong>Relationship :</strong> <?php echo $parent_relationship; ?></p>
            <p><strong>Mobile No. :</strong> <?php echo $parent_mobile; ?></p>
            <p><strong>Occupation :</strong> <?php
                                                echo $parent_occupation; ?></p>
            <p><strong>Department :</strong> <?php echo $parent_department; ?></p>
            <hr>
            <h3>College details</h3>
            <p><strong>College Name :</strong><?php echo $college_name ?></p>
            <p><strong>College Mobile number :</strong> <?php echo $college_mobile_no ?></p>
            <p><strong>College Email :</strong><?php echo $college_email ?> </p>
            <p><strong>Semester :</strong><?php echo $semester ?></p>
            <p><strong>Internship Duration :</strong><?php echo $internship_duration ?></p>
            <hr>
            <?php if (!empty($passport_no)) : ?>
                <h3>Passport Details</h3>
                <p><strong>Passport No :</strong> <?php echo $passport_no; ?></p>
                <p><strong>Place Of Issue :</strong> <?php echo $place_of_issue; ?></p>
                <p><strong>Date Of Issue :</strong> <?php echo ($date_of_issue != '00-00-0000') ? $date_of_issue : '-'; ?></p>
                <p><strong>Valid Till :</strong> <?php echo ($valid_till != '00-00-0000') ? $valid_till : '-'; ?></p>

                <p><strong>Special Endorsement :</strong> <?php echo $special_endorsement; ?></p>
                <hr>
            <?php endif; ?>

            <h3>Additional Documents</h3>
            <p><strong>Aadhar No :</strong> <?php echo $aadhar_no; ?></p>
            <p><strong>PAN No :</strong> <?php echo $pan_no; ?></p>
            <hr>
            <h3>Languages Known</h3>
            <ul>
                <?php foreach ($languages_known as $language) : ?>
                    <li><?php echo htmlspecialchars(ucfirst($language)); ?></li>
                <?php endforeach; ?>
            </ul>
            

            <p><a href="<?php echo $document_signature; ?>" target="_blank">View Signature</a></p>
            <p><a href="<?php echo $document_aadhar_cards; ?>" target="_blank">View Aadhar Card</a></p>
            <p><a href="<?php echo $document_pan_cards; ?>" target="_blank">View PAN Card</a></p>
            <p><a href="<?php echo $document_college_permissions; ?>" target="_blank">View College_permissions</a></p>
            <p><a href="<?php echo $document_resume; ?>" target="_blank">View Resume</a></p>

            
            <?php if ($row['reason_for_leave']) : ?>
                <hr>
                <p><strong>Reason For Leave :</strong> <?php echo $reason_for_leave; ?></p>
            <?php endif; ?>
            <?php if ($row['leave_pdf']) : ?>
                <p>
                    <a href="<?php echo $document_leave_pdf; ?>" target="_blank">View leave_pdf</a>
                </p>
            <?php endif; ?>
        </div>
    </div>
    <script src="https-//code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https-//cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https-//stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="login.js"></script>
</body>

</html>
<?php
mysqli_close($conn);
?>
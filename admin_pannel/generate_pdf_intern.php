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
ob_start();
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use TCPDF as TCPDF;
use setasign\Fpdi\Tcpdf\Fpdi;

// Ensure intern_id is provided and is a valid number
if (isset($_GET['intern_id']) && is_numeric($_GET['intern_id'])) {
    $intern_id = mysqli_real_escape_string($conn, $_GET['intern_id']);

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
        $fname = htmlspecialchars($row["fname"]);
        $mname = htmlspecialchars($row["mname"]);
        $lname = htmlspecialchars($row["lname"]);
        $mobile_no = htmlspecialchars($row['mobile_no']);
        $intern_reg_date = htmlspecialchars($row['reg_date']);
        $intern_reg_date = date('d-m-Y', strtotime($intern_reg_date));
        $mobile_no = htmlspecialchars($row["mobile_no"]);
        $parent_mobile_no = htmlspecialchars($row["parent_mobile_no"]);
        $e_post = htmlspecialchars($row["e_post"]);
        // Personal details
        $dob = htmlspecialchars($row['dob']);
        $place_of_birth = htmlspecialchars($row['place_of_birth']);
        $gender = htmlspecialchars($row['gender']);
        $blood_group = htmlspecialchars($row['blood_group']);
        $marital_status = htmlspecialchars($row['marital_status']);
        $working_status = htmlspecialchars($row['working_status']);
        $physical_problem = htmlspecialchars($row['physical_problem']);
        $physical_problem_type = !empty($row['physical_problem_type']) ? htmlspecialchars($row['physical_problem_type']) : 'none';
        $specialization = htmlspecialchars($row["specialization"]);
        // Internship details
        $college_name = htmlspecialchars($row['college_name']);
        $college_mobile_no = htmlspecialchars($row['college_mobile_no']);
        $college_email = htmlspecialchars($row['college_email']);
        $internship_duration = htmlspecialchars($row['internship_duration']);
        $semester = htmlspecialchars($row['semester']);

        // Address details
        $c_address = htmlspecialchars($row['c_address']);
        $c_pincode = htmlspecialchars($row['c_pincode']);
        $c_city = htmlspecialchars($row['c_city']);
        $p_address = htmlspecialchars($row['p_address']);
        $p_pincode = htmlspecialchars($row['p_pincode']);
        $p_city = htmlspecialchars($row['p_city']);

        // Parent/Guardian details
        $parent_name = htmlspecialchars($row['name']);
        $parent_relationship = htmlspecialchars($row['relationship']);
        $parent_dob = htmlspecialchars($row['dob']);
        $parent_occupation = htmlspecialchars($row['occupation']);
        $parent_department = htmlspecialchars($row['department']);

        // Passport details (if any)
        $passport_no = htmlspecialchars($row['passport_no']);
        $place_of_issue = htmlspecialchars($row['place_of_issue']);
        $date_of_issue = htmlspecialchars($row['date_of_issue']);
        $valid_till = htmlspecialchars($row['valid_till']);
        $special_endorsement = htmlspecialchars($row['special_endorsement']);
        $work_experience = htmlspecialchars($row["work_experience"]);
        $specialization = htmlspecialchars($row["specialization"]);
        $working_subject = htmlspecialchars($row["working_sub"]);
        $reason_for_leave = htmlspecialchars($row["reason_for_leave"]);

        // Document paths
        $document_img = $_SERVER['DOCUMENT_ROOT'] . '/loginsystem/uploads/images/' . htmlspecialchars($row['img']);
        $document_signature = $_SERVER['DOCUMENT_ROOT'] . '/loginsystem/uploads/signature/' . htmlspecialchars($row['signature']);
        $document_aadhar_cards = $_SERVER['DOCUMENT_ROOT'] . '/loginsystem/uploads/aadhar_cards/' . htmlspecialchars($row['aadhar_card']);
        $document_pan_cards = $_SERVER['DOCUMENT_ROOT'] . '/loginsystem/uploads/pan_cards/' . htmlspecialchars($row['pan_card']);
        $document_college_permissions = $_SERVER['DOCUMENT_ROOT'] . '/loginsystem/uploads/college_permissions/' . htmlspecialchars($row['college_permission']);
        $document_resume = $_SERVER['DOCUMENT_ROOT'] . '/loginsystem/uploads/resume/' . htmlspecialchars($row['resume']);

        if ($row['reason_for_leave']) {
            $reason_for_leave = htmlspecialchars($row["reason_for_leave"]);
        }
        if ($row['leave_pdf']) {
            $document_leave_pdf = $_SERVER['DOCUMENT_ROOT'] . '/loginsystem/uploads/leave_pdf/' . htmlspecialchars($row['leave_pdf']);
        }
        // Date formatting

        $date_of_joining = htmlspecialchars($row["date_of_joining"]);
        $date_of_ending = htmlspecialchars($row["date_of_ending"]);
        $date_of_joining_formatted = date('d-m-Y', strtotime($date_of_joining));
        $date_of_ending_formatted = date('d-m-Y', strtotime($date_of_ending));

        $married = "married";
        $not_married = "not married";
        // Additional documents
        $aadhar_no = htmlspecialchars($row['aadhar_no']);
        $pan_no = htmlspecialchars($row['pan_no']);
        $parent_dob = date('d-m-Y', strtotime($parent_dob));
        $dob = date('d-m-Y', strtotime($dob));
        // Language known can be an array, so handle them accordingly
        $languages_known = htmlspecialchars($row['lang_name']);
        // Initialize Dompdf
        $dompdf = new Dompdf();

        // HTML content for main PDF
        $html = "<!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Intern Details Page</title>
             <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
        }
        h2 {
            text-align: center;
        }
        .form-group {
            width: 45%;
            margin-bottom: 15px;
            box-sizing: border-box;
            display: inline-block;
            vertical-align: top;
        }
            .form-group1 {
            width: 30%; 
            margin-bottom: 15px;
            box-sizing: border-box;
            display: inline-block;
            vertical-align: top;
        }
        .form-group.full-width {
            width: 100%;
            margin-right: 0;
        }
            .form-group1 label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-group1 input, 
        .form-group1 textarea,
        .form-group1 select {
            width: calc(100% - 16px); /* Adjust width to fit within 45% and account for padding and border */
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            margin-top: 5px; /* Adjust spacing */
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-group input, 
        .form-group textarea,
        .form-group select {
            width: calc(100% - 16px); /* Adjust width to fit within 45% and account for padding and border */
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            margin-top: 5px; /* Adjust spacing */
        }
        .form-row {
            margin-bottom: 20px;
            overflow: hidden;
        }
        .bg-info {
            background-color: #17a2b8;
            color: white;
            padding: 10px;
            margin: 20px 0 10px;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
    </style>
        </head>
        <body>
            <div class='container'>
                <h2 class='text-center'>Intern Details Page</h2>
                <form action='query_update_admin.php' name='form' method='POST' onsubmit='return validate()' enctype='multipart/form-data'>
                    <input type='hidden' name='admin_id' value=' $intern_id'>
        
                    <div class='bg-info text-center'>Post and Status</div>
                    <div class='form-row'>
                        <div class='form-group1'>
                            <label for='admin'>Post</label>
                            <input type='text' id='admin' name='admin' value=' $e_post'>
                        </div>
                        <div class='form-group1'>
                            <label for='working_status'>Working Status</label>
                            <input type='text' id='working_status' name='working_status' value=' $working_status'>
                        </div>
                        <div class='form-group1'>
                            <label for='admin_id'>Intern Id</label>
                            <input type='text' id='admin_id' name='admin_id' value=' $intern_id'>
                        </div>
                    </div>
        
                    <div class='bg-info text-center'>Personal Details</div>
                    <div class='form-row'>
                        <div class='form-group1'>
                            <label for='fname'>First Name</label>
                            <input type='text' id='fname' name='fname' value=' $fname'>
                        </div>
                        <div class='form-group1'>
                            <label for='mname'>Middle Name</label>
                            <input type='text' id='mname' name='mname' value=' $mname'>
                        </div>
                        <div class='form-group1'>
                            <label for='lname'>Last Name</label>
                            <input type='text' id='lname' name='lname' value=' $lname'>
                        </div>
                    </div>
        
                    <div class='form-row'>
                        <div class='form-group'>
                            <label for='email'>Email</label>
                            <input type='text' id='email' name='email' value=' $email'>
                        </div>
                        <div class='form-group'>
                            <label for='dob'>Date of Birth</label>
                            <input type='date' id='dob' name='dob' value=' $dob'>
                        </div>
                        
                    </div>
        
                    <div class='form-row'>
                        <div class='form-group1'>
                            <label for='gender'>Gender</label>
                            <input type='text' id='gender' name='gender' value=' $gender'>
                        </div>
                        <div class='form-group1'>
                            <label for='mobile_no'>Mobile Number</label>
                            <input type='tel' id='mobile_no' name='mobile_no' value=' $mobile_no'>
                        </div>
                        <div class='form-group1'>
                            <label for='parent_mobile_no'>Parents Mobile Number</label>
                            <input type='tel' id='parent_mobile_no' name='parent_mobile_no' value='$parent_mobile_no'>
                        </div>
                    </div>
        
                    <div class='form-row'>
                    <div class='form-group1'>
                        <label for='blood_group'>Blood Group</label>
                        <input type='text' id='blood_group' name='blood_group' value=' $blood_group'>
                    </div>
                    <div class='form-group1'>
                        <label for='languages_known'>Languages Known</label>
                        <input type='text' id='languages_known' name='languages_known' value='$languages_known '>
                    </div>
                    <div class='form-group1'>
                            <label for='place_of_birth'>Place of Birth</label>
                            <input type='text' id='place_of_birth' name='place_of_birth' value=' $place_of_birth'>
                        </div>
                        </div>
                        
                        <div class='form-row'>
                            <div class='form-group1'>
                        <label for='physical_problem'>Physical Problem</label>
                        <input type='text' id='physical_problem' name='physical_problem' value=' $physical_problem'>
                    </div>
                    
                   <div class='form-group1'>
                 <label for='physical_problem_type'>Physical Problem Type</label>
                    <input type='text' id='physical_problem_type' name='physical_problem_type' value= '$physical_problem_type' >
                </div>
                </div>

        
                    <div class='bg-info text-center'>Skills</div>
                    <div class='form-row'>
                        <div class='form-group'>
                            <label for='specialization'>Specialization</label>
                            <input type='text' id='specialization' name='specialization' value=' $specialization'>
                        </div>
                        <div class='form-group'>
                            <label for='working_subject'>Department</label>
                            <input type='text' id='working_subject' name='working_subject' value=' $working_subject'>
                        </div>
                    </div>
                    <div class='form-row'>
                        <div class='form-group1'>
                            <label for='date_of_joining'>Date of Joining</label>
                            <input type='date' id='date_of_joining' name='date_of_joining' value=' $date_of_joining'>
                        </div>
                        <div class='form-group1'>
                            <label for='date_of_ending'>Ending Date</label>
                            <input type='date' id='date_of_ending' name='date_of_ending' value=' $date_of_ending'>
                        </div>
                        <div class='form-group1'>
                        <label for='work_experience'>Work Experience</label>
                        <input type='text' id='work_experience' name='work_experience' value=' $work_experience'>
                    </div>
                    </div>
                    <div class='bg-info text-center'>Address Details</div>
                    <div class='form-group full-width'>
                        <label for='c_address'>Present Address</label>
                        <textarea id='c_address' name='c_address' rows='3'> $c_address</textarea>
                    </div>
                    <div class='form-row'>
                        <div class='form-group'>
                            <label for='c_pincode'>Present Pincode</label>
                            <input type='text' id='c_pincode' name='c_pincode' value=' $c_pincode'>
                        </div>
                        <div class='form-group'>
                            <label for='c_city'>City</label>
                            <input type='text' id='c_city' name='c_city' value=' $c_city'>
                        </div>
                    </div>
        
                    <div class='form-group full-width'>
                        <label for='p_address'>Permanent Address</label>
                        <textarea id='p_address' name='p_address' rows='3'> $p_address</textarea>
                    </div>
        
                    <div class='form-row'>
                        <div class='form-group'>
                            <label for='p_pincode'>Permanent Pincode</label>
                            <input type='text' id='p_pincode' name='p_pincode' value=' $p_pincode'>
                        </div>
                        <div class='form-group'>
                            <label for='p_city'>Permanent City</label>
                            <input type='text' id='p_city' name='p_city' value=' $p_city'>
                        </div>
                    </div>
        
                    <div class='bg-info text-center'>Family Details</div>
                    <div class='form-group '>
                        <label for='marital_status'>Marital Status</label>";
        if ($marital_status === "yes") {
            $marital_status = "Married";
        } else {
            $marital_status = "Not Married";
        }

        $html .=
            "
                   <input type='text' id='marital_status' name='marital_status' value=' $marital_status'>
                    </div>
                        <div class='form-group'>
                            <label for='name'>Parent Name</label>
                            <input type='text' id='name' name='name' value=' $parent_name'>
                        </div>
                                        <div class='form-group'>
                            <label for='relationship'>Relationship</label>
                            <input type='text' id='relationship' name='relationship' value=' $parent_relationship'>
                        </div>
                        <div class='form-group'>
                            <label for='parent_dob'>Parent Date of Birth</label>
                            <input type='date' id='parent_dob' name='parent_dob' value=' $parent_dob'>
                        </div>
                    <div class='form-row'>
                        <div class='form-group'>
                            <label for='occupation'>Parent Occupation</label>
                            <input type='text' id='occupation' name='occupation' value=' $parent_occupation'>
                        </div>
                        <div class='form-group'>
                            <label for='department'>Parent Department</label>
                            <input type='text' id='department' name='department' value=' $parent_department'>
                        </div>
                    </div>
                    <div class='bg-info text-center'>Passport Details</div>
                    <div class='form-row'>
                        <div class='form-group'>
                            <label for='passport_no'>Passport Number</label>
                            <input type='text' id='passport_no' name='passport_no' value=' $passport_no'>
                        </div>
                        <div class='form-group'>
                            <label for='place_of_issue'>Place of Issue</label>
                            <input type='text' id='place_of_issue' name='place_of_issue' value=' $place_of_issue'>
                        </div>
                    </div>
                    <div class='form-row'>
                        <div class='form-group'>
                            <label for='date_of_issue'>Date of Issue</label>
                            <input type='date' id='date_of_issue' name='date_of_issue' value=' $date_of_issue'>
                        </div>
                        <div class='form-group'>
                            <label for='valid_till'>Valid Till</label>
                            <input type='date' id='valid_till' name='valid_till' value=' $valid_till'>
                        </div>
                    </div>
                    <div class='form-group full-width'>
                        <label for='special_endorsement'>Special Endorsements</label>
                        <textarea id='special_endorsement' name='special_endorsement' rows='3'> $special_endorsement</textarea>
                    </div>
        
                    <div class='bg-info text-center'>Documents</div>
                    <div class='form-row'>
                        <div class='form-group'>
                            <label for='aadhar_no'>Aadhaar Number</label>
                            <input type='text' id='aadhar_no' name='aadhar_no' value=' $aadhar_no'>
                        </div>
                        <div class='form-group'>
                            <label for='pan_no'>PAN Number</label>
                            <input type='text' id='pan_no' name='pan_no' value=' $pan_no'>
                        </div>
                    </div>
                    <div class='bg-info text-center'>College Details</div>
                    <div class='form-row'>
                        <div class='form-group'>
                            <label for='college_name'>College Name</label>
                            <input type='text' id='college_name' name='college_name' value=' $college_name'>
                        </div>
                        <div class='form-group'>
                            <label for='internship_duration'>Internship Duration</label>
                            <input type='text' id='internship_duration' name='internship_duration' value=' $internship_duration'>
                        </div>
                        <div class='form-group1'>
                            <label for='college_email'>College Email</label>
                            <input type='text' id='college_email' name='college_email' value=' $college_email'>
                        </div>
                        <div class='form-group1'>
                            <label for='college_mobile_no'>College Mobile No</label>
                            <input type='text' id='college_mobile_no' name='college_mobile_no' value=' $college_mobile_no'>
                        </div>
                        <div class='form-group1'>
                            <label for='semester'>Semester</label>
                            <input type='text' id='semester' name='semester' value=' $semester'>
                        </div>
                    </div>
                    

                    <!-- Additional fields can be added here -->
                </form>
            </div>
        </body>
        </html>";
        
        // Load HTML content into Dompdf
        $dompdf->loadHtml($html);

        // Set paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render PDF (important for headers/footers)
        $dompdf->render();

        // Save the PDF file to a temporary file
        $outputPdfPath = tempnam(sys_get_temp_dir(), 'internship_details_') . '.pdf';
        file_put_contents($outputPdfPath, $dompdf->output());

        // Check if files exist and are readable
        $files = [
            $document_aadhar_cards,
            $document_pan_cards,
            $document_college_permissions,
            $document_resume,
        ];
        if ($row['leave_pdf']) {
            $files[] = $_SERVER['DOCUMENT_ROOT'] . '/loginsystem/uploads/leave_pdf/'. htmlspecialchars($row['leave_pdf']);
        }

        foreach ($files as $file) {
            if (!file_exists($file)) {
                die('Error- File does not exist - ' . $file);
            }
            if (!is_readable($file)) {
                die('Error- File is not readable - ' . $file);
            }
        }

        // Initialize FPDI
        require_once __DIR__ . '/../vendor/tecnickcom/tcpdf/tcpdf.php';
        $combinedPdf = new Fpdi();

        // Remove headers/footers if not needed
        $combinedPdf->setPrintHeader(false);
        $combinedPdf->setPrintFooter(false);

        // Import the main PDF content (HTML content generated by Dompdf)
        $pageCount = $combinedPdf->setSourceFile($outputPdfPath);
        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
            $tplIdx = $combinedPdf->importPage($pageNo);
            $combinedPdf->AddPage();
            $combinedPdf->useTemplate($tplIdx);
        }

        // Add a new page for images (assuming you want images on a separate page)
        $combinedPdf->AddPage();

        // Import image and signature
        try {
            // Add image
            if (file_exists($document_img) && is_readable($document_img)) {
                $combinedPdf->Image($document_img, 10, 10, 100, 0, '', '', '', false, 300);
            } else {
                throw new Exception('Image file is missing or not readable.');
            }

            // Add signature
            if (file_exists($document_signature) && is_readable($document_signature)) {
                $combinedPdf->Image($document_signature, 10, 120, 100, 0, '', '', '', false, 300);
            } else {
                throw new Exception('Signature file is missing or not readable.');
            }
        } catch (Exception $e) {
            die('Error adding image or signature- ' . $e->getMessage());
        }

        // Import additional document files
        foreach ($files as $file) {
            try {
                $pageCount = $combinedPdf->setSourceFile($file);
                for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                    $tplIdx = $combinedPdf->importPage($pageNo);
                    $combinedPdf->AddPage();
                    $combinedPdf->useTemplate($tplIdx);
                }
            } catch (Exception $e) {
                die('Error importing file- ' . $file . ' - ' . $e->getMessage());
            }
        }

        // Output the combined PDF
        $combinedPdf->Output('internship_details_' . $intern_id . '.pdf', 'D');

        // End output buffering and flush the output
        ob_end_flush();
    } else {
        die('Intern not found.');
    }
} else {
    die('Invalid intern ID.');
}
?>
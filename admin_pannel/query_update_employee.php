<?php
session_start();
include('dbconnection.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['employee_id']) && is_numeric($_POST['employee_id'])) {
        $employee_id = intval($_POST['employee_id']);


        $email = mysqli_real_escape_string($conn, $_POST["email"]);
        $dob = mysqli_real_escape_string($conn, $_POST["dob"]);
        $place_of_birth = mysqli_real_escape_string($conn, $_POST["place_of_birth"]);
        $gender = mysqli_real_escape_string($conn, $_POST["gender"]);
        $blood_group = mysqli_real_escape_string($conn, $_POST["blood_group"]);
        $physical_problem = isset($_POST['physical_problem']) ? mysqli_real_escape_string($conn, $_POST['physical_problem']) : 'no';
        $physical_problem_type = isset($_POST['physical_problem_type']) ? mysqli_real_escape_string($conn, $_POST['physical_problem_type']) : NULL;
        $marital_status = mysqli_real_escape_string($conn, $_POST["marital_status"]);
        $fname = mysqli_real_escape_string($conn, $_POST["fname"]);
        $mname = mysqli_real_escape_string($conn, $_POST["mname"]);
        $lname = mysqli_real_escape_string($conn, $_POST["lname"]);

        $mobile_no = mysqli_real_escape_string($conn, $_POST["mobile_no"]);
        $parent_mobile_no = mysqli_real_escape_string($conn, $_POST["parent_mobile_no"]);
        $e_post = mysqli_real_escape_string($conn, $_POST["e_post"]);
        $specialization = mysqli_real_escape_string($conn, $_POST["specialization"]);
        $working_subject = mysqli_real_escape_string($conn, $_POST["working_subject"]);
        //employee details 
        $work_experience = mysqli_real_escape_string($conn, $_POST["work_experience"]);
        //current address 
        $current_address = mysqli_real_escape_string($conn, $_POST["c_address"]);
        $current_pincode = mysqli_real_escape_string($conn, $_POST["c_pincode"]);
        $current_city = mysqli_real_escape_string($conn, $_POST["c_city"]);
        //permanent address
        $permanent_address = mysqli_real_escape_string($conn, $_POST["p_address"]);
        $permanent_pincode = mysqli_real_escape_string($conn, $_POST["p_pincode"]);
        $permanent_city = mysqli_real_escape_string($conn, $_POST["p_city"]);
        //realation details
        $parent_name = mysqli_real_escape_string($conn, $_POST["name"]);
        $parent_relationship = mysqli_real_escape_string($conn, $_POST["relationship"]);
        $parent_dob = mysqli_real_escape_string($conn, $_POST["parent_dob"]);
        $parent_occupation = mysqli_real_escape_string($conn, $_POST["occupation"]);
        $parent_department = mysqli_real_escape_string($conn, $_POST["department"]);
        //passport details :
        // Passport details
        if (isset($_POST['no_passport'])) {
            $passport_no = $place_of_issue = $date_of_issue = $valid_till = $special_endorsement = NULL;
        } else {
            $passport_no = isset($_POST['passport_no']) ? mysqli_real_escape_string($conn, $_POST['passport_no']) : null;
            $place_of_issue = isset($_POST['place_of_issue']) ? mysqli_real_escape_string($conn, $_POST['place_of_issue']) : null;
            $date_of_issue = isset($_POST['date_of_issue']) ? mysqli_real_escape_string($conn, $_POST['date_of_issue']) : null;
            $valid_till = isset($_POST['valid_till']) ? mysqli_real_escape_string($conn, $_POST['valid_till']) : null;
            $special_endorsement = isset($_POST['special_endorsement']) ? mysqli_real_escape_string($conn, $_POST['special_endorsement']) : null;
        }
        //documents 
        $aadhar_no = mysqli_real_escape_string($conn, $_POST["aadhar_no"]);
        $pan_no = mysqli_real_escape_string($conn, $_POST["pan_no"]);
        //college details for employee
        $college_name = isset($_POST['college_name']) ? mysqli_real_escape_string($conn, $_POST['college_name']) : null;
        $employeeship_duration = isset($_POST['employeeship_duration']) ? mysqli_real_escape_string($conn, $_POST['employeeship_duration']) : null;
        $semester = isset($_POST['semester']) ? mysqli_real_escape_string($conn, $_POST['semester']) : null;
        $college_mobile_no = isset($_POST['college_mobile_no']) ? mysqli_real_escape_string($conn, $_POST['college_mobile_no']) : null;
        $college_email = isset($_POST['college_email']) ? mysqli_real_escape_string($conn, $_POST['college_email']) : null;

        if (isset($_POST['working_status'])) {
            $working_status = mysqli_real_escape_string($conn, $_POST['working_status']);
        } else {
            // Handle the case where working_status is not set
            $working_status = 'default_value'; // Set a default value or handle the error
        }
        $date_of_joining = mysqli_real_escape_string($conn, $_POST["date_of_joining"]);
        $date_of_ending = mysqli_real_escape_string($conn, $_POST["date_of_ending"]);
        // $college_permission = mysqli_real_escape_string($conn, $_POST["college_permission"]);
        $language_known = implode(',', array_map('mysqli_real_escape_string', array_fill(0, count($_POST['language_known']), $conn), $_POST['language_known']));
        $reason_for_leave=isset($_POST['reason_for_leave']) ? mysqli_real_escape_string($conn, $_POST['reason_for_leave']) : null;
        $leave_pdf_old = mysqli_real_escape_string($conn, $_POST['leave_pdf_old']);
        $leave_pdf = isset($_POST['leave_pdf']) ? mysqli_real_escape_string($conn, $_POST['leave_pdf']) : NULL;

        $base_dir = __DIR__ . '/../admin_pannel/loginsystem/uploads/';
        // Define subdirectories for different file types
        $signature_dir = $base_dir . 'signature/';
        $image_dir = $base_dir . 'images/';
        $aadhar_dir = $base_dir . 'aadhar_cards/';
        $pan_dir = $base_dir . 'pan_cards/';
        $permission_dir = $base_dir . 'college_permissions/';
        $resume_dir = $base_dir . 'resume/';
        $leave_pdf_dir = $base_dir . 'leave_pdf/';

        // Ensure the directories exist (create them if they don't)
        if (!is_dir($image_dir)) mkdir($image_dir, 0755, true);
        if (!is_dir($aadhar_dir)) mkdir($aadhar_dir, 0755, true);
        if (!is_dir($pan_dir)) mkdir($pan_dir, 0755, true);
        if (!is_dir($permission_dir)) mkdir($permission_dir, 0755, true);
        if (!is_dir($signature_dir)) mkdir($signature_dir, 0755, true);
        if (!is_dir($resume_dir)) mkdir($resume_dir, 0755, true);
        if (!is_dir($leave_pdf_dir)) mkdir($leave_pdf_dir, 0755, true);

        // Escape and fetch mobile number
        // Escape and fetch mobile number
        $mobile_no = mysqli_real_escape_string($conn, $_POST["mobile_no"]);

        // File upload handling
        if (isset($_FILES["img"]) && $_FILES["img"]["error"] == UPLOAD_ERR_OK) {
            $img = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . '_img.jpg'; // Construct unique filename
            $img_temp = $_FILES["img"]["tmp_name"];
            if (move_uploaded_file($img_temp, $image_dir . $img)) {
                echo "Image uploaded successfully.";
            } else {
                echo "Failed to upload image.";
            }
        } else {
            // Handle file upload error for img field
            $img = "";
        }
        if (isset($_FILES["resume"]) && $_FILES["resume"]["error"] == UPLOAD_ERR_OK) {
            $resume = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . 'resume.pdf'; // Construct unique filename
            $resume_temp = $_FILES["resume"]["tmp_name"];
            if (move_uploaded_file($resume_temp, $resume_dir . $resume)) {
                echo "resume uploaded successfully.";
            } else {
                echo "Failed to upload resume.";
            }
        } else {
            // Handle file upload error for college_permission field
            $resume = "";
        }
        if (isset($_FILES["signature"]) && $_FILES["signature"]["error"] == UPLOAD_ERR_OK) {
            $signature = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . '_signature.jpg'; // Construct unique filename
            $signature_temp = $_FILES["signature"]["tmp_name"];
            if (move_uploaded_file($signature_temp, $signature_dir . $signature)) {
                echo "signature uploaded successfully.";
            } else {
                echo "Failed to upload signature.";
            }
        } else {
            // Handle file upload error for img field
            $signature = "";
        }

        if (isset($_FILES["aadhar_card"]) && $_FILES["aadhar_card"]["error"] == UPLOAD_ERR_OK) {
            $aadhar_card = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . '_aadhar_card.pdf'; // Construct unique filename
            $aadhar_card_temp = $_FILES["aadhar_card"]["tmp_name"];
            if (move_uploaded_file($aadhar_card_temp, $aadhar_dir . $aadhar_card)) {
                echo "Aadhar card uploaded successfully.";
            } else {
                echo "Failed to upload aadhar card.";
            }
        } else {
            // Handle file upload error for aadhar_card field
            $aadhar_card = "";
        }

        if (isset($_FILES["pan_card"]) && $_FILES["pan_card"]["error"] == UPLOAD_ERR_OK) {
            $pan_card = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . '_pan_card.pdf'; // Construct unique filename
            $pan_card_temp = $_FILES["pan_card"]["tmp_name"];
            if (move_uploaded_file($pan_card_temp, $pan_dir . $pan_card)) {
                echo "PAN card uploaded successfully.";
            } else {
                echo "Failed to upload PAN card.";
            }
        } else {
            // Handle file upload error for pan_card field
            $pan_card = "";
        }

        if (isset($_FILES["college_permission"]) && $_FILES["college_permission"]["error"] == UPLOAD_ERR_OK) {
            $college_permission = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . '_college_permission.pdf'; // Construct unique filename
            $college_permission_temp = $_FILES["college_permission"]["tmp_name"];
            if (move_uploaded_file($college_permission_temp, $permission_dir . $college_permission)) {
                echo "College permission uploaded successfully.";
            } else {
                echo "Failed to upload college permission.";
            }
        } else {
            // Handle file upload error for college_permission field
            $college_permission = "";
        }
        if($leave_pdf != '' || $leave_pdf != NULL)
        {
            if (isset($_FILES["leave_pdf"]) && $_FILES["leave_pdf"]["error"] == UPLOAD_ERR_OK) {
                $leave_pdf = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . 'leave_pdf.pdf'; // Construct unique filename
                $leave_pdf_temp = $_FILES["leave_pdf"]["tmp_name"];
                if (move_uploaded_file($leave_pdf_temp, $leave_pdf_dir . $leave_pdf)) {
                    echo "leave_pdf uploaded successfully.";
                } else {
                    echo "Failed to upload college leave_pdf.";
                }
            } 
            unlink("uploads/leave_pdf/".$leave_pdf_old);
        }
        else
        {
            $leave_pdf=$leave_pdf_old;
            if (isset($_FILES["leave_pdf"]) && $_FILES["leave_pdf"]["error"] == UPLOAD_ERR_OK) {
                $leave_pdf = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . 'leave_pdf.pdf'; // Construct unique filename
                $leave_pdf_temp = $_FILES["leave_pdf"]["tmp_name"];
                if (move_uploaded_file($leave_pdf_temp, $leave_pdf_dir . $leave_pdf)) {
                    echo "leave_pdf uploaded successfully.";
                } else {
                    echo "Failed to upload college leave_pdf.";
                }
            } 
        }


        // Update employee details in the database
        $query_common_id = "SELECT common_id FROM employeedetails WHERE employee_id = '$employee_id'";
        $result_common_id = mysqli_query($conn, $query_common_id);

        if ($result_common_id && mysqli_num_rows($result_common_id) > 0) {
            $row = mysqli_fetch_assoc($result_common_id);
            $common_id = $row['common_id'];
                $update_commondetails_query = "
                    UPDATE commondetails SET 
                        email='$email', dob='$dob', place_of_birth='$place_of_birth', gender='$gender', 
                        blood_group='$blood_group', physical_problem='$physical_problem', physical_problem_type='$physical_problem_type', marital_status='$marital_status', fname='$fname', 
                        mname='$mname', lname='$lname', mobile_no='$mobile_no', parent_mobile_no='$parent_mobile_no', 
                        e_post='$e_post', specialization='$specialization', working_sub='$working_subject', 
                        working_status='$working_status', work_experience='$work_experience',reason_for_leave='$reason_for_leave',leave_pdf='$leave_pdf'
                    WHERE common_id='$common_id'";

            if (mysqli_query($conn, $update_commondetails_query)) {
                // Update languagesknown table
                $update_languagesknown_query = "UPDATE languagesknown SET lang_name='$language_known' WHERE common_id='$common_id'";
                mysqli_query($conn, $update_languagesknown_query);

                // Update employeedetails table
                $update_employeedetails_sql = "UPDATE employeedetails SET 
                    date_of_joining='$date_of_joining', date_of_ending='$date_of_ending'
                    WHERE common_id='$common_id'";
                mysqli_query($conn, $update_employeedetails_sql);

                // Update current_addresses table
                $update_current_addresses_sql = "UPDATE current_addresses SET 
                    c_address='$current_address', c_pincode='$current_pincode', c_city='$current_city'
                    WHERE common_id='$common_id'";
                mysqli_query($conn, $update_current_addresses_sql);

                // Update permanent_addresses table
                $update_permanent_addresses_sql = "UPDATE permanent_addresses SET 
                    p_address='$permanent_address', p_pincode='$permanent_pincode', p_city='$permanent_city'
                    WHERE common_id='$common_id'";
                mysqli_query($conn, $update_permanent_addresses_sql);

                // Update documents table
                $update_documents_sql = "UPDATE documents SET 
passport_no='$passport_no', 
place_of_issue='$place_of_issue', 
date_of_issue='$date_of_issue',
valid_till='$valid_till', 
special_endorsement='$special_endorsement',
aadhar_no='$aadhar_no', 
pan_no='$pan_no'
WHERE common_id='$common_id'";
                mysqli_query($conn, $update_documents_sql);

                // Update relations table
                $update_relation_sql = "UPDATE relations SET 
                    name='$parent_name', relationship='$parent_relationship', parent_dob='$parent_dob',
                    occupation='$parent_occupation', department='$parent_department'
                    WHERE common_id='$common_id'";
                mysqli_query($conn, $update_relation_sql);
                $_SESSION["is_edit"] = true;  
                $_SESSION["edit"] = "$fname $mname $lname details edited successfully!";  
                header("location:details_employee.php");  // Redirect to the details page
                exit();
    
            } else {
                // Handle update failure
                echo "Error updating record: " . mysqli_error($conn);
            }
        } else {
            // Handle common_id not found or query error
            echo "Common ID not found or query error.";
        }
    } else {
        // Handle invalid employee_id or missing POST data
        echo "Invalid employee ID or missing POST data.";
    }
} else {
    // Handle case where form was not submitted via POST
    echo "Form submission method not POST.";
}

mysqli_close($conn);
?>

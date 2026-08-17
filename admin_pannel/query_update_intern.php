<?php
session_start();
include('dbconnection.php');

function uploadFile($file, $destinationDir, $filename)
{
    if (isset($file) && $file['error'] == UPLOAD_ERR_OK) {
        $temp_name = $file['tmp_name'];
        $destination = $destinationDir . $filename;
        if (move_uploaded_file($temp_name, $destination)) {
            echo "$filename uploaded successfully.<br>";
            return $filename;
        } else {
            echo "Failed to upload $filename.<br>";
            return "";
        }
    }
    return "";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['intern_id']) && is_numeric($_POST['intern_id'])) {
        $intern_id = intval($_POST['intern_id']);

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
        $work_experience = mysqli_real_escape_string($conn, $_POST["work_experience"]);
        $current_address = mysqli_real_escape_string($conn, $_POST["c_address"]);
        $current_pincode = mysqli_real_escape_string($conn, $_POST["c_pincode"]);
        $current_city = mysqli_real_escape_string($conn, $_POST["c_city"]);
        $permanent_address = mysqli_real_escape_string($conn, $_POST["p_address"]);
        $permanent_pincode = mysqli_real_escape_string($conn, $_POST["p_pincode"]);
        $permanent_city = mysqli_real_escape_string($conn, $_POST["p_city"]);
        $parent_name = mysqli_real_escape_string($conn, $_POST["name"]);
        $parent_relationship = mysqli_real_escape_string($conn, $_POST["relationship"]);
        $parent_dob = mysqli_real_escape_string($conn, $_POST["parent_dob"]);
        $parent_occupation = mysqli_real_escape_string($conn, $_POST["occupation"]);
        $parent_department = mysqli_real_escape_string($conn, $_POST["department"]);
        $passport_no = isset($_POST['passport_no']) ? mysqli_real_escape_string($conn, $_POST['passport_no']) : null;
        $place_of_issue = isset($_POST['place_of_issue']) ? mysqli_real_escape_string($conn, $_POST['place_of_issue']) : null;
        $date_of_issue = isset($_POST['date_of_issue']) ? mysqli_real_escape_string($conn, $_POST['date_of_issue']) : null;
        $valid_till = isset($_POST['valid_till']) ? mysqli_real_escape_string($conn, $_POST['valid_till']) : null;
        $special_endorsement = isset($_POST['special_endorsement']) ? mysqli_real_escape_string($conn, $_POST['special_endorsement']) : null;
        $aadhar_no = mysqli_real_escape_string($conn, $_POST["aadhar_no"]);
        $pan_no = mysqli_real_escape_string($conn, $_POST["pan_no"]);
        $college_name = isset($_POST['college_name']) ? mysqli_real_escape_string($conn, $_POST['college_name']) : null;
        $internship_duration = isset($_POST['internship_duration']) ? mysqli_real_escape_string($conn, $_POST['internship_duration']) : null;
        $semester = isset($_POST['semester']) ? mysqli_real_escape_string($conn, $_POST['semester']) : null;
        $college_mobile_no = isset($_POST['college_mobile_no']) ? mysqli_real_escape_string($conn, $_POST['college_mobile_no']) : null;
        $college_email = isset($_POST['college_email']) ? mysqli_real_escape_string($conn, $_POST['college_email']) : null;
        $working_status = isset($_POST['working_status']) ? mysqli_real_escape_string($conn, $_POST['working_status']) : 'default_value';
        $date_of_joining = mysqli_real_escape_string($conn, $_POST["date_of_joining"]);
        $date_of_ending = mysqli_real_escape_string($conn, $_POST["date_of_ending"]);
        $language_known = implode(',', array_map('mysqli_real_escape_string', array_fill(0, count($_POST['language_known']), $conn), $_POST['language_known']));
        $reason_for_leave=isset($_POST['reason_for_leave']) ? mysqli_real_escape_string($conn, $_POST['reason_for_leave']) : null;
        $leave_pdf_old = mysqli_real_escape_string($conn, $_POST['leave_pdf_old']);
        // $base_dir = __DIR__ . '/../uploads/';
        // $dirs = ['signature', 'images', 'aadhar_cards', 'pan_cards', 'college_permissions', 'resume'];
        // foreach ($dirs as $dir) {
        //     if (!is_dir($base_dir . $dir)) mkdir($base_dir . $dir, 0755, true);
        // }
        // $img = uploadFile($_FILES["img"], $base_dir . 'images/', $fname . '_' . $lname . '_' . $mobile_no . '_img.jpg');
        // $resume = uploadFile($_FILES["resume"], $base_dir . 'resume/', $fname . '_' . $lname . '_' . $mobile_no . '_resume.pdf');
        // $signature = uploadFile($_FILES["signature"], $base_dir . 'signature/', $fname . '_' . $lname . '_' . $mobile_no . '_signature.jpg');
        // $aadhar_card = uploadFile($_FILES["aadhar_card"], $base_dir . 'aadhar_cards/', $fname . '_' . $lname . '_' . $mobile_no . '_aadhar_card.pdf');
        // $pan_card = uploadFile($_FILES["pan_card"], $base_dir . 'pan_cards/', $fname . '_' . $lname . '_' . $mobile_no . '_pan_card.pdf');
        // $college_permission = uploadFile($_FILES["college_permission"], $base_dir . 'college_permissions/', $fname . '_' . $lname . '_' . $mobile_no . '_college_permission.pdf');
        // $college_permission = uploadFile($_FILES["college_permission"], $base_dir . 'college_permissions/', $fname . '_' . $lname . '_' . $mobile_no . '_college_permission.pdf');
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
        } 
        if (isset($_FILES["pan_card"]) && $_FILES["pan_card"]["error"] == UPLOAD_ERR_OK) {
            $pan_card = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . '_pan_card.pdf'; // Construct unique filename
            $pan_card_temp = $_FILES["pan_card"]["tmp_name"];
            if (move_uploaded_file($pan_card_temp, $pan_dir . $pan_card)) {
                echo "PAN card uploaded successfully.";
            } else {
                echo "Failed to upload PAN card.";
            }
        } 
        if (isset($_FILES["college_permission"]) && $_FILES["college_permission"]["error"] == UPLOAD_ERR_OK) {
            $college_permission = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . '_college_permission.pdf'; // Construct unique filename
            $college_permission_temp = $_FILES["college_permission"]["tmp_name"];
            if (move_uploaded_file($college_permission_temp, $permission_dir . $college_permission)) {
                echo "College permission uploaded successfully.";
            } else {
                echo "Failed to upload college permission.";
            }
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
        $query_common_id = "SELECT common_id FROM interdetails WHERE inter_id = '$intern_id'";
        $result_common_id = mysqli_query($conn, $query_common_id);
        if ($result_common_id) {
            $row = mysqli_fetch_assoc($result_common_id);
            $common_id = $row['common_id'];

            if ($common_id) {
                $update_commondetails_query = "
                    UPDATE commondetails SET 
                        email='$email', dob='$dob', place_of_birth='$place_of_birth', gender='$gender', 
                        blood_group='$blood_group', physical_problem='$physical_problem', physical_problem_type='$physical_problem_type', marital_status='$marital_status', fname='$fname', 
                        mname='$mname', lname='$lname', mobile_no='$mobile_no', parent_mobile_no='$parent_mobile_no', 
                        e_post='$e_post', specialization='$specialization', working_sub='$working_subject', 
                        working_status='$working_status', work_experience='$work_experience',reason_for_leave='$reason_for_leave',leave_pdf='$leave_pdf'
                    WHERE common_id='$common_id'";

                if (mysqli_query($conn, $update_commondetails_query)) {
                    $update_languagesknown_query = "UPDATE languagesknown SET lang_name='$language_known' WHERE common_id='$common_id'";
                    mysqli_query($conn, $update_languagesknown_query);

                    $update_employeedetails_sql = "
                                UPDATE interdetails SET 
                                    date_of_joining='$date_of_joining', date_of_ending='$date_of_ending', 
                                    college_name='$college_name', internship_duration='$internship_duration', 
                                    semester='$semester', college_mobile_no='$college_mobile_no', college_email='$college_email' 
                                WHERE common_id='$common_id'";
                    mysqli_query($conn, $update_employeedetails_sql);

                    $update_currentaddress_query = "
                        UPDATE current_addresses SET 
                            c_address='$current_address', c_pincode='$current_pincode', c_city='$current_city' 
                        WHERE common_id='$common_id'";
                    mysqli_query($conn, $update_currentaddress_query);

                    $update_permanentaddress_query = "
                        UPDATE permanent_addresses SET 
                            p_address='$permanent_address', p_pincode='$permanent_pincode', p_city='$permanent_city' 
                        WHERE common_id='$common_id'";
                    mysqli_query($conn, $update_permanentaddress_query);

                    $update_parentdetails_query = "
                        UPDATE relations SET 
                            name='$parent_name', relationship='$parent_relationship', parent_dob='$parent_dob', 
                            occupation='$parent_occupation', department='$parent_department' 
                        WHERE common_id='$common_id'";
                    mysqli_query($conn, $update_parentdetails_query);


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
                    $_SESSION["is_edit"] = true;  
            $_SESSION["edit"] = "$fname $mname $lname details edited successfully!";  
            header("location:details_intern.php");  // Redirect to the details page
            exit();

                } else {
                    echo "Error updating commondetails: " . mysqli_error($conn);
                }
            } else {
                echo "Common ID not found for the intern.";
            }
        } else {
            echo "Error fetching common ID: " . mysqli_error($conn);
        }
    } else {
        echo "Invalid intern ID.";
    }
}

<?php
require("dbconnection.php");
// session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $dob = mysqli_real_escape_string($conn, $_POST["dob"]);
    $place_of_birth = mysqli_real_escape_string($conn, $_POST["place_of_birth"]);
    $gender = mysqli_real_escape_string($conn, $_POST["gender"]);
    $blood_group = mysqli_real_escape_string($conn, $_POST["blood_group"]);
    $physical_problem = isset($_POST['physical_problem']) ? mysqli_real_escape_string($conn, $_POST['physical_problem']) : 'no';
    $physical_problem_type = isset($_POST['physical_problem_type']) ? mysqli_real_escape_string($conn, $_POST['physical_problem_type']) : NULL;
    $marital_status = mysqli_real_escape_string($conn, $_POST["married"]);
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
    $current_address = mysqli_real_escape_string($conn, $_POST["current_address"]);
    $current_pincode = mysqli_real_escape_string($conn, $_POST["current_pincode"]);
    $current_city = mysqli_real_escape_string($conn, $_POST["current_city"]);
    //permanent address
    $permanent_address = mysqli_real_escape_string($conn, $_POST["permanent_address"]);
    $permanent_pincode = mysqli_real_escape_string($conn, $_POST["permanent_pincode"]);
    $permanent_city = mysqli_real_escape_string($conn, $_POST["permanent_city"]);
    //realation details
    $parent_name = mysqli_real_escape_string($conn, $_POST["parent_name"]);
    $parent_relationship = mysqli_real_escape_string($conn, $_POST["parent_relationship"]);
    $parent_dob = mysqli_real_escape_string($conn, $_POST["parent_dob"]);
    $parent_occupation = mysqli_real_escape_string($conn, $_POST["parent_occupation"]);
    $parent_department = mysqli_real_escape_string($conn, $_POST["parent_department"]);
    // passport details
    if (isset($_POST['no_passport'])) {
        $passport_no = $place_of_issue = $date_of_issue = $valid_till = $special_endorsement = NULL;
    } else {
        $passport_no = isset($_POST['passport_no']) ? mysqli_real_escape_string($conn, $_POST['passport_no']) : NULL;
        $place_of_issue = isset($_POST['place_of_issue']) ? mysqli_real_escape_string($conn, $_POST['place_of_issue']) : NULL;
        $date_of_issue = isset($_POST['date_of_issue']) ? mysqli_real_escape_string($conn, $_POST['date_of_issue']) : NULL;
        $valid_till = isset($_POST['valid_till']) ? mysqli_real_escape_string($conn, $_POST['valid_till']) : NULL;
        $special_endorsement = isset($_POST['special_endorsement']) ? mysqli_real_escape_string($conn, $_POST['special_endorsement']) : NULL;
    }
    //documents 
    $aadhar_no = mysqli_real_escape_string($conn, $_POST["aadhar_no"]);
    $pan_no = mysqli_real_escape_string($conn, $_POST["pan_no"]);
    //college details for intern
    $college_name = isset($_POST['college_name']) ? mysqli_real_escape_string($conn, $_POST['college_name']) : NULL;
    $internship_duration = isset($_POST['internship_duration']) ? mysqli_real_escape_string($conn, $_POST['internship_duration']) : NULL;
    $semester = isset($_POST['semester']) ? mysqli_real_escape_string($conn, $_POST['semester']) : NULL;
    $college_mobile_no = isset($_POST['college_mobile_no']) ? mysqli_real_escape_string($conn, $_POST['college_mobile_no']) : NULL;
    $college_email = isset($_POST['college_email']) ? mysqli_real_escape_string($conn, $_POST['college_email']) : NULL;

    if (isset($_POST['working_status'])) {
        $working_status = mysqli_real_escape_string($conn, $_POST['working_status']);
    } else {
        // handle the case where working_status is not set
        $working_status = 'default_value'; // set a default value or handle the error
    }
    $date_of_joining = mysqli_real_escape_string($conn, $_POST["date_of_joining"]);
    $date_of_ending =isset($_POST['date_of_ending']) ? mysqli_real_escape_string($conn, $_POST["date_of_ending"]) : NULL;
    // $college_permission = mysqli_real_escape_string($conn, $_POST["college_permission"]);
    $language_known = implode(',', array_map('mysqli_real_escape_string', array_fill(0, count($_POST['language_known']), $conn), $_POST['language_known']));
    // define base directory for uploads within loginsystem
    $base_dir = __dir__ . '/../admin_pannel/loginsystem/uploads/';

    // define subdirectories for different file types
    $signature_dir = $base_dir . 'signature/';
    $image_dir = $base_dir . 'images/';
    $aadhar_dir = $base_dir . 'aadhar_cards/';
    $pan_dir = $base_dir . 'pan_cards/';
    $permission_dir = $base_dir . 'college_permissions/';
    $resume_dir = $base_dir . 'resume/';

    // ensure the directories exist (create them if they don't)
    if (!is_dir($image_dir)) mkdir($image_dir, 0755, true);
    if (!is_dir($aadhar_dir)) mkdir($aadhar_dir, 0755, true);
    if (!is_dir($pan_dir)) mkdir($pan_dir, 0755, true);
    if (!is_dir($permission_dir)) mkdir($permission_dir, 0755, true);
    if (!is_dir($signature_dir)) mkdir($signature_dir, 0755, true);
    if (!is_dir($resume_dir)) mkdir($resume_dir, 0755, true);

    // escape and fetch mobile number
    $mobile_no = mysqli_real_escape_string($conn, $_POST["mobile_no"]);

    // file upload handling
    if (isset($_FILES["img"]) && $_FILES["img"]["error"] == UPLOAD_ERR_OK) {
        $img = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . '_img.jpg'; // construct unique filename
        $img_temp = $_FILES["img"]["tmp_name"];
        if (move_uploaded_file($img_temp, $image_dir . $img)) {
            echo "image uploaded successfully.";
        } else {
            echo "failed to upload image.";
        }
    } else {
        // handle file upload error for img field
        $img = "";
    }
    if (isset($_FILES["resume"]) && $_FILES["resume"]["error"] == UPLOAD_ERR_OK) {
        $resume = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . 'resume.pdf'; // construct unique filename
        $resume_temp = $_FILES["resume"]["tmp_name"];
        if (move_uploaded_file($resume_temp, $resume_dir . $resume)) {
            echo "resume uploaded successfully.";
        } else {
            echo "failed to upload resume.";
        }
    } else {
        // handle file upload error for college_permission field
        $resume = "";
    }
    if (isset($_FILES["signature"]) && $_FILES["signature"]["error"] == UPLOAD_ERR_OK) {
        $signature = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . '_signature.jpg'; // construct unique filename
        $signature_temp = $_FILES["signature"]["tmp_name"];
        if (move_uploaded_file($signature_temp, $signature_dir . $signature)) {
            echo "signature uploaded successfully.";
        } else {
            echo "failed to upload signature.";
        }
    } else {
        // handle file upload error for img field
        $signature = "";
    }

    if (isset($_FILES["aadhar_card"]) && $_FILES["aadhar_card"]["error"] == UPLOAD_ERR_OK) {
        $aadhar_card = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . '_aadhar_card.pdf'; // construct unique filename
        $aadhar_card_temp = $_FILES["aadhar_card"]["tmp_name"];
        if (move_uploaded_file($aadhar_card_temp, $aadhar_dir . $aadhar_card)) {
            echo "aadhar card uploaded successfully.";
        } else {
            echo "failed to upload aadhar card.";
        }
    } else {
        // handle file upload error for aadhar_card field
        $aadhar_card = "";
    }

    if (isset($_FILES["pan_card"]) && $_FILES["pan_card"]["error"] == UPLOAD_ERR_OK) {
        $pan_card = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . '_pan_card.pdf'; // construct unique filename
        $pan_card_temp = $_FILES["pan_card"]["tmp_name"];
        if (move_uploaded_file($pan_card_temp, $pan_dir . $pan_card)) {
            echo "pan card uploaded successfully.";
        } else {
            echo "failed to upload pan card.";
        }
    } else {
        // handle file upload error for pan_card field
        $pan_card = "";
    }

    if (isset($_FILES["college_permission"]) && $_FILES["college_permission"]["error"] == UPLOAD_ERR_OK) {
        $college_permission = $_POST['fname'] . '_' . $_POST['lname'] . '_' . $mobile_no . '_college_permission.pdf'; // construct unique filename
        $college_permission_temp = $_FILES["college_permission"]["tmp_name"];
        if (move_uploaded_file($college_permission_temp, $permission_dir . $college_permission)) {
            echo "college permission uploaded successfully.";
        } else {
            echo "failed to upload college permission.";
        }
    } else {
        // handle file upload error for college_permission field
        $college_permission = "";
    }
    



    // insert into commondetails
    $insert_commondetails_query = "insert into commondetails(email, dob, place_of_birth, gender, blood_group, physical_problem, physical_problem_type ,marital_status, fname, mname, lname, mobile_no, parent_mobile_no, e_post, specialization, working_sub,working_status,work_experience) 
                                   values ('$email', '$dob', '$place_of_birth', '$gender', '$blood_group', '$physical_problem', '$physical_problem_type', '$marital_status', '$fname', '$mname', '$lname', '$mobile_no', '$parent_mobile_no', '$e_post', '$specialization', '$working_subject','$working_status','$work_experience')";

    if (mysqli_query($conn, $insert_commondetails_query)) {
        $common_id = mysqli_insert_id($conn);

        // insert languages known
        $insert_languagesknown_query = "insert into languagesknown(lang_name, common_id) values ('$language_known', '$common_id')";
        mysqli_query($conn, $insert_languagesknown_query);

        // insert based on e_post
        switch ($e_post) {
            case 'employee':
                $insert_employeedetails_sql = "insert into employeedetails(common_id,date_of_joining,date_of_ending) values ('$common_id','$date_of_joining','$date_of_ending')";
                break;
            case 'intern':
                $insert_employeedetails_sql = "insert into interdetails(common_id,date_of_joining,date_of_ending,college_permission,college_name,internship_duration,semester,college_mobile_no,college_email) values ('$common_id','$date_of_joining','$date_of_ending','$college_permission','$college_name','$internship_duration','$semester','$college_mobile_no','$college_email')";
                break;
            default:
                $insert_employeedetails_sql = "insert into admindetails(common_id,date_of_joining,date_of_ending) values ('$common_id','$date_of_joining','$date_of_ending')";
                break;
        }

        mysqli_query($conn, $insert_employeedetails_sql);

        // insert addresses
        $insert_current_addresses_sql = "insert into current_addresses(common_id, c_address, c_pincode, c_city) values ('$common_id', '$current_address', '$current_pincode', '$current_city')";
        mysqli_query($conn, $insert_current_addresses_sql);

        $insert_permanent_addresses_sql = "insert into permanent_addresses(common_id, p_address, p_pincode, p_city) values ('$common_id', '$permanent_address', '$permanent_pincode', '$permanent_city')";
        mysqli_query($conn, $insert_permanent_addresses_sql);

        // insert documents
        $insert_documents_sql = "insert into documents(common_id, passport_no, place_of_issue, date_of_issue, valid_till, special_endorsement, img, aadhar_no, aadhar_card, pan_no, pan_card,signature,resume) 
                                 values ('$common_id', '$passport_no', '$place_of_issue', '$date_of_issue', '$valid_till', '$special_endorsement', '$img', '$aadhar_no', '$aadhar_card', '$pan_no', '$pan_card','$signature','$resume')";
        mysqli_query($conn, $insert_documents_sql);

        // insert relations
        $insert_relation_sql = "insert into relations(common_id, name, relationship, parent_dob, occupation, department) values ('$common_id', '$parent_name', '$parent_relationship', '$parent_dob', '$parent_occupation', '$parent_department')";
        mysqli_query($conn, $insert_relation_sql);

        if (!empty($_POST["language_known"])) {
            $languages_known = $_POST["language_known"]; 

            $languages_known_str = implode(',', $languages_known);
            $sql = "INSERT INTO languagesknown (lang_name, common_id) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $languages_known_str, $common_id);
            if ($stmt->execute()) {
                echo "Record inserted successfully.";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
        header("Location: thank_you_page.php?fname=$fname&lname=$lname&email=$email");
    } else {
        echo "error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

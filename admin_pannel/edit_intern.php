<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["username"])) {
    header('location:admin_login.php');
}
?>

<?php
include('dbconnection.php');

if (isset($_GET['intern_id']) && is_numeric($_GET['intern_id'])) {
    $intern_id = intval($_GET['intern_id']);
    $_SESSION['intern_id'] = $intern_id;

    $sql = "SELECT 
                it.*, 
                cd.*, 
                ca.*, 
                d.*, 
                pa.*, 
                lg.*, 
                re.*
            FROM 
                interdetails it
                LEFT JOIN commondetails cd ON it.common_id = cd.common_id
                LEFT JOIN current_addresses ca ON cd.common_id = ca.common_id
                LEFT JOIN documents d ON cd.common_id = d.common_id
                LEFT JOIN permanent_addresses pa ON cd.common_id = pa.common_id
                LEFT JOIN languagesknown lg ON cd.common_id = lg.common_id
                LEFT JOIN relations re ON cd.common_id = re.common_id
            WHERE 
                it.inter_id = $intern_id";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);


        // Fetch and sanitize details
        $email = htmlspecialchars($row["email"]);
        $dob = htmlspecialchars($row["dob"]);
        $place_of_birth = htmlspecialchars($row["place_of_birth"]);
        $gender = htmlspecialchars($row["gender"]);
        $physical_problem = htmlspecialchars($row['physical_problem']);
        $physical_problem_type = htmlspecialchars($row['physical_problem_type']);
        $blood_group_db = htmlspecialchars($row["blood_group"]);
        $marital_status = htmlspecialchars($row["marital_status"]);
        $fname = htmlspecialchars($row["fname"]);
        $mname = htmlspecialchars($row["mname"]);
        $lname = htmlspecialchars($row["lname"]);
        $working_status = htmlspecialchars($row["working_status"]);
        
        $mobile_no = htmlspecialchars($row["mobile_no"]);
        $parent_mobile_no = htmlspecialchars($row["parent_mobile_no"]);
        $e_post = htmlspecialchars($row["e_post"]);
        $specialization = htmlspecialchars($row["specialization"]);
        $working_subject = htmlspecialchars($row["working_sub"]);
        $c_address = htmlspecialchars($row["c_address"]);
        $c_pincode = htmlspecialchars($row["c_pincode"]);
        $c_city = htmlspecialchars($row["c_city"]);
        $p_address = htmlspecialchars($row["p_address"]);
        $p_pincode = htmlspecialchars($row["p_pincode"]);
        $p_city = htmlspecialchars($row["p_city"]);
        $name = htmlspecialchars($row["name"]);
        $relationship = htmlspecialchars($row["relationship"]);
        $parent_dob = htmlspecialchars($row["parent_dob"]);
        $occupation = htmlspecialchars($row["occupation"]);
        $department = htmlspecialchars($row["department"]);
        $passport_no = htmlspecialchars($row["passport_no"]);
        $place_of_issue = htmlspecialchars($row["place_of_issue"]);
        $date_of_issue = htmlspecialchars($row["date_of_issue"]);
        $valid_till = htmlspecialchars($row["valid_till"]);
        $special_endorsement = htmlspecialchars($row["special_endorsement"]);
        $aadhar_no = htmlspecialchars($row["aadhar_no"]);
        $pan_no = htmlspecialchars($row["pan_no"]);
        $work_experience = htmlspecialchars($row["work_experience"]);
        $date_of_joining = htmlspecialchars($row["date_of_joining"]);
        $date_of_ending = htmlspecialchars($row["date_of_ending"]);

        if ($row['reason_for_leave']) {
            $reason_for_leave = htmlspecialchars($row['reason_for_leave']);
        }
        if ($row['leave_pdf']) {
            $document_leave_pdf = '/loginsystem/uploads/leave_pdf/' . htmlspecialchars($row['leave_pdf']);
        }

        $college_name = htmlspecialchars($row["college_name"]);
        $college_email = htmlspecialchars($row["college_email"]);
        $college_mobile_no = htmlspecialchars($row["college_mobile_no"]);
        $internship_duration = htmlspecialchars($row["internship_duration"]);
        $semester = htmlspecialchars($row["semester"]);


        $document_leave_pdf = '/loginsystem/uploads/leave_pdf/' . htmlspecialchars($row['leave_pdf']);
        $image_path = htmlspecialchars($row["img"]);

        $languages_known = htmlspecialchars($row['lang_name']);
        $languages_known = explode(',', $languages_known);
    } else {
        die('Intern not found.');
    }
} else {
    die('Invalid intern ID11.');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Internship Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container-fluid mt-5">
        <h2 class="text-center">Edit Internship Form</h2>
        <form action="query_update_intern.php" name="form" method="POST" onsubmit="return validate()" enctype="multipart/form-data">
            <input type="hidden" name="intern_id" value="<?php echo $_SESSION['intern_id']; ?>" />
            <div class="form-group">
                <div class="bg-info text-light text-center p-2 h4"> Post and status</div>
                <div class="form-row">
                    <div class="form-group col-md-6">

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="e_post" id="intern" checked value="intern" <?php if ($e_post === 'intern') echo 'checked'; ?>>
                            <label class="form-check-label" for="intern">Intern</label>
                        </div>

                    </div>
                    <div class="form-group col-md-6">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="working_status" id="active" value="active" <?php if ($working_status === 'active') echo 'checked'; ?>>
                            <label class="form-check-label" for="active">Working</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="working_status" id="not_active" value="not_active" <?php if ($working_status === 'not_active') echo 'checked'; ?>>
                            <label class="form-check-label" for="not_active">Not Working</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-info text-light text-center p-2 h4">Personal Details</div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="fname">First Name</label>
                    <input type="text" class="form-control" id="fname" name="fname" value="<?php echo isset($fname) ? htmlspecialchars($fname) : ''; ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="mname">Middle Name</label>
                    <input type="text" class="form-control" id="mname" name="mname" value="<?php echo isset($mname) ? htmlspecialchars($mname) : ''; ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="lname">Last Name</label>
                    <input type="text" class="form-control" id="lname" name="lname" value="<?php echo isset($lname) ? htmlspecialchars($lname) : ''; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="email">Email</label>
                    <input type="text" class="form-control" id="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="dob">Date Of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob" value="<?php echo isset($dob) ? htmlspecialchars($dob) : ''; ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="place_of_birth">Place Of Birth</label>
                    <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" value="<?php echo isset($place_of_birth) ? htmlspecialchars($place_of_birth) : ''; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="gender">Gender</label>
                    <select id="gender" class="form-control" name="gender" required>
                        <option value="male" <?php if ($gender === 'male') echo 'selected'; ?>>Male</option>
                        <option value="female" <?php if ($gender === 'female') echo 'selected'; ?>>Female</option>
                        <option value="other" <?php if ($gender === 'other') echo 'selected'; ?>>Other</option>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label for="mobile_no">Mobile Number</label>
                    <input type="tel" class="form-control" id="mobile_no" name="mobile_no" value="<?php echo isset($mobile_no) ? htmlspecialchars($mobile_no) : ''; ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="parent_mobile_no">Parents Mobile Number</label>
                    <input type="tel" class="form-control" id="parent_mobile_no" name="parent_mobile_no" value="<?php echo isset($parent_mobile_no) ? htmlspecialchars($mobile_no) : ''; ?>" required>
                </div>
                </div>
            <div class="form-row">

    <div class="form-group col-md-4">
        <div class="row">
        <div class="col-md-12"><label class="starlabel">Do you have any physical problems?</label>
        
        <!-- Radio buttons for Yes and No -->
        <div class="form-check form-check-inline me-2">
            <input class="form-check-input" type="radio" id="physical_problem_yes" name="physical_problem" value="yes" 
                <?php echo (isset($physical_problem) && $physical_problem == 'yes') ? 'checked' : ''; ?>>
            <label for="physical_problem_yes" class="form-check-label">Yes</label>
        </div>
        <div class="form-check form-check-inline me-2">
            <input class="form-check-input" type="radio" id="physical_problem_no" name="physical_problem" value="no"
                <?php echo (isset($physical_problem) && $physical_problem == 'no') ? 'checked' : ''; ?>>
            <label for="physical_problem_no" class="form-check-label">No</label>
        </div></div>
    
    
    <!-- Input for specifying the physical problem, initially hidden -->
    <div class="col-md-12">
        <div class="form-group" id="physical_problem_details" 
            style="display: <?php echo (isset($physical_problem) && $physical_problem == 'yes') ? 'block' : 'none'; ?>;">
            <label for="physical_problem_type" class="mr-2 form-label mt-1">Specify:</label>
            <input type="text" class="form-control d-inline-block w-75" id="physical_problem_type" name="physical_problem_type" 
                value="<?php echo isset($physical_problem_type) ? htmlspecialchars($physical_problem_type) : ''; ?>" 
                placeholder="Please specify your physical problem">
        </div>
    </div>
</div>
    </div>


                
                <div class="form-group col-md-4 star">
                    <label class="starlabel" for="blood_group">Blood Group</label>
                    <select class="form-control" id="blood_group" name="blood_group" required>
                        <option value="" disabled>Select your blood group</option>
                        <option value="A+" <?php if ($blood_group_db === 'A+') echo 'selected'; ?>>A+</option>
                        <option value="A-" <?php if ($blood_group_db === 'A-') echo 'selected'; ?>>A-</option>
                        <option value="B+" <?php if ($blood_group_db === 'B+') echo 'selected'; ?>>B+</option>
                        <option value="B-" <?php if ($blood_group_db === 'B-') echo 'selected'; ?>>B-</option>
                        <option value="O+" <?php if ($blood_group_db === 'O+') echo 'selected'; ?>>O+</option>
                        <option value="O-" <?php if ($blood_group_db === 'O-') echo 'selected'; ?>>O-</option>
                        <option value="AB+" <?php if ($blood_group_db === 'AB+') echo 'selected'; ?>>AB+</option>
                        <option value="AB-" <?php if ($blood_group_db === 'AB-') echo 'selected'; ?>>AB-</option>
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label for="language_known">Languages Known</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="language_known[]" id="gujarati" value="gujarati" <?php if (in_array('gujarati', $languages_known)) echo 'checked'; ?>>
                            <label class="form-check-label" for="gujarati">Gujarati</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="language_known[]" id="hindi" value="hindi" <?php if (in_array('hindi', $languages_known)) echo 'checked'; ?>>
                            <label class="form-check-label" for="hindi">Hindi</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="language_known[]" id="english" value="english" <?php if (in_array('english', $languages_known)) echo 'checked'; ?>>
                            <label class="form-check-label" for="english">English</label>
                        </div>
                    </div>
                </div>
                </div>
         
            <div class="bg-info text-light text-center p-2 h4">Skills</div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="specialization">Specialization</label>
                    <input type="text" class="form-control" id="specialization" name="specialization" value="<?php echo isset($specialization) ? htmlspecialchars($specialization) : ''; ?>" required>
                    <span>Multiple specializations are possible or NULL value can be entered</span>
                </div>
                <div class="form-group col-md-6">
                    <label for="working_subject">Department</label>
                    <input type="text" class="form-control" id="working_subject" name="working_subject" value="<?php echo isset($working_subject) ? htmlspecialchars($working_subject) : ''; ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="date_of_joining">Date Of Joining</label>
                    <input type="date" class="form-control" id="date_of_joining" name="date_of_joining" value="<?php echo isset($date_of_joining) ? htmlspecialchars($date_of_joining) : ''; ?>" require>
                </div>
                <div class="form-group col-md-6">
                    <label for="date_of_ending">Ending Date</label>
                    <input type="date" class="form-control" id="date_of_ending" name="date_of_ending" value="<?php echo isset($date_of_ending) ? htmlspecialchars($date_of_ending) : ''; ?>">
                    <span>if you are intern then must filled ending date</span>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="work_experience">Work Experience</label>
                    <select id="work_experience" class="form-control" name="work_experience" required>
                        <option value="none" <?php if ($work_experience === 'none') echo 'selected'; ?>>none</option>
                        <option value="less than 6 month" <?php if ($work_experience === 'less than 6 month') echo 'selected'; ?>>less than 6 month</option>
                        <option value="between 6 month to 1 year" <?php if ($work_experience === 'between 6 month to 1 year') echo 'selected'; ?>>between 6 month to 1 year</option>
                        <option value="between 1 to 3 year" <?php if ($work_experience === 'between 1 to 3 year') echo 'selected'; ?>>between 1 to 3 year</option>
                        <option value="between 3 to 5 year" <?php if ($work_experience === 'between 3 to 5 year') echo 'selected'; ?>>between 3 to 5 year</option>
                        <option value="more than 5 year " <?php if ($work_experience === 'more than 5 year') echo 'selected'; ?>>more than 5 year </option>
                    </select>
                </div>
            </div>

            <div class="bg-info text-light text-center p-2 h4">College Details</div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="college_name">College Name</label>
                    <input type="text" class="form-control" id="college_name" name="college_name" value="<?php echo isset($college_name) ? htmlspecialchars($college_name) : ''; ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="internship_duration">Internship Duration</label>
                    <select class="form-control" id="internship_duration" name="internship_duration" required>
                        <option value="15 days" <?php echo (isset($internship_duration) && $internship_duration === '15 days') ? 'selected' : ''; ?>>15 days</option>
                        <option value="1 Month" <?php echo (isset($internship_duration) && $internship_duration === '1 Month') ? 'selected' : ''; ?>>1 Month</option>
                        <option value="2 Months" <?php echo (isset($internship_duration) && $internship_duration === '2 Months') ? 'selected' : ''; ?>>2 Months</option>
                        <option value="3 Months" <?php echo (isset($internship_duration) && $internship_duration === '3 Months') ? 'selected' : ''; ?>>3 Months</option>
                        <option value="4 Months" <?php echo (isset($internship_duration) && $internship_duration === '4 Months') ? 'selected' : ''; ?>>4 Months</option>
                        <option value="5 Months" <?php echo (isset($internship_duration) && $internship_duration === '5 Months') ? 'selected' : ''; ?>>5 Months</option>
                        <option value="6 Months" <?php echo (isset($internship_duration) && $internship_duration === '6 Months') ? 'selected' : ''; ?>>6 Months</option>
                        <option value="1 Year" <?php echo (isset($internship_duration) && $internship_duration === '1 Year') ? 'selected' : ''; ?>>1 Year</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="college_email">College Email</label>
                    <input type="email" class="form-control" id="college_email" name="college_email" value="<?php echo isset($college_email) ? htmlspecialchars($college_email) : ''; ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="college_mobile_no">Collge Mobile Number</label>
                    <input type="tel" class="form-control" id="college_mobile_no" name="college_mobile_no" value="<?php echo isset($college_mobile_no) ? htmlspecialchars($college_mobile_no) : ''; ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="semester">Semester</label>
                    <select class="form-control" id="semester" name="semester" required>
                        <option value="" disabled>Select your semester</option>
                        <option value="1" <?php echo isset($semester) && $semester == '1' ? 'selected' : ''; ?>>1</option>
                        <option value="2" <?php echo isset($semester) && $semester == '2' ? 'selected' : ''; ?>>2</option>
                        <option value="3" <?php echo isset($semester) && $semester == '3' ? 'selected' : ''; ?>>3</option>
                        <option value="4" <?php echo isset($semester) && $semester == '4' ? 'selected' : ''; ?>>4</option>
                        <option value="5" <?php echo isset($semester) && $semester == '5' ? 'selected' : ''; ?>>5</option>
                        <option value="6" <?php echo isset($semester) && $semester == '6' ? 'selected' : ''; ?>>6</option>
                        <option value="7" <?php echo isset($semester) && $semester == '7' ? 'selected' : ''; ?>>7</option>
                        <option value="8" <?php echo isset($semester) && $semester == '8' ? 'selected' : ''; ?>>8</option>
                    </select>
                </div>

            </div>
            <div class="bg-info text-light text-center p-2 h4">Address Details</div>

            <div class="form-group">
                <label for="c_address">Present Address</label>
                <textarea class="form-control" id="c_address" name="c_address" rows="3" required><?php echo isset($c_address) ? htmlspecialchars($c_address) : ''; ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="c_pincode">Present Pincode</label>
                    <input type="text" class="form-control" id="c_pincode" name="c_pincode" value="<?php echo isset($c_pincode) ? htmlspecialchars($c_pincode) : ''; ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="c_city">City</label>
                    <input type="text" class="form-control" id="c_city" name="c_city" value="<?php echo isset($c_city) ? htmlspecialchars($c_city) : ''; ?>" required>
                </div>
            </div>

            <hr>

            <div class="form-group">
                <label for="p_address">Permanent Address</label>
                <textarea class="form-control" id="p_address" name="p_address" rows="3" required><?php echo isset($p_address) ? htmlspecialchars($p_address) : ''; ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="p_pincode">Permanent Pincode</label>
                    <input type="text" class="form-control" id="p_pincode" name="p_pincode" value="<?php echo isset($p_pincode) ? htmlspecialchars($p_pincode) : ''; ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="p_city">Permanent City</label>
                    <input type="text" class="form-control" id="p_city" name="p_city" value="<?php echo isset($p_city) ? htmlspecialchars($p_city) : ''; ?>" required>
                </div>
            </div>

            <div class="bg-info text-light text-center p-2 h4">Family Details</div>
            <div class="form-group">
                <label>Marital Status</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="marital_status" id="marital_status_yes" value="yes" <?php if ($marital_status === 'yes') echo 'checked'; ?> required>
                    <label class="form-check-label" for="marital_status_yes">married</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="marital_status" id="marital_status_no" value="no" <?php if ($marital_status === 'no') echo 'checked'; ?>>
                    <label class="form-check-label" for="marital_status_no">Not married</label>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="name">Parent Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="relationship">Relationship</label>
                    <input type="text" class="form-control" id="relationship" name="relationship" value="<?php echo isset($relationship) ? htmlspecialchars($relationship) : ''; ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="parent_dob">Parent Date Of Birth</label>
                    <input type="date" class="form-control" id="parent_dob" name="parent_dob" value="<?php echo isset($parent_dob) ? htmlspecialchars($parent_dob) : ''; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="occupation">Parent Occupation</label>
                    <input type="text" class="form-control" id="occupation" name="occupation" value="<?php echo isset($occupation) ? htmlspecialchars($occupation) : ''; ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="department">Parent Department</label>
                    <input type="text" class="form-control" id="department" name="department" value="<?php echo isset($department) ? htmlspecialchars($department) : ''; ?>" required>
                </div>
            </div>

            <div class="bg-info text-light text-center p-2 h4">Passport Details</div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="passport_no">Passport Number</label>
                    <input type="text" class="form-control" id="passport_no" name="passport_no" value="<?php echo isset($passport_no) ? htmlspecialchars($passport_no) : ''; ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="place_of_issue">Place of Issue</label>
                    <input type="text" class="form-control" id="place_of_issue" name="place_of_issue" value="<?php echo isset($place_of_issue) ? htmlspecialchars($place_of_issue) : ''; ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="date_of_issue">Date of Issue</label>
                    <input type="date" class="form-control" id="date_of_issue" name="date_of_issue" value="<?php echo isset($date_of_issue) ? htmlspecialchars($date_of_issue) : ''; ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="valid_till">Valid Till</label>
                    <input type="date" class="form-control" id="valid_till" name="valid_till" value="<?php echo isset($valid_till) ? htmlspecialchars($valid_till) : ''; ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="special_endorsement">Special Endorsements</label>
                <textarea class="form-control" id="special_endorsement" name="special_endorsement" rows="3"><?php echo isset($special_endorsement) ? htmlspecialchars($special_endorsement) : ''; ?></textarea>
            </div>

            <div class="bg-info text-light text-center p-2 h4">Documents</div>
            <!-- <div class="form-row"> -->
            <!-- <div class="form-group col-md-4">
                    <label for="img">Upload Your Image</label>
                    <input type="file" class="form-control-file" id="img" name="img" accept="image/*" capture="camera">
                </div> -->
            <!-- <div class="form-group col-md-4">
                    <label for="aadhar_card">Upload Aadhaar Card</label>
                    <input type="file" class="form-control-file" id="aadhar_card" name="aadhar_card" accept=".pdf">
                </div> -->
            <!-- <div class="form-group col-md-4">
                    <label for="pan_card">Upload PAN Card</label>
                    <input type="file" class="form-control-file" id="pan_card" name="pan_card" accept=".pdf">
                </div> -->
            <!-- </div> -->

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="aadhar_no">Aadhaar Number</label>
                    <input type="text" class="form-control" id="aadhar_no" name="aadhar_no" value="<?php echo isset($aadhar_no) ? htmlspecialchars($aadhar_no) : ''; ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="pan_no">PAN Number</label>
                    <input type="text" class="form-control" id="pan_no" name="pan_no" value="<?php echo isset($pan_no) ? htmlspecialchars($pan_no) : ''; ?>" required>
                </div>
                <!-- <div class="form-group col-md-4">
                    <label for="college_permission">Permission Letter from College</label>
                    <input type="file" class="form-control-file" id="college_permission" name="college_permission" accept=".pdf">
                </div> -->
            </div>
            <!-- Additional fields can be added here -->
            <!-- <input type="hidden" name="intern_id" value=<?php $_SESSION['intern_id']; ?>> -->



            <div class="bg-info text-light text-center p-2 h4">Leave Information</div>
            <div class="form-group">
                <label for="reason_for_leave">Reason For Leave</label>
                <textarea class="form-control" id="reason_for_leave" name="reason_for_leave" rows="3"><?php echo isset($reason_for_leave) ? htmlspecialchars($reason_for_leave) : ''; ?></textarea>
            </div>
            <div class="form-group col-md-6">
                <label for="leave_pdf">Leave PDF</label>
                <input type="file" class="form-control-file" id="leave_pdf" name="leave_pdf" accept=".pdf">
                <input type="hidden" class="form-control-file" id="leave_pdf_old" name="leave_pdf_old" value="<?php echo $row['leave_pdf'] ?>">
                <?php if ($row['leave_pdf']) : ?>
                    <p>
                        <a href="<?php echo $document_leave_pdf; ?>" target="_blank">View leave_pdf</a>
                    </p>
                <?php endif; ?>

            </div>
            <div class="form-actions text-center">
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
    // Get the radio buttons and the input field
    const physicalProblemYes = document.getElementById('physical_problem_yes');
    const physicalProblemNo = document.getElementById('physical_problem_no');
    const physicalProblemDetails = document.getElementById('physical_problem_details');
    const physicalProblemType = document.getElementById('physical_problem_type');
    
    // Function to handle the visibility of the physical problem details
    function handlePhysicalProblemChange() {
        if (physicalProblemYes.checked) {
            physicalProblemDetails.style.display = 'block';  // Show input field
        } else {
            physicalProblemDetails.style.display = 'none';  // Hide input field
            physicalProblemType.value = '';  // Clear the input field if "No" is selected
        }
    }
    
    // Event listeners for both radio buttons
    physicalProblemYes.addEventListener('change', handlePhysicalProblemChange);
    physicalProblemNo.addEventListener('change', handlePhysicalProblemChange);

    // Initialize on page load based on the current selection
    handlePhysicalProblemChange();
});

    </script>
            
    <script src="edit.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
<html>
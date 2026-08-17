<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <!-- bootstrap css -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container-fluid mt-5">
        <h2 class="text-center"> Registration Form</h2>
        <form action="insert_data.php" name="form" method="POST" onsubmit="return validate()" enctype="multipart/form-data">
            <div class="form-group">
                <div class="bg-info text-light text-center p-2 h4"> Post And Status</div>
                <div class="form-row">
                    <div class="form-group col-md-6 ">
                        <label class="starlabel">Working Post</label>
                        <div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" name="e_post" id="employee" value="employee" checked>
                                <label class="form-check-label" for="employee"> Employee</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" name="e_post" id="intern" value="intern">
                                <label class="form-check-label" for="intern"> Intern</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-md-6 ">
                        <label class="starlabel">Working Status</label>
                        <div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" name="working_status" id="active" value="active" checked>
                                <label class="form-check-label" for="active"> Working</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-info text-light text-center p-2 h4 "> Personal Details</div>
            <div class="form-row">
                <div class="form-group col-md-4 ">
                    <label for="fname" class="starlabel"> First Name</label>
                    <input type="text" class="form-control" id="fname" name="fname" required>
                </div>
                <div class="form-group col-md-4 ">
                    <label for="mname" class="starlabel"> Middle Name</label>
                    <input type="text" class="form-control" id="mname" name="mname" required>
                </div>
                <div class="form-group col-md-4 ">
                    <label for="lname" class="starlabel"> Last Name</label>
                    <input type="text" class="form-control" id="lname" name="lname" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4 ">
                    <label for="email" class="starlabel"> Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group col-md-4 ">
                    <label for="dob" class="starlabel"> Date Of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob" required>
                </div>
                <div class="form-group col-md-4 ">
                    <label for="place_of_birth" class="starlabel"> Place Of Birth</label>
                    <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4 ">
                    <label for="gender" class="starlabel"> Gender</label>
                    <select id="gender" class="form-control" name="gender" required>
                        <option value="male"> Male</option>
                        <option value="female"> Female</option>
                        <option value="other"> Other</option>
                    </select>
                </div>
                <div class="form-group col-md-4 ">
                    <label for="mobile_no" class="starlabel"> Mobile Number</label>
                    <input type="tel" class="form-control" id="mobile_no" name="mobile_no" required>
                </div>
                <div class="form-group col-md-4 ">
                    <label for="parent_mobile_no" class="starlabel"> Parents Mobile Number</label>
                    <input type="tel" class="form-control" id="parent_mobile_no" name="parent_mobile_no" required>
                </div>
                </div>
                 <div class="form-row">
               <div class="form-group col-md-4">
    <div class="row">
        <div class="col-md-12">
            <label class="starlabel">Do you have any physical problems?</label>

            <!-- Radio buttons for Yes and No -->
            <div class="form-check form-check-inline me-2">
                <input class="form-check-input" type="radio" id="physical_problem_yes" name="physical_problem" value="yes">
                <label for="physical_problem_yes" class="form-check-label">Yes</label>
            </div>
            <div class="form-check form-check-inline me-2">
                <input class="form-check-input" type="radio" id="physical_problem_no" name="physical_problem" value="no" checked>
                <label for="physical_problem_no" class="form-check-label">No</label>
            </div>
        </div>
        
     <div class="col-md-12">
    <!-- Input for specifying the physical problem, initially hidden -->
    <div class="form-group" id="physical_problem_details" style="display:none;">
        <label for="physical_problem_type" class="mr-2 form-label mt-1">Specify:</label>
        <input type="text" class="form-control d-inline-block w-75" id="physical_problem_type" name="physical_problem_type" placeholder="Please specify your physical problem">
    </div>
</div>

    </div>
</div>
    


                <div class="form-group col-md-4 star">
                    <label class="starlabel" for="blood_group">Blood Group</label>
                    <select class="form-control" id="blood_group" name="blood_group" required>
                        <option value="" disabled selected>Select your blood group</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label for="language_known" class="starlabel"> Languages Known</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="language_known[]" id="gujarati" value="gujarati">
                            <label class="form-check-label" for="gujarati"> Gujarati</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="language_known[]" id="hindi" value="hindi">
                            <label class="form-check-label" for="hindi"> Hindi</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="language_known[]" id="english" value="english">
                            <label class="form-check-label" for="english"> English</label>
                        </div>
                    </div>
                </div>

            </div>

            <div class="bg-info text-light text-center p-2 h4"> Skills</div>
            <div class="form-row ">
                <div class="form-group col-md-6 ">
                    <label for="specialization" class="starlabel"> Specialization</label>
                    <input type="text" class="form-control" id="specialization" name="specialization" required>
                    <span> Multiple-specialization can possible or NULL value can be possible</span>
                </div>
                <div class="form-group col-md-6 ">
                    <label for="working_subject">Department</label>
                    <input type="text" class="form-control" id="working_subject" name="working_subject" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6 ">
                    <label for="date_of_joining" class="starlabel"> Date Of Joining</label>
                    <input type="date" class="form-control" id="date_of_joining" name="date_of_joining" require>
                </div>
                <div class="form-group col-md-6 ">
                    <label for="date_of_ending " class="starlabel">Ending Date</label>
                    <input type="date" class="form-control" id="date_of_ending" name="date_of_ending" value="0000-00-00">
                    <span> If You Are Intern Then Must Filled Ending Date</span>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6 ">
                    <label for="work_experience" class="starlabel"> Work Experience</label>
                    <select id="work_experience" class="form-control" name="work_experience" required>
                        <option value="none"> none</option>
                        <option value="less than 6 month"> Less Than 6 Month</option>
                        <option value="between 6 month to 1 year"> Between 6 Month To 1 Year</option>
                        <option value="between 1 to 3 year"> Between 1 To 3 Year</option>
                        <option value="between 3 to 5 year"> Between 3 To 5 Year</option>
                        <option value="more than 5 year "> More Than 5 Year </option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="resume" class="starlabel"> Upload Resume</label>
                    <input type="file" class="form-control-file" id="resume" name="resume" accept=".pdf">
                </div>
            </div>

            <div id="intern-fields" class="hidden">
                <div class="bg-info text-light text-center p-2 h4">College Details</div>
                <div class="form-row">
                    <div class="form-group col-md-6 ">
                        <label for="college_name" class="starlabel">College Name</label>
                        <input type="text" class="form-control" id="college_name" name="college_name">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="internship_duration" class="starlabel">Internship Duration</label>
                        <select class="form-control" id="internship_duration" name="internship_duration">
                            <option value="15 days">15 days</option>
                            <option value="1 Month">1 Month</option>
                            <option value="2 Month">2 Months</option>
                            <option value="3 Month">3 Months</option>
                            <option value="4 Month">4 Months</option>
                            <option value="5 Month">5 Months</option>
                            <option value="6 Month">6 Months</option>
                            <option value="1 Year">1 Year</option>
                        </select>
                    </div>

                </div>
                <div class="form-row">
                    <div class="form-group col-md-4 ">
                        <label for="college_email" class="starlabel">College Email</label>
                        <input type="email" class="form-control" id="college_email" name="college_email">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="college_mobile_no" class="starlabel">College Mobile Number</label>
                        <input type="tel" class="form-control" id="college_mobile_no" name="college_mobile_no">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="semester" class="starlabel">Semester</label>
                        <select class="form-control" id="semester" name="semester">
                            <option value="" disabled selected>Select your semester</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                        </select>
                    </div>
                </div>
                <div class="form-group col-md-6">
                    <label for="college_permission" class="starlabel">Permission Letter From College</label>
                    <input type="file" class="form-control-file" id="college_permission" name="college_permission" accept=".pdf">
                </div>
            </div>
            <div class="bg-info text-light text-center p-2 h4 "> Address Details</div>
            <div class="form-group ">
                <label for="current_address" class="starlabel"> Present Address</label>
                <textarea class="form-control" id="current_address" name="current_address" rows="3" required> </textarea>
            </div>
            <div class="form-row ">
                <div class="form-group col-md-6">
                    <label for="current_pincode" class="starlabel"> Present Pincode</label>
                    <input type="text" class="form-control" id="current_pincode" name="current_pincode" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="current_city" class="starlabel"> City</label>
                    <input type="text" class="form-control" id="current_city" name="current_city" required>
                </div>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="same_address" name="same_address">
                <label class="form-check-label" for="same_address"> Same As Present Address</label>
            </div>
            <hr>
            <div class="form-group ">
                <label for="permanent_address" class="starlabel"> Permanent Address</label>
                <textarea class="form-control" id="permanent_address" name="permanent_address" rows="3" required> </textarea>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="permanent_pincode" class="starlabel"> Permanent Pincode</label>
                    <input type="text" class="form-control" id="permanent_pincode" name="permanent_pincode" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="permanent_city" class="starlabel"> City</label>
                    <input type="text" class="form-control" id="permanent_city" name="permanent_city" required>
                </div>
            </div>
            <div class="bg-info text-light text-center p-2 h4"> Family Details</div>
            <div class="form-group ">
                <label class="starlabel"> Marital Status</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="married" id="married_yes" value="yes" required>
                    <label class="form-check-label" for="married_yes"> Married</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="married" id="married_no" value="no">
                    <label class="form-check-label" for="married_no"> Not Married</label>
                </div>
            </div>
            <div class="form-row ">
                <div class="form-group col-md-4">
                    <label for="parent_name" class="starlabel"> Relation Name</label>
                    <input type="text" class="form-control" id="parent_name" name="parent_name" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="parent_relationship" class="starlabel"> Relationship</label>
                    <input type="text" class="form-control" id="parent_relationship" name="parent_relationship" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="parent_dob" class="starlabel"> Relation Date Of Birth</label>
                    <input type="date" class="form-control" id="parent_dob" name="parent_dob" required>
                </div>
            </div>
            <div class="form-row ">
                <div class="form-group col-md-6">
                    <label for="parent_occupation" class="starlabel"> Relation Occupation</label>
                    <input type="text" class="form-control" id="parent_occupation" name="parent_occupation" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="parent_department" class="starlabel"> Relation Department</label>
                    <input type="text" class="form-control" id="parent_department" name="parent_department" required>
                </div>
            </div>
            <div class="bg-info text-light text-center p-2 h4">Passport Details</div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="no_passport" name="no_passport">
                <label class="form-check-label" for="no_passport">I do not have a passport</label>
            </div>
            <div id="passport-fields">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="passport_no">Passport Number</label>
                        <input type="text" class="form-control" id="passport_no" name="passport_no" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="place_of_issue">Place Of Issue</label>
                        <input type="text" class="form-control" id="place_of_issue" name="place_of_issue" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="date_of_issue">Date Of Issue</label>
                        <input type="date" class="form-control" id="date_of_issue" name="date_of_issue" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="valid_till">Valid Till</label>
                        <input type="date" class="form-control" id="valid_till" name="valid_till" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="special_endorsement">Special Endorsements</label>
                    <textarea class="form-control" id="special_endorsement" name="special_endorsement" rows="3" required></textarea>
                </div>
            </div>
            <div class="bg-info text-light text-center p-2 h4"> Documents</div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="aadhar_no" class="starlabel"> Aadhaar Number</label>
                    <input type="text" class="form-control" id="aadhar_no" name="aadhar_no" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="pan_no" class="starlabel"> Pan Number</label>
                    <input type="text" class="form-control" id="pan_no" name="pan_no" required>
                </div>
            </div>
            <div class="form-row ">
                <div class="form-group col-md-6">
                    <label for="img" class="starlabel"> Upload Your Image</label>
                    <input type="file" class="form-control-file" id="img" name="img" accept="image/*" capture="camera" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="img" class="starlabel"> Upload Your Signature</label>
                    <input type="file" class="form-control-file" id="signature" name="signature" accept="image/*" capture="camera" required>
                </div>

            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="aadhar_card" class="starlabel"> Upload Aadhaar Card</label>
                    <input type="file" class="form-control-file" id="aadhar_card" name="aadhar_card" accept=".pdf" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="pan_card" class="starlabel"> Upload Pan Card</label>
                    <input type="file" class="form-control-file" id="pan_card" name="pan_card" accept=".pdf" required>
                </div>
            </div>
    </div>
    
<div class="d-flex justify-content-center mt-3">
    <div class="col-md-12">
         <span class="text-dark bg-light card p-3 h4 mx-3">
        I hereby declare that the information provided in this registration form is true, complete, and accurate to the best of my knowledge. By submitting this form, I take full responsibility for the accuracy of the information provided.
    </span>
    </div>
</div>

    
   <div class="d-flex justify-content-center my-3">
    <!-- Checkbox to agree to the disclaimer -->
    <div class="form-check">
        <input type="checkbox" class="form-check-input" id="disclaimerCheckbox">
        <label class="form-check-label" for="disclaimerCheckbox">
            I agree to the above statement.
        </label>
    </div>
</div>

    <!-- other fields omitted for brevity -->
<div class="form-actions text-center mt-1 mb-4">
    <button type="submit" class="btn btn-primary" id="submitButton" disabled> <span class="h4">Register</span></button>
</div>
    </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const requiredFields = [
                'passport_no',
                'place_of_issue',
                'date_of_issue',
                'valid_till',
                'special_endorsement'
            ];
            const noPassportCheckbox = document.getElementById('no_passport');

            function toggleRequired() {
                requiredFields.forEach(function(field) {
                    const input = document.getElementById(field);
                    const label = document.querySelector('label[for=' + field + ']');

                    if (noPassportCheckbox.checked) {
                        input.removeAttribute('required');
                        label.classList.remove('starlabel');
                    } else {
                        input.setAttribute('required', 'required');
                        label.classList.add('starlabel');
                    }
                });
            }

            noPassportCheckbox.addEventListener('change', toggleRequired);

            // Initial call to set the required fields based on the checkbox state on page load
            toggleRequired();
        });
        
        
        document.getElementById('disclaimerCheckbox').addEventListener('change', function() {
        const submitButton = document.getElementById('submitButton');
        submitButton.disabled = !this.checked;
        
        
});
    </script>
    
<script>
// Wait for the DOM to fully load before running the script
document.addEventListener('DOMContentLoaded', function() {
    const physicalProblemYes = document.getElementById('physical_problem_yes');
    const physicalProblemNo = document.getElementById('physical_problem_no');
    const physicalProblemDetails = document.getElementById('physical_problem_details');

    // Function to handle the visibility of the input field
    function togglePhysicalProblemInput() {
        if (physicalProblemYes.checked) {
            physicalProblemDetails.style.display = 'block'; // Show the input field
        } else {
            physicalProblemDetails.style.display = 'none'; // Hide the input field
        }
    }

    // Add event listeners to the radio buttons
    physicalProblemYes.addEventListener('change', togglePhysicalProblemInput);
    physicalProblemNo.addEventListener('change', togglePhysicalProblemInput);

    // Initialize the visibility when the page loads
    togglePhysicalProblemInput();
});
</script>
    <script src="login.js"> </script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- bootstrap js (optional) -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"> </script>


</body>

</html>
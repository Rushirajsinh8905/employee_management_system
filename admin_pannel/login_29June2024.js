document.addEventListener('DOMContentLoaded', function() {
    const requiredPassportFields = [
        'passport_no',
        'place_of_issue',
        'date_of_issue',
        'valid_till',
        'special_endorsement'
    ];

    const requiredCollegeFields = [
        'college_name',
        'internship_duration',
        'college_email',
        'college_mobile_no',
        'semester',
        'college_permission'
    ];

    const noPassportCheckbox = document.getElementById('no_passport');
    const internRadio = document.getElementById('intern');
    const internFields = document.getElementById('intern-fields');
    const collegeFields = document.getElementById('college-fields');

    function toggleRequiredPassportFields() {
        requiredPassportFields.forEach(function(field) {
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

    function toggleRequiredCollegeFields() {
        requiredCollegeFields.forEach(function(field) {
            const input = document.getElementById(field);
            const label = document.querySelector('label[for=' + field + ']');
            if (internRadio.checked) {
                input.setAttribute('required', 'required');
                label.classList.add('starlabel');
            } else {
                input.removeAttribute('required');
                label.classList.remove('starlabel');
            }
        });
    }

    function toggleInternFields() {
        const internFieldElements = internFields.querySelectorAll('input, select, textarea');
        if (internRadio.checked) {
            internFields.classList.remove('hidden');
            internFieldElements.forEach(field => field.setAttribute('required', 'required'));
            toggleRequiredCollegeFields(); // Ensure college fields are required when intern is selected
        } else {
            internFields.classList.add('hidden');
            internFieldElements.forEach(field => field.removeAttribute('required'));
            toggleRequiredCollegeFields(); // Remove required attribute from college fields if intern is not selected
        }
    }

    noPassportCheckbox.addEventListener('change', toggleRequiredPassportFields);

    document.querySelectorAll('input[name="e_post"]').forEach(radio => {
        radio.addEventListener('change', function() {
            toggleInternFields();
            toggleRequiredPassportFields(); // Update passport fields based on radio button change
        });
    });

    // Initial calls to set the required fields based on the checkbox and radio button state on page load
    toggleRequiredPassportFields();
    toggleInternFields(); // Initial check in case the radio button is pre-checked
});

document.addEventListener('DOMContentLoaded', function () {
    const noPassportCheckbox = document.getElementById('no_passport');
    const passportFields = document.getElementById('passport-fields');
    const internRadio = document.getElementById('intern');
    const internFields = document.getElementById('intern-fields');
    const togglePassportFields = () => {
        if (passportFields) {
            if (noPassportCheckbox.checked) {
                passportFields.querySelectorAll('input, textarea').forEach(field => {
                    field.value = '';
                    field.disabled = true;
                });
            } else {
                passportFields.querySelectorAll('input, textarea').forEach(field => {
                    field.disabled = false;
                });
            }
        }
    };
    const toggleInternFields = () => {
        if (internFields) {
            if (internRadio.checked) {
                internFields.classList.remove('hidden');
            } else {
                internFields.classList.add('hidden');
            }
        }
    };
    document.querySelectorAll('input[name="e_post"]').forEach(radio => {
        radio.addEventListener('change', toggleInternFields);
    });
    if (noPassportCheckbox) {
        noPassportCheckbox.addEventListener('change', togglePassportFields);
    }
    if (noPassportCheckbox) {
        togglePassportFields();
    }
    if (internRadio) {
        toggleInternFields();
    }
});

document.getElementById('same_address').addEventListener('change', function () {
    if (this.checked) {
        document.getElementById('permanent_address').value = document.getElementById('current_address').value;
        document.getElementById('permanent_pincode').value = document.getElementById('current_pincode').value;
        document.getElementById('permanent_city').value = document.getElementById('current_city').value;
    } else {
        document.getElementById('permanent_address').value = '';
        document.getElementById('permanent_pincode').value = '';
        document.getElementById('permanent_city').value = '';
    }
});

const validateFileSize = (fileInput, maxFileSize, minFileSize) => {
    for (let i = 0; i < fileInput.files.length; i++) {
        const fileSize = fileInput.files[i].size;
        if (fileSize > maxFileSize || fileSize < minFileSize) {
            fileInput.value = ''; // Clear the file input
            alert(`File size must be between ${minFileSize / 1024} KB and ${maxFileSize / 1024} KB.`);
            return false;
        }
    }
    return true;
};

const FileValidation = () => {
    const maxFileSize = 350 * 1024; // 350 KB
    const minFileSize = 20 * 1024;  // 20 KB

    const validateResult = (fileInput) => {
        if (fileInput.files.length > 0) {
            return validateFileSize(fileInput, maxFileSize, minFileSize);
        }
        return true;
    };

    const aadhaarInput = document.getElementById('aadhar_card');
    const panInput = document.getElementById('pan_card');
    const resumeInput = document.getElementById('resume');
    const collegePermissionInput = document.getElementById('college_permission');
    const imgInput = document.getElementById('img');
    const signatureInput = document.getElementById('signature');

    const isAadhaarValid = validateResult(aadhaarInput);
    const isPanValid = validateResult(panInput);
    const isResumeValid = validateResult(resumeInput);
    const isCollegePermissionValid = validateResult(collegePermissionInput);
    const isImgValid = validateResult(imgInput);
    const isSignatureValid = validateResult(signatureInput);

    if (isAadhaarValid && isPanValid && isResumeValid && isCollegePermissionValid && isImgValid && isSignatureValid) {
        document.getElementById('size').innerHTML = '<b>Files are within the allowed size</b>';
    } else {
        document.getElementById('size').innerHTML = ''; // Clear the message if files are invalid
    }
};

document.getElementById('aadhar_card').addEventListener('change', FileValidation);
document.getElementById('pan_card').addEventListener('change', FileValidation);
document.getElementById('resume').addEventListener('change', FileValidation);
document.getElementById('college_permission').addEventListener('change', FileValidation);
document.getElementById('img').addEventListener('change', function () {
    if (imageValidation(this)) {
        FileValidation();
    }
});
document.getElementById('signature').addEventListener('change', function () {
    if (imageValidation(this)) {
        FileValidation();
    }
});

const imageValidation = (fileInput) => {
    const filePath = fileInput.value;
    const allowedExtensions = /\.(jpg|jpeg|png|gif)$/i;

    if (!allowedExtensions.test(filePath)) {
        alert('Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed.');
        fileInput.value = ''; // Clear the file input
        return false;
    }

    return true;
};

const validateDateOfBirth = (inputElement) => {
    const selectedDate = new Date(inputElement.value);
    const currentDate = new Date();
    if (selectedDate > currentDate) {
        alert('Please select a date that is not in the future.');
        inputElement.value = '';
        inputElement.focus(); // Focus on the input field
    }
};

document.getElementById('dob').addEventListener('change', function () {
    validateDateOfBirth(this);
});

document.getElementById('parent_dob').addEventListener('change', function () {
    validateDateOfBirth(this);
});

const validatePinCode = (inputElement) => {
    const pinCodeValue = inputElement.value.trim();
    const pinCodePattern = /^\d{6}$/; // Regular expression for exactly 6 digits

    if (!pinCodePattern.test(pinCodeValue)) {
        alert('PIN code must be a 6-digit numeric value.');
        inputElement.focus(); // Focus on the input field
        return false;
    }

    return true;
};

document.getElementById('permanent_pincode').addEventListener('change', function() {
    validatePinCode(this);
});

document.getElementById('current_pincode').addEventListener('change', function() {
    validatePinCode(this);
});

const validateEndingDate = (inputElement) => {
    const endingDate = new Date(inputElement.value);
    const startingDate = new Date(document.getElementById('date_of_joining').value);

    if (endingDate < startingDate) {
        alert('Please select a date that is not before joining.');
        inputElement.value = '';
        inputElement.focus(); // Focus on the input field
    }
};

document.getElementById('date_of_ending').addEventListener('change', function () {
    validateEndingDate(this);
});

const validateValidDate = (inputElement) => {
    const validTillDate = new Date(inputElement.value);
    const issueDate = new Date(document.getElementById('date_of_issue').value);

    if (validTillDate < issueDate) {
        alert('Please select a date that is not before the issue date.');
        inputElement.value = '';
        inputElement.focus(); // Focus on the input field
    }
};

document.getElementById('valid_till').addEventListener('change', function () {
    validateValidDate(this);
});

const validateEmail = (emailInput) => {
    const email = emailInput.value.trim();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        alert('Please enter a valid email address.');
        emailInput.focus(); // Focus on the input field
        return false;
    }
    return true;
};

document.getElementById('email').addEventListener('change', function () {
    validateEmail(this);
});

const validatePhoneNumber = (phoneInput) => {
    const phoneNumber = phoneInput.value.trim();
    const phonePattern = /^\d{10}$/; // Adjust the pattern based on your phone number format

    if (!phonePattern.test(phoneNumber)) {
        alert('Please enter a valid 10-digit phone number.');
        phoneInput.focus(); // Focus on the input field
        return false;
    }

    return true;
};

document.getElementById('mobile_no').addEventListener('change', function () {
    validatePhoneNumber(this);
});
document.getElementById('college_mobile_no').addEventListener('change', function () {
    validatePhoneNumber(this);
});
document.getElementById('parent_mobile_no').addEventListener('change',function(){
    validatePhoneNumber(this);
});

function validate() {
    const form_aadhar_no = document.forms["form"]["aadhar_no"].value;
    const from_pan_no = document.forms["form"]["pan_no"].value;
    const passport_no = document.forms["form"]["passport_no"].value;
    const place_of_issue = document.forms["form"]["place_of_issue"].value;
    const date_of_issue = document.forms["form"]["date_of_issue"].value;
    const valid_till = document.forms["form"]["valid_till"].value;
    const special_endorsement = document.forms["form"]["special_endorsement"].value;

    const ideal_aadhar_no = /^[0-9]{12}$/;
    const ideal_pan_no = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
    const ideal_passport_no = /^[A-Z]{1}[0-9]{7}$/;

    if (!form_aadhar_no.match(ideal_aadhar_no)) {
        alert("Please enter a valid Aadhar number.");
        document.forms["form"]["aadhar_no"].focus();
        return false;
    }
    if (!from_pan_no.match(ideal_pan_no)) {
        alert("Please enter a valid PAN number.");
        document.forms["form"]["pan_no"].focus();
        return false;
    }
    const no_passport = document.getElementById('no_passport').checked;
    if (!no_passport) {
        if (!passport_no.match(ideal_passport_no)) {
            alert("Please enter a valid Passport number.");
            document.forms["form"]["passport_no"].focus();
            return false;
        }
        if (!place_of_issue.trim()) {
            alert("Please enter Place of Issue.");
            document.forms["form"]["place_of_issue"].focus();
            return false;
        }
        if (!date_of_issue) {
            alert("Please select Date of Issue.");
            document.forms["form"]["date_of_issue"].focus();
            return false;
        }
        if (!valid_till) {
            alert("Please select Valid Till date.");
            document.forms["form"]["valid_till"].focus();
            return false;
        }
        if (!special_endorsement.trim()) {
            alert("Please enter Special Endorsements.");
            document.forms["form"]["special_endorsement"].focus();
            return false;
        }
    }

    // Call all other validation functions
    const emailInput = document.getElementById('email');
    const mobileInput = document.getElementById('mobile_no');
    const dobInput = document.getElementById('dob');
    const parentDobInput = document.getElementById('parent_dob');
    const currentPincodeInput = document.getElementById('current_pincode');
    const permanentPincodeInput = document.getElementById('permanent_pincode');
    const dateOfEndingInput = document.getElementById('date_of_ending');
    const validTillInput = document.getElementById('valid_till');

    if (!validateEmail(emailInput) || 
        !validatePhoneNumber(mobileInput) || 
        !validateDateOfBirth(dobInput) || 
        !validateDateOfBirth(parentDobInput) || 
        !validatePinCode(currentPincodeInput) || 
        !validatePinCode(permanentPincodeInput) || 
        !validateEndingDate(dateOfEndingInput) || 
        !validateValidDate(validTillInput)) {
        return false;
    }

    // Validate file sizes
    FileValidation();

    return true;
}

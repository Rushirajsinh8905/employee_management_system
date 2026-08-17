const validateDateOfBirth = (inputElement) => {
    const selectedDate = new Date(inputElement.value);
    const currentDate = new Date();
    if (selectedDate > currentDate) {
        alert('Please select a date that is not in the future.');
        inputElement.value = '';
        inputElement.focus();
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
        inputElement.value = '';
        inputElement.focus(); // Focus on the input field
        return false;
    }

    return true;
};

document.getElementById('p_pincode').addEventListener('change', function () {
    validatePinCode(this);
});

document.getElementById('c_pincode').addEventListener('change', function () {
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
        emailInput.value = '';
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
        phoneInput.value = '';
        phoneInput.focus(); // Focus on the input field
        return false;
    }

    return true;
};

document.getElementById('mobile_no').addEventListener('change', function () {
    validatePhoneNumber(this);
});
document.getElementById('parent_mobile_no').addEventListener('change', function () {
    validatePhoneNumber(this);
});

function setRequiredFields(isRequired) {
    document.getElementById('date_of_ending').required = isRequired;
    document.getElementById('reason_for_leave').required = isRequired;
    document.getElementById('leave_pdf').required = isRequired;
}

document.getElementById('not_active').addEventListener('change', function () {
    setRequiredFields(this.checked);
});

document.getElementById('active').addEventListener('change', function () {
    setRequiredFields(!this.checked);
});

function validate() {
    var form_aadhar_no = document.forms["form"]["aadhar_no"].value;
    var from_pan_no = document.forms["form"]["pan_no"].value;
    var passport_no = document.forms["form"]["passport_no"].value;
    var place_of_issue = document.forms["form"]["place_of_issue"].value;
    var date_of_issue = document.forms["form"]["date_of_issue"].value;
    var valid_till = document.forms["form"]["valid_till"].value;
    var special_endorsement = document.forms["form"]["special_endorsement"].value;
    var ideal_aadhar_no = /^[0-9]{12}$/;
    var ideal_pan_no = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
    var ideal_passport_no = /^[A-PR-WY-Z][1-9]\\d\\s?\\d{4}[1-9]$/;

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
    var no_passport = document.getElementById('no_passport').checked;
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

    const emailInput = document.getElementById('email');
    const mobileInput = document.getElementById('mobile_no');
    const parentMobileInput = document.getElementById('parent_mobile_no');
    const dobInput = document.getElementById('dob');
    const parentDobInput = document.getElementById('parent_dob');
    const currentPincodeInput = document.getElementById('c_pincode');
    const permanentPincodeInput = document.getElementById('p_pincode');
    const dateOfEndingInput = document.getElementById('date_of_ending');
    const validTillInput = document.getElementById('valid_till');

    if (!validateEmail(emailInput) || 
        !validatePhoneNumber(mobileInput) || 
        !validatePhoneNumber(parentMobileInput) ||
        !validateDateOfBirth(dobInput) || 
        !validateDateOfBirth(parentDobInput) || 
        !validatePinCode(currentPincodeInput) || 
        !validatePinCode(permanentPincodeInput) || 
        !validateEndingDate(dateOfEndingInput) || 
        !validateValidDate(validTillInput)) {
        return false;
    }

    FileValidation();

    return true;
}

document.forms["form"].onsubmit = validate;

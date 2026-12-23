const AJAX_URL = "../../Controller/executive/registrationController.php";

// ==================== AJAX LIVE CHECKS ====================
function checkEmailAjax() {
    let email = document.getElementById("email").value.trim();
    let error = document.getElementById("emailError");

    if (!validate_email()) return;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            let res = this.responseText.trim();
            if (res === "taken") {
                error.style.color = "red";
                error.innerHTML = "Email is already registered.";
            } else if (res === "available") {
                error.style.color = "green";
                error.innerHTML = "Email is available.";
            }
        }
    };
    xhttp.open("POST", AJAX_URL, true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=" + encodeURIComponent(email));
}

function checkStudentIdAjax() {
    let studentId = document.getElementById("studentId").value.trim();
    let error = document.getElementById("idError");

    if (!validate_studentId()) return;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            let res = this.responseText.trim();
            if (res === "taken") {
                error.style.color = "red";
                error.innerHTML = "Student ID is already registered.";
            } else if (res === "available") {
                error.style.color = "green";
                error.innerHTML = "Student ID is available.";
            }
        }
    };
    xhttp.open("POST", AJAX_URL, true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("checkStudentId=" + encodeURIComponent(studentId));
}

function checkMemberIdAjax() {
    let memberId = document.getElementById("clubMemberId").value.trim();
    let error = document.getElementById("memberIdError");

    if (memberId === "") {
        error.innerHTML = "";
        return;
    }

    if (!validate_clubMemberId()) return;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            let res = this.responseText.trim();
            if (res === "not_found") {
                error.style.color = "red";
                error.innerHTML = "Club Member ID not found. Register as a member first.";
            } else if (res === "taken") {
                error.style.color = "red";
                error.innerHTML = "This Club Member ID is already registered as an executive.";
            } else if (res === "available") {
                error.style.color = "green";
                error.innerHTML = "Club Member ID verified.";
            }
        }
    };
    xhttp.open("POST", AJAX_URL, true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("checkMemberId=" + encodeURIComponent(memberId));
}

// ==================== FORM VALIDATION ====================
function validate_registration() {
    let validName = validate_fullName();
    let validId = validate_studentId();
    let validMemberId = validate_clubMemberId();
    let validEmail = validate_email();
    let validPhone = validate_phone();
    let validDept = validate_department();
    let validSemester = validate_semester();
    let validClub = validate_club();
    let validCurrentRole = validate_currentRole();
    let validApplyingRole = validate_applyingRole();
    let validStatement = validate_statement();
    let validPass = validate_password();
    let validConfirm = validate_confirmPassword();
    let validTerms = validate_terms();

    return (
        validName && validId && validMemberId && validEmail && validPhone &&
        validDept && validSemester && validClub && validCurrentRole &&
        validApplyingRole && validStatement && validPass && validConfirm && validTerms
    );
}

function validate_fullName() {
    let name = document.getElementById("fullName").value.trim();
    let error = document.getElementById("nameError");
    let pattern = /^[a-zA-Z. ]{3,100}$/;

    error.style.color = "red";
    if (name === "") {
        error.innerHTML = "Please enter your full name.";
        return false;
    }
    if (!pattern.test(name)) {
        error.innerHTML = "Name must be 3-100 letters (spaces and dots allowed).";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_studentId() {
    let id = document.getElementById("studentId").value.trim();
    let error = document.getElementById("idError");
    let pattern = /^(?:[01]\d|2[0-6])-\d{5}-[1-3]$/;

    error.style.color = "red";
    if (id === "") {
        error.innerHTML = "Please enter your student ID.";
        return false;
    }
    if (!pattern.test(id)) {
        error.innerHTML = "Enter a valid Student ID (Eg. 24-12345-1).";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_clubMemberId() {
    let memberId = document.getElementById("clubMemberId").value.trim();
    let error = document.getElementById("memberIdError");
    let pattern = /^[a-zA-Z0-9-]{3,30}$/;

    error.style.color = "red";
    // Optional field
    if (memberId === "") {
        error.innerHTML = "";
        return true;
    }
    if (!pattern.test(memberId)) {
        error.innerHTML = "Enter a valid Club Member ID (Eg. CM-1002).";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_email() {
    let email = document.getElementById("email").value.trim();
    let error = document.getElementById("emailError");
    let expression = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    error.style.color = "red";
    if (email === "") {
        error.innerHTML = "Please enter your university email.";
        return false;
    }
    if (!expression.test(email)) {
        error.innerHTML = "Please enter a valid email format.";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_phone() {
    let phone = document.getElementById("phone").value.trim();
    let error = document.getElementById("phoneError");
    let pattern = /^(?:\+?88)?01[3-9]\d{8}$/;

    error.style.color = "red";
    if (phone === "") {
        error.innerHTML = "Please enter your contact number.";
        return false;
    }
    if (!pattern.test(phone)) {
        error.innerHTML = "Enter a valid 11-digit contact number.";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_department() {
    let dept = document.getElementById("department").value;
    let error = document.getElementById("deptError");

    if (dept === "") {
        error.innerHTML = "Please select your department.";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_semester() {
    let semester = document.getElementById("semester").value;
    let error = document.getElementById("semesterError");

    if (semester === "" || semester < 1 || semester > 12) {
        error.innerHTML = "Please enter a valid semester between 1 and 12.";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_club() {
    let club = document.getElementById("club").value;
    let error = document.getElementById("clubError");

    if (club === "") {
        error.innerHTML = "Please choose a club to apply for.";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_currentRole() {
    let role = document.getElementById("currentRole").value;
    let error = document.getElementById("roleError");

    if (role === "") {
        error.innerHTML = "Please select your current position.";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_applyingRole() {
    let role = document.getElementById("applyingRole").value;
    let error = document.getElementById("applyingRoleError");

    if (role === "") {
        error.innerHTML = "Please select your target executive role.";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_statement() {
    let statement = document.getElementById("statement").value.trim();
    let error = document.getElementById("statementError");

    if (statement === "") {
        error.innerHTML = "Please provide an application statement.";
        return false;
    }
    if (statement.length < 20) {
        error.innerHTML = "Statement must be at least 20 characters long.";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_password() {
    let password = document.getElementById("password").value;
    let error = document.getElementById("passError");
    let pattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z\d]).{8,}$/;

    if (password === "") {
        error.innerHTML = "Please create a password.";
        return false;
    }
    if (!pattern.test(password)) {
        error.innerHTML = "Password needs 8+ chars with upper, lower, number, and special char.";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_confirmPassword() {
    let password = document.getElementById("password").value;
    let confirmPass = document.getElementById("confirmPassword").value;
    let error = document.getElementById("confirmPassError");

    if (confirmPass === "") {
        error.innerHTML = "Please confirm your password.";
        return false;
    }
    if (confirmPass !== password) {
        error.innerHTML = "Passwords do not match.";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_terms() {
    let terms = document.getElementById("terms");
    let error = document.getElementById("termsError");

    if (!terms.checked) {
        error.innerHTML = "You must confirm authorization before submitting.";
        return false;
    }
    error.innerHTML = "";
    return true;
}
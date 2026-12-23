function validate_login() {
    let validIdentifier = validate_identifier();
    let validPassword = validate_login_password();
    return validIdentifier && validPassword;
}

function validate_identifier() {
    let identifier = document.getElementById("identifier").value.trim();
    let error = document.getElementById("identifierError");

    if (identifier === "") {
        error.innerHTML = "Please enter your email or student ID.";
        return false;
    }
    error.innerHTML = "";
    return true;
}

function validate_login_password() {
    let password = document.getElementById("password").value;
    let error = document.getElementById("passwordError");

    if (password === "") {
        error.innerHTML = "Please enter your password.";
        return false;
    }
    error.innerHTML = "";
    return true;
}
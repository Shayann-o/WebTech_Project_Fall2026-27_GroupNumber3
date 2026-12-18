console.log("Treasurer Login Page Connected");

function collect_login_data() {
	let validEmail = validateEmail();
	let validPassword = validatePassword();

	if (validEmail && validPassword) {
		console.log("Login Form Submitted");
		return true;
	} else {
		document.getElementById("LoginMessage").innerHTML =
			"Please correct the errors above.";

		document.getElementById("LoginMessage").style.color = "red";

		return false;
	}
}

function validateEmail() {
	let Email = document.getElementById("TreasurerEmail").value.trim();
	let Error = document.getElementById("EmailError");

	let Expression = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

	if (Email === "") {
		Error.innerHTML = "Please enter your university email.";
		return false;
	} else if (!Expression.test(Email)) {
		Error.innerHTML = "Please enter a valid email address.";
		return false;
	} else {
		Error.innerHTML = "";
		return true;
	}
}

function validatePassword() {
	let Password = document.getElementById("TreasurerPassword").value;
	let Error = document.getElementById("PasswordError");

	if (Password === "") {
		Error.innerHTML = "Please enter your password.";
		return false;
	} else {
		Error.innerHTML = "";
		return true;
	}
}



console.log("signup.js is loaded!");
function checkCoordinatorEmail() {
    let email = document.getElementById("university-email").value.trim();
    let response = document.getElementById("emailResponse");

    if (email === "") {
        response.innerHTML = "";
        return;
    }

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            response.textContent = this.responseText;
            if (this.responseText === "Email is available.") {
                response.style.color = "green";
            } else {
                response.style.color = "red";
            }
        } else if (this.readyState == 4) {
            response.textContent = "Error: " + this.responseText;
            response.style.color = "red";
        }
    };

    xhttp.open("POST", "../../../Controller/Event_Coordinator/RegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email=" + encodeURIComponent(email));
}

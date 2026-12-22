
<?php
session_start();

if(isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == true)
{
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Coordinator Registration | ClubKit</title>
    <link rel="stylesheet" href="../../Design/event-Co/Estyle.css">
</head>

<body>

    <div class="auth-container">

        <div class="logo">
            <h2>ClubKit</h2>
            <p>Event Coordinator Portal</p>
        </div>

        <div class="form-content">

            <h2>Event Coordinator Registration</h2>
            <p class="subtitle">Register to manage your club events.</p>

            <form id="register-form"
                  action="../../../Controller/Event_Coordinator/RegistrationController.php"
                  method="POST">

                <div class="form-group">

                    <label for="fullname">Full Name</label>
                    <input type="text"
                           id="fullname"
                           name="fullname"
                           placeholder="Enter your full name"
                           required>

                    <label for="student-id">Student ID</label>
                    <input type="text"
                           id="student-id"
                           name="student_id"
                           placeholder="Enter your student ID exp. XX-XXXXX-X"
                           required>

                    <label for="university-email">University Email</label>
                    <input type="email"
                           id="university-email"
                           name="email"
                           placeholder="Enter your university email"
                           required>

                    <label for="department">Department</label>
                    <select id="department" name="department" required>
                        <option value="">Select your department</option>
                        <option value="CSE">CSE</option>
                        <option value="EEE">EEE</option>
                        <option value="COE">COE</option>
                        <option value="BBA">BBA</option>
                        <option value="Architecture">Architecture</option>
                        <option value="Other">Other</option>
                    </select>

                    <label for="phone">Phone Number</label>
                    <input type="tel"
                           id="phone"
                           name="phone"
                           placeholder="Enter your phone number"
                           required>

                    <label for="club-name">Club Name</label>
                    <input type="text"
                           id="club-name"
                           name="club_name"
                           placeholder="Enter your club name"
                           required>

                    <label for="position">Position / Designation</label>
                    <input type="text"
                           id="position"
                           name="position"
                           placeholder="e.g. Event Coordinator"
                           required>

                    <label for="reg-password">Password</label>
                    <input type="password"
                           id="reg-password"
                           name="password"
                           placeholder="Create a password"
                           required>

                    <label for="confirm-password">Confirm Password</label>
                    <input type="password"
                           id="confirm-password"
                           name="confirm_password"
                           placeholder="Confirm your password"
                           required>

                </div>

                <div class="button-group">

                    <button type="reset" class="clear-btn">
                        Clear Form
                    </button>

                    <button type="submit" class="submit-btn">
                        Create Account
                    </button>

                </div>

            </form>

            <p class="switch-text">
                Already have an account?
                <a href="login.php">Sign in here</a>
            </p>

        </div>

    </div>

</body>
</html>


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
    <title>Event Coordinator Login | ClubKit</title>
    <link rel="stylesheet" href="../../Design/event-Co/Estyle.css">
</head>

<body>

    <div class="auth-container">

        <div class="logo">
            <h2>ClubKit</h2>
            <p>Event Coordinator Portal</p>
        </div>

        <div class="form-content">

            <h2>Welcome Back!</h2>
            <p class="subtitle">Sign in to manage your club events.</p>

            <form id="login-form"
                  action="../../../Controller/Event_Coordinator/LoginController.php"
                  method="POST">

                <div class="form-group">

                    <label for="login-email">University Email</label>

                    <input type="email"
                           id="login-email"
                           name="email"
                           placeholder="Enter your university email"
                           required>

                    <label for="login-password">Password</label>

                    <input type="password"
                           id="login-password"
                           name="password"
                           placeholder="Enter your password"
                           required>

                </div>

                <button type="submit" class="submit-btn">
                    Sign In
                </button>

            </form>

            <p class="switch-text">
                Don't have an account?
                <a href="register.php">Register here</a>
            </p>

        </div>

    </div>

</body>
</html>

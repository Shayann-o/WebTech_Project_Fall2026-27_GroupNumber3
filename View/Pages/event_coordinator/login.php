<?php include "../../../Controller/Event_Coordinator/LoginController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Coordinator Login | ClubKit</title>
    <link rel="stylesheet" href="../../Design/event-Co/Estyle.css">
    <script src="../../js/pages/event_coordinator/login.js"></script>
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
                  action=""
                  method="POST">

                <div class="form-group">

                    <label for="login-email">University Email</label>

                    <input type="email"
                           id="login-email"
                           name="email"
                           placeholder="Enter your university email"
                           value="<?php echo htmlspecialchars($Email); ?>">
                    <p id="EmailError" class="error-message"><?php echo htmlspecialchars($EmailError); ?></p>

                    <label for="login-password" style="margin-top: 12px;">Password</label>

                    <input type="password"
                           id="login-password"
                           name="password"
                           placeholder="Enter your password">
                    <p id="PasswordError" class="error-message"><?php echo htmlspecialchars($PasswordError); ?></p>

                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 12px;">
                        <input type="checkbox"
                               id="remember"
                               name="remember"
                               value="yes"
                               style="width: auto; margin: 0;"
                               <?php if ($Remember) {
                               	echo "checked";
                               } ?>>
                        <label for="remember" style="margin: 0; font-weight: normal;">Remember Me</label>
                    </div>

                </div>

                <?php if ($Message != ""): ?>
                    <p id="LoginMessage" class="error-message" style="text-align: center; font-weight: bold;">
                        <?php echo htmlspecialchars($Message); ?>
                    </p>
                <?php endif; ?>

                <button type="submit" class="submit-btn">
                    Sign In
                </button>

            </form>

            <p class="switch-text">
                Don't have an account?
                <a href="register.php">Register here</a>
                |
                <a href="../../../index.html">Home</a>
            </p>

        </div>

    </div>

</body>
</html>

<?php
include "../../../Controller/executive/loginController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClubKit - Executive Login</title>
    <link rel="stylesheet" href="../../Design/executive/login.css">
</head>
<body>

    <div class="Container">
        <div class="box">

            <div class="header">
                <div class="logo">ClubKit</div>
                <span class="badge">Executive Portal</span>
                <h1>Executive Login</h1>
                <p>Sign in with your university email or student ID</p>
            </div>

            <form method="POST" action="" onsubmit="return validate_login();">

                <fieldset class="form-fieldset">
                    <legend>Account Credentials</legend>

                    <div class="form-group">
                        <label for="identifier">Email or Student ID:</label>
                        <input
                            type="text"
                            id="identifier"
                            name="identifier"
                            placeholder="name@aiub.edu or 24-12345-1"
                            value="<?php echo htmlspecialchars($Identifier); ?>">
                        <p id="identifierError" class="error"><?php echo htmlspecialchars($IdentifierError); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password">
                        <p id="passwordError" class="error"><?php echo htmlspecialchars($PasswordError); ?></p>
                    </div>

                    <div class="form-options">
                        <div class="remember-me">
                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                value="yes"
                                <?php echo $Remember ? "checked" : ""; ?>>
                            <label for="remember">Remember Me</label>
                        </div>
                    </div>

                    <?php if ($Message !== ""): ?>
                        <p id="loginMessage" class="error" style="text-align: center; font-weight: bold; margin-bottom: 10px;">
                            <?php echo htmlspecialchars($Message); ?>
                        </p>
                    <?php endif; ?>

                    <div class="form-actions">
                        <input type="submit" value="Login" class="btn-primary">
                        <input type="reset" value="Clear" class="btn-secondary">
                    </div>
                </fieldset>

            </form>

            <div class="footer">
                <p>
                    Don't have an account?
                    <a href="registration.php">Register Here</a>
                    |
                    <a href="../../../index.html">Home</a>
                </p>
            </div>

        </div>
    </div>

    <script src="../../js/pages/executive/login.js"></script>
</body>
</html>
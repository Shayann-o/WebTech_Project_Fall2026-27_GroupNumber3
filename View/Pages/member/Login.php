<?php include "../../../Controller/member/LoginController.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Club Member Login</title>
    <link rel="stylesheet" href="../../Design/member/member.css">
    <script src="../../js/pages/member/login.js"></script>
</head>
<body>

    <div class="login-container">

        <div class="login-header">
            <h1>Welcome Back!</h1>
            <p>Login to your Club Member Account</p>
        </div>

        <form method="POST" action="">

            <label for="login-email">University Email</label>
            <input
                type="text"
                id="login-email"
                name="MemberEmail"
                placeholder="Enter your university email"
                value="<?php echo htmlspecialchars($Email); ?>">

            <p id="EmailError" class="error-message"><?php echo htmlspecialchars($EmailError); ?></p>

            <label for="login-password">Password</label>
            <input
                type="password"
                id="login-password"
                name="MemberPassword"
                placeholder="Enter your password">

            <p id="PasswordError" class="error-message"><?php echo htmlspecialchars($PasswordError); ?></p>

            <div class="terms">
                <input
                    type="checkbox"
                    id="RememberMe"
                    name="RememberMe"
                    value="Yes"
                    <?php if ($Remember) {
                    	echo "checked";
                    } ?>>
                <label for="RememberMe">Remember Me</label>
            </div>

            <p id="LoginMessage" class="error-message"><?php echo htmlspecialchars($Message); ?></p>

            <button type="submit">Login</button>

        </form>

        <p class="bottom-text">
            Don't have an account?
            <a href="registration_page.php">Register Here</a>
            |
            <a href="../../../index.html">Home</a>
        </p>

    </div>

</body>
</html>

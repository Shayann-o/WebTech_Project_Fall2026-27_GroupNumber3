
<?php include "../../../Controller/treasurer/LoginController.php"; ?>

<!doctype html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8" />
        <title>Treasurer Login</title>
        <link rel="stylesheet" href="../../Design/style.css" />
        <script src="../../js/pages/treasurer/login.js"></script>
    </head>

    <body>
        <div class="treasurer-login-header">
            <h1>Club<span style="color: #db2775">Kit</span></h1>
            <h3>Treasurer Login</h3>
        </div>

        <div class="topnav">
            <a href="../../../index.html">Home</a>
            <a href="./login.php" class="active">Login</a>
            <a href="./registration.php">Registration</a>
        </div>

        <p id="demotext"></p>

        <form method="POST" action="">
            <fieldset class="login-fieldset">
                <legend>Treasurer Account Login</legend>

                <table>
                    <tr>
                        <td>
                            <label for="TreasurerEmail">
                                University Email:
                            </label>
                        </td>

                        <td>
                            <input
                                type="email"
                                id="TreasurerEmail"
                                name="TreasurerEmail"
                                placeholder="Enter your university email"
                                value="<?php echo htmlspecialchars($Email); ?>"
                            />

                            <p id="EmailError">
                                <?php echo $EmailError; ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="TreasurerPassword">Password:</label>
                        </td>

                        <td>
                            <input
                                type="password"
                                id="TreasurerPassword"
                                name="TreasurerPassword"
                                placeholder="Enter your password"
                            />

                            <p id="PasswordError">
                                <?php echo $PasswordError; ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="RememberMe">Remember Me:</label>
                        </td>

                        <td>
                            <input
                                type="checkbox"
                                id="RememberMe"
                                name="RememberMe"
                                value="Yes"
                                <?php if ($Remember) {
                                	echo "checked";
                                } ?>
                            />
                        </td>
                    </tr>
                </table>
            </fieldset>

            <br />

            <input type="submit" id="login-submit" value="Login" />
            <input type="reset" id="login-reset" value="Clear" />
        </form>

        <p id="LoginMessage">
            <?php echo $Message; ?>
        </p>

        <div class="test-account">
            <h4>Sample Login Credentials</h4>
            <p>treasurer@clubkit.edu</p>
            <p>treasurer123</p>
        </div>

        <div class="footer">
            <p>
                &copy; 2026 ClubKit. Connecting Students Through Clubs &
                Activities. All Rights Reserved.
            </p>
        </div>
    </body>
</html>

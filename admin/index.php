<?php include_once "../components/auth.php";
// ALREADY LOGGED IN AS ADMIN 
if (isset($_SESSION["user_id"]) && ($_SESSION["role"] ?? "") === "admin") {
    header("Location: dashboard.php");
    exit;
}
$a = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["admin_login"])) {
    $x = trim($_POST["email"]);
    $y = $_POST["password"];
    // CHECK ADMIN ACCOUNT    
    $b = $connection->prepare("SELECT id, username, email, password, role         FROM users         WHERE email = ? AND role = 'admin'");
    $b->bind_param("s", $x);
    $b->execute();
    $c = $b->get_result();
    if ($d = $c->fetch_assoc()) {
        if (password_verify($y, $d["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $d["id"];
            $_SESSION["username"] = $d["username"];
            $_SESSION["email"] = $d["email"];
            $_SESSION["role"] = $d["role"];
            header("Location: dashboard.php");
            exit;
        } else {
            $a = "Invalid email or password.";
        }
    } else {
        $a = "Invalid email or password.";
    }
    $b->close();
}  ?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | BodyVault</title>

    <link rel="icon" href="../images/bb-jolly-roger.gif">

    <?php include "components/css.php"; ?>

</head>

<body class="admin__body admin__login">

    <div class="login__wrap">

        <div class="auth__card">

            <div class="auth__intro">

                <span class="auth__icon">
                    <i class="ri-home-smile-line"></i>
                </span>

                <h3>Admin login</h3>

                <p>Sign in to manage the store</p>

            </div>

            <?php if ($a !== "") { ?>

                <p><?php echo htmlspecialchars($a); ?></p>

            <?php } ?>

            <form action="" method="post" class="auth__form">

                <div class="auth__field">

                    <label for="email">Email</label>

                    <div class="auth__input">

                        <i class="ri-mail-line"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="box"
                            placeholder="Enter your email"
                            required>

                    </div>

                </div>

                <div class="auth__field">

                    <label for="password">Password</label>

                    <div class="auth__input">

                        <i class="ri-lock-2-line"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="box"
                            placeholder="Enter password"
                            required>

                    </div>

                </div>

                <button type="submit" name="admin_login" class="admin__btn login__submit">

                    <i class="ri-login-box-line"></i> Login Now

                </button>

            </form>

        </div>

    </div>

</body>

</html>
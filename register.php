<?php
session_start();

include "components/connection.php";

$a = "";
$type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["click"])) {

    // BLOCK REGISTRATION IF ALREADY AUTHENTICATED
    if (isset($_SESSION["user_id"])) {

        $_SESSION["flash"] = [
            "message" => "LOG OUT FIRST TO CREATE YOUR DAMN NEW ACCOUNT.",
            "type" => "error"
        ];

        header("Location: register.php");
        exit;
    }

    $x = trim($_POST["username"]);
    $y = trim($_POST["email"]);
    $z = $_POST["password"];
    $b = $_POST["confirm_password"];

    if (!filter_var($y, FILTER_VALIDATE_EMAIL)) {
        $a = "Invalid email address.";
        $type = "error";

    } elseif ($z !== $b) {
        $a = "Passwords do not match.";
        $type = "error";

    } elseif (strlen($z) < 8) {
        $a = "Password must contain at least 8 characters.";
        $type = "error";

    } elseif (!preg_match('/[A-Z]/', $z)) {
        $a = "Password must contain at least one uppercase letter.";
        $type = "error";

    } elseif (!preg_match('/[^A-Za-z0-9]/', $z)) {
        $a = "Password must contain at least one special character.";
        $type = "error";

    } else {

        $c = $connection->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $c->bind_param("s", $y);
        $c->execute();

        $d = $c->get_result();

        if ($d->num_rows > 0) {

            $a = "This email is already registered.";
            $type = "error";

        } else {

            $e = password_hash($z, PASSWORD_DEFAULT);

            $f = $connection->prepare(
                "INSERT INTO users (username, email, password, role)
                VALUES (?, ?, ?, 'customer')"
            );

            $f->bind_param("sss", $x, $y, $e);

            if ($f->execute()) {
                $a = "Account created successfully! You can now log in.";
                $type = "success";
            } else {
                $a = "Registration failed. Please try again.";
                $type = "error";
            }

            $f->close();
        }

        $c->close();
    }

    $_SESSION["flash"] = [
        "message" => $a,
        "type" => $type
    ];

    header("Location: register.php");
    exit;
}

$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Identity | BodyVault</title>
    <link rel="icon" href="images/bb-jolly-roger.gif">
    <?php include "components/css.php"; ?>
</head>

<body>

<?php include "components/header.php"; ?>
<?php include "components/navbar.php"; ?>

<?php if ($flash) { ?>
    <div class="auth__toast auth__toast--<?php echo htmlspecialchars($flash['type']); ?>" id="auth_toast">
        <span class="auth__toast__icon">
            <?php echo $flash['type'] == "success" ? "✔" : "✕"; ?>
        </span>

        <div class="auth__toast__content">
            <h3>
                <?php
                echo htmlspecialchars(
                    $flash['title'] ?? ($flash['type'] == "success" ? "ACCOUNT CREATED" : "REGISTRATION ERROR")
                );
                ?>
            </h3>

            <p><?php echo htmlspecialchars($flash['message']); ?></p>
        </div>

        <button type="button" id="toast_close">&times;</button>
    </div>
<?php } ?>

<section class="heading">
    <h3>registration</h3>
    <p><a href="index.php">home</a> / <span>register</span></p>
</section>

<section class="auth">
    <div class="auth__card auth__card--split">

        <div class="auth__visual">

            <div class="auth__intro">
                <h3>BODYVAULT</h3>
                <p>UNDERGROUND MARKET</p>
            </div>

            <div class="auth__stamp">
                <span>NEW RECORD</span>
                <span>NO. 005</span>
            </div>

            <img src="images/spinning-skull.gif" alt="Registration illustration" width="420" height="420" loading="lazy">

            <div class="auth__meta">
                <h3>IDENTITY ENROLLMENT</h3>
                <p>REGISTRATION: <span>OPEN</span></p>
                <p>ACCESS: <span>RESTRICTED</span></p>
                <p>VERIFICATION: <span>REQUIRED</span></p>
            </div>

            <div class="auth__warning">
                <span>WARNING: IRREVERSIBLE ENTRY</span>
                <p>ENTER AT YOUR OWN RISK.</p>
            </div>

        </div>

        <div class="auth__content">

            <div class="auth__intro">
                <span class="auth__icon"><i class="ri-user-add-line"></i></span>
                <h3>CREATE IDENTITY</h3>
                <p>NEW PERSONNEL REGISTRATION</p>
            </div>

            <form action="" method="post" class="auth__form">

                <div class="auth__field">
                    <label for="username">Username</label>
                    <div class="auth__input">
                        <i class="ri-user-line"></i>
                        <input type="text" id="username" placeholder="Choose an identity" name="username" class="box" required>
                    </div>
                </div>

                <div class="auth__field">
                    <label for="email">Email Address</label>
                    <div class="auth__input">
                        <i class="ri-mail-line"></i>
                        <input type="email" id="email" placeholder="Enter your email" name="email" class="box" required>
                    </div>
                </div>

                <div class="auth__field">
                    <label for="password">Access Key</label>
                    <div class="auth__input">
                        <i class="ri-lock-2-line"></i>
                        <input type="password" id="password" placeholder="Create an access key" name="password" class="box" required>
                    </div>
                </div>

                <div class="auth__field">
                    <label for="confirm_password">Confirm Access Key</label>
                    <div class="auth__input">
                        <i class="ri-lock-password-line"></i>
                        <input type="password" id="confirm_password" placeholder="Repeat your access key" name="confirm_password" class="box" required>
                    </div>
                </div>

                <div class="auth__rules" id="auth_rules">
                    <p id="rule_length">At least 8 characters</p>
                    <p id="rule_upper">At least one uppercase letter</p>
                    <p id="rule_special">At least one special character</p>
                    <p id="rule_match">Passwords must match</p>
                </div>

                <input type="submit" value="Register Identity" name="click" class="btn">

                <p class="auth__switch">
                    Already registered? <a href="login.php">Authenticate</a>
                </p>

            </form>

            <div class="auth__status">
                <p>SYSTEM STATUS: <span>REGISTRATION OPEN</span></p>
                <p>ENCRYPTION: <span>ACTIVE</span></p>
            </div>

        </div>

    </div>
</section>

<?php include "components/footer.php"; ?>
<?php include "components/js.php"; ?>

<script>
    const x = document.getElementById("password");
    const y = document.getElementById("confirm_password");
    const a = document.getElementById("auth_rules");

    x.addEventListener("focus", function () {
        a.style.display = "block";
    });

    y.addEventListener("focus", function () {
        a.style.display = "block";
    });

    function f() {
        const b = x.value;
        const c = y.value;

        document.getElementById("rule_length").classList.toggle(
            "is_valid", b.length >= 8
        );

        document.getElementById("rule_upper").classList.toggle(
            "is_valid", /[A-Z]/.test(b)
        );

        document.getElementById("rule_special").classList.toggle(
            "is_valid", /[^A-Za-z0-9]/.test(b)
        );

        document.getElementById("rule_match").classList.toggle(
            "is_valid", c.length > 0 && b === c
        );
    }

    x.addEventListener("input", f);
    y.addEventListener("input", f);

    // TOAST NOTIFICATION
    const toast = document.getElementById("auth_toast");
    const close = document.getElementById("toast_close");

    if (toast) {

        const timer = setTimeout(function () {
            toast.classList.add("auth__toast--hide");
        }, 5000);

        close.addEventListener("click", function () {
            clearTimeout(timer);
            toast.classList.add("auth__toast--hide");
        });

        toast.addEventListener("transitionend", function () {
            if (toast.classList.contains("auth__toast--hide")) {
                toast.remove();
            }
        });
    }
</script>

</body>
</html>
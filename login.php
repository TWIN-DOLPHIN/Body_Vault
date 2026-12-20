<?php
include "components/auth.php";

$a = "";
$type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login"])) {

    // BLOCK LOGIN IF ALREADY AUTHENTICATED
    if (isset($_SESSION["user_id"])) {

        $_SESSION["flash"] = [
            "message" => "LOG OUT FIRST TO LOGIN ANOTHER ACCOUNT.",
            "type" => "error",
            "title" => "SESSION ACTIVE"
        ];

        header("Location: login.php");
        exit;
    }

    $x = trim($_POST["email"]);
    $y = $_POST["password"];

    $b = $connection->prepare(
        "SELECT id, username, email, password, role
        FROM users WHERE email = ?"
    );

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

            // Remember this device
            if (isset($_POST["remember"])) {

                $e = bin2hex(random_bytes(16));
                $f = bin2hex(random_bytes(32));

                $g = hash("sha256", $f);

                $h = date("Y-m-d H:i:s", time() + (30 * 24 * 60 * 60));

                // Remove previous token from this browser
                if (isset($_COOKIE["remember_device"])) {

                    $i = explode(":", $_COOKIE["remember_device"]);

                    if (count($i) == 2) {

                        $j = $connection->prepare(
                            "DELETE FROM remember_tokens WHERE selector = ?"
                        );

                        $j->bind_param("s", $i[0]);
                        $j->execute();
                        $j->close();
                    }
                }

                $k = $connection->prepare(
                    "INSERT INTO remember_tokens
                    (user_id, selector, token_hash, expires_at)
                    VALUES (?, ?, ?, ?)"
                );

                $k->bind_param("isss", $d["id"], $e, $g, $h);
                $k->execute();
                $k->close();

                setcookie(
                    "remember_device",
                    $e . ":" . $f,
                    [
                        "expires" => time() + (30 * 24 * 60 * 60),
                        "path" => "/",
                        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                        "httponly" => true,
                        "samesite" => "Lax"
                    ]
                );
            } else {

                // Remove an old remembered device
                if (isset($_COOKIE["remember_device"])) {

                    $i = explode(":", $_COOKIE["remember_device"]);

                    if (count($i) == 2) {

                        $j = $connection->prepare(
                            "DELETE FROM remember_tokens WHERE selector = ?"
                        );

                        $j->bind_param("s", $i[0]);
                        $j->execute();
                        $j->close();
                    }

                    setcookie(
                        "remember_device",
                        "",
                        [
                            "expires" => time() - 3600,
                            "path" => "/",
                            "httponly" => true,
                            "samesite" => "Lax"
                        ]
                    );
                }
            }

            $a = "Welcome back! Authentication successful.";
            $type = "success";

        } else {

            $a = "Invalid email or password. Please try again.";
            $type = "error";
        }

    } else {

        $a = "Invalid email or password. Please try again.";
        $type = "error";
    }

    $b->close();

    $_SESSION["flash"] = [
        "message" => $a,
        "type" => $type
    ];

    header("Location: login.php");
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
    <title>Login | BodyVault</title>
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
                <?php echo htmlspecialchars(
                    $flash['title'] ?? ($flash['type'] == "success" ? "ACCESS GRANTED" : "ACCESS DENIED")
                ); ?>
            </h3>

            <p><?php echo htmlspecialchars($flash['message']); ?></p>

        </div>

        <button type="button" id="toast_close">&times;</button>

    </div>
<?php } ?>

<section class="heading">
    <h3>Restricted Access</h3>
    <p><a href="index.php">home</a> / <span>login</span></p>
</section>

<section class="auth">
    <div class="auth__card auth__card--split">

        <div class="auth__visual">

            <div class="auth__intro">
                <h3>BODYVAULT</h3>
                <p>UNDERGROUND MARKET</p>
            </div>

            <div class="auth__stamp">
                <span>CLASSIFIED RECORD</span>
                <span>NO. 004</span>
            </div>

            <img src="images/ssping_skull.gif"
                alt="Classified inventory"
                width="420"
                height="420"
                loading="lazy">

            <div class="auth__meta">
                <h3>PREMIUM INVENTORY</h3>
                <p>STATUS: <span>AVAILABLE</span></p>
                <p>ACCESS LEVEL: <span>VIP</span></p>
            </div>

            <div class="auth__warning">
                <span>AUTHORIZED PERSONNEL ONLY</span>
                <p>WE KNOW YOU'RE HERE.</p>
            </div>

        </div>

        <div class="auth__content">

            <div class="auth__intro">
                <span class="auth__icon">
                    <i class="ri-shield-keyhole-line"></i>
                </span>

                <h3>RESTRICTED ACCESS</h3>
                <p>IDENTITY VERIFICATION REQUIRED</p>
                <p>Welcome back, stranger.</p>
            </div>

            <form action="" method="post" class="auth__form">

                <div class="auth__field">
                    <label for="email">Email Address</label>

                    <div class="auth__input">
                        <i class="ri-mail-line"></i>

                        <input type="email"
                            id="email"
                            placeholder="Enter your registered identity"
                            name="email"
                            class="box"
                            required>
                    </div>
                </div>

                <div class="auth__field">
                    <label for="password">Access Key</label>

                    <div class="auth__input">
                        <i class="ri-lock-2-line"></i>

                        <input type="password"
                            id="password"
                            placeholder="Enter your password"
                            name="password"
                            class="box"
                            required>
                    </div>
                </div>

                <div class="auth__row">
                    <label class="remember" for="remember-me">

                        <input type="checkbox"
                            name="remember"
                            id="remember-me">

                        <span>Remember this device</span>

                    </label>
                </div>

                <input type="submit"
                    value="Authenticate"
                    name="login"
                    class="btn">

                <p class="auth__switch">
                    Not registered?
                    <a href="register.php">Request an account</a>
                </p>

            </form>

            <div class="auth__status">
                <p>SYSTEM STATUS: <span>OPERATIONAL</span></p>
                <p>ENCRYPTION: <span>ACTIVE</span></p>
            </div>

        </div>

    </div>
</section>

<?php include "components/footer.php"; ?>
<?php include "components/js.php"; ?>

<script>
    const toast = document.getElementById("auth_toast");
    const close = document.getElementById("toast_close");

    if (toast) {

        const success = toast.classList.contains("auth__toast--success");

        const timer = setTimeout(function() {
            toast.classList.add("auth__toast--hide");
        }, 5000);

        close.addEventListener("click", function() {
            clearTimeout(timer);
            toast.classList.add("auth__toast--hide");
        });

        toast.addEventListener("transitionend", function() {
            if (toast.classList.contains("auth__toast--hide")) {
                toast.remove();
            }
        });

        if (success && !toast.querySelector("h3").textContent.includes("SESSION TERMINATED")) {
            setTimeout(function() {
                window.location.href = "index.php";
            }, 2500);
        }
    }
</script>

</body>

</html>
<?php
include "components/auth.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["send"])) {

    $x = trim($_POST["name"]);
    $y = trim($_POST["phone"]);
    $z = trim($_POST["email"]);
    $c = trim($_POST["subject"] ?? "");
    $b = trim($_POST["message"]);

    $a = "";
    $type = "";
    $title = "";

    if (!filter_var($z, FILTER_VALIDATE_EMAIL)) {

        $a = "Invalid email address.";
        $type = "error";
        $title = "TRANSMISSION FAILED";
    } else {

        $stmt = $connection->prepare(
            "INSERT INTO contacts (name, phone, email, subject, message)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("sssss", $x, $y, $z, $c, $b);

        if ($stmt->execute()) {
           $a = "Thank you for contacting us!\nWe hope you're stepping on sh*t! :3";
            $type = "success";
            $title = "MESSAGE SENT";
        } else {

            $a = "Transmission failed. Please try again.";
            $type = "error";
            $title = "TRANSMISSION FAILED";
        }

        $stmt->close();
    }

    $_SESSION["flash"] = [
        "message" => $a,
        "type" => $type,
        "title" => $title
    ];

    header("Location: contact.php");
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
    <title>Contact | BodyVault</title>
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
                <h3><?php echo htmlspecialchars($flash['title']); ?></h3>
               <p><?php echo nl2br(htmlspecialchars($flash['message'])); ?></p>
            </div>

            <button type="button" id="toast_close">&times;</button>

        </div>
    <?php } ?>

    <section class="contact__header">
        <span>BODYVAULT // COMMUNICATION DIVISION</span>
        <h1>CONTACT TERMINAL</h1>
        <p>SOME QUESTIONS SHOULD REMAIN UNASKED.</p>
        <small>COMMUNICATION IS PERMITTED. TRUST IS NOT GUARANTEED.</small>
    </section>

    <div class="contact">
        <div class="contact__info">

            <div class="contact__title">
                <span>DIRECTORY // 001</span>
                <h3>CONTACT DIRECTORY</h3>
                <p>AUTHORIZED CHANNELS ONLY</p>
            </div>

            <div class="contact__detail">
                <span>[ 01 ] LOCATION</span>
                <p>Times City, Jewellery Mall, Level-4, A405, A406, Yangon 22202</p>
            </div>

            <div class="contact__detail">
                <span>[ 02 ] PHONE NUMBER</span>
                <p>+95 975301XXXX</p>
                <p>+95 𝟵𝟰XXXXXXXX</p>
            </div>

            <div class="contact__detail">
                <span>[ 03 ] EMAIL ADDRESS</span>
                <p>codedbydaniel@gmail.com</p>
                <p>elonmuskzukersteve@yahoo.com</p>
            </div>

            <div class="contact__detail">
                <span>[ 04 ] OPERATIONAL STATUS</span>
                <p class="contact__status">● AVAILABLE</p>
            </div>

            <div class="contact__warning">
                "We are always watching. Mostly the inbox."
            </div>

        </div>

        <form action="" method="post">

            <div class="contact__title">
                <span>TRANSMISSION // 002</span>
                <h3>TRANSMISSION TERMINAL</h3>
                <p>SUBMIT YOUR COMMUNICATION REQUEST</p>
            </div>

            <span>IDENTIFICATION</span>
            <input type="text" name="name" class="box"
                placeholder="Enter your name..." required>

            <span>CONTACT NUMBER</span>
            <input type="tel" name="phone" class="box"
                placeholder="Enter your number..."
                pattern="[0-9]{7,}"
                inputmode="numeric"
                title="Please enter digits only, at least 7."
                required>

            <span>EMAIL ADDRESS</span>
            <input type="email" name="email" class="box"
                placeholder="Enter your email..." required>

            <span>SUBJECT CATEGORY</span>
            <select name="subject" class="box" required>
                <option value="" selected disabled>Select a category...</option>
                <option value="Product Inquiry">Product Inquiry</option>
                <option value="Pre-order Request">Pre-order Request</option>
                <option value="Product Availability">Product Availability</option>
                <option value="Payment Inquiry">Payment Inquiry</option>
                <option value="Suggestions & Feedback">Suggestions & Feedback</option>
                <option value="Partnership">Partnership</option>
                <option value="General Inquiry">General Inquiry</option>
                <option value="Other">Other</option>
            </select>

            <span>MESSAGE</span>
            <textarea name="message" class="box" cols="30" rows="10"
                placeholder="Write your message..." required></textarea>

            <input type="submit" name="send"
                value="TRANSMIT MESSAGE" class="btn">

            <small class="contact__note">
                TRANSMISSION ENCRYPTION: ACTIVE
            </small>

        </form>
    </div>

    <div class="contact__location">

        <div class="contact__title">
            <span>FACILITY DATA // 003</span>
            <h3>FACILITY LOCATION</h3>
            <p>HEADQUARTERS // LOCATION RECORD</p>
        </div>

        <iframe class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3630.231665989259!2d96.12591397492106!3d16.816300883976822!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c195cb45d53d97%3A0xfc46de3d4f2e4df7!2sPage%20Myanmar(Web%20Engineer%2C%20Programming%20On%20Job%20Training)!5e1!3m2!1sen!2smm!4v1795510653065!5m2!1sen!2smm"
            width="600" height="450" allowfullscreen="" loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin"></iframe>

        <p>LOCATION DATA MAY BE INACCURATE.</p>

    </div>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

    <script>
        const toast = document.getElementById("auth_toast");
        const close = document.getElementById("toast_close");

        if (toast) {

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
        }
    </script>

</body>

</html>
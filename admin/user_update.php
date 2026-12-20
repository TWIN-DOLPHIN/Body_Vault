<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";
$mode = "update";
$error = "";
$a = ["username" => "", "email" => "", "role" => "customer"];
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ("update" === "update") {
    if (!$id) {
        header("Location: users.php");
        exit;
    }
    $q = $connection->prepare("SELECT id,username,email,role FROM users WHERE id=?");
    $q->bind_param("i", $id);
    $q->execute();
    $a = $q->get_result()->fetch_assoc();
    $q->close();
    if (!$a) {
        header("Location: users.php");
        exit;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!admin_check_token()) {
        $error = "Security token expired.";
    } else {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        $a = array_merge($a, $_POST);
        try {
            $name = trim($_POST["username"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $role = $_POST["role"] ?? "customer";
            $pass = $_POST["password"] ?? "";
            $confirm = $_POST["confirm_password"] ?? "";
            if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($role, ["customer", "admin"], true)) throw new RuntimeException("Check username, email and account type.");
            $id_for_check = (int)($id ?? 0);
            $q = $connection->prepare("SELECT id FROM users WHERE email=? AND id<>?");
            $q->bind_param("si", $email, $id_for_check);
            $q->execute();
            if ($q->get_result()->num_rows) throw new RuntimeException("That email is already registered.");
            $q->close();
            if ("update" === "create") {
                if (strlen($pass) < 8 || $pass !== $confirm) throw new RuntimeException("Password must be at least 8 characters and both passwords must match.");
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $q = $connection->prepare("INSERT INTO users (username,email,password,role) VALUES (?,?,?,?)");
                $q->bind_param("ssss", $name, $email, $hash, $role);
            } else {
                if ($id === (int)$_SESSION["user_id"] && $role !== "admin") throw new RuntimeException("You cannot remove your own administrator access.");
                if ($pass !== "") {
                    if (strlen($pass) < 8 || $pass !== $confirm) throw new RuntimeException("New password must be at least 8 characters and match confirmation.");
                    $hash = password_hash($pass, PASSWORD_DEFAULT);
                    $q = $connection->prepare("UPDATE users SET username=?,email=?,role=?,password=? WHERE id=?");
                    $q->bind_param("ssssi", $name, $email, $role, $hash, $id);
                } else {
                    $q = $connection->prepare("UPDATE users SET username=?,email=?,role=? WHERE id=?");
                    $q->bind_param("sssi", $name, $email, $role, $id);
                }
            }
            if (!$q->execute()) throw new RuntimeException("Database operation failed.");
            $q->close();
            admin_flash("User record saved.");
            header("Location: users.php");
            exit;
        } catch (Throwable $e) {
            $error = $e->getMessage();
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif"><?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell"><?php include "components/sidebar.php"; ?><div class="admin__main"><?php include "components/topbar.php"; ?><main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <h3>user record</h3><a href="users.php" class="admin__btn sm ghost">back to list</a>
                    </div>
                    <div class="panel__body">
                        <div class="auth__card form__card">
                            <div class="auth__intro"><span class="auth__icon"><i class="ri-edit-box-line"></i></span>
                                <h3>Account details</h3>
                            </div><?php if (!empty($error)): ?><p style="color:#d77;margin-bottom:1.5rem;"><?= admin_e($error) ?></p><?php endif; ?><form method="post" enctype="multipart/form-data" class="auth__form"><input type="hidden" name="csrf_token" value="<?= admin_e(admin_token()) ?>">
                                <div class="auth__field"><label for="username">Username</label>
                                    <div class="auth__input"><input type="text" id="username" name="username" class="box" value="<?= admin_e($a["username"] ?? "") ?>" placeholder="Username" required></div>
                                </div>
                                <div class="auth__field"><label for="email">Email</label>
                                    <div class="auth__input"><input type="email" id="email" name="email" class="box" value="<?= admin_e($a["email"] ?? "") ?>" placeholder="Email" required></div>
                                </div>
                                <div class="auth__field"><label for="role">Account type</label>
                                    <div class="auth__input"><select id="role" name="role" class="box" required><?php foreach (["customer", "admin"] as $v): ?><option value="<?= $v ?>" <?= (($a["role"] ?? "customer") === $v) ? "selected" : "" ?>><?= ucfirst($v) ?></option><?php endforeach; ?></select></div>
                                </div>
                                <div class="auth__field"><label for="password">New password (optional)</label>
                                    <div class="auth__input"><input type="password" id="password" name="password" class="box" placeholder="New password (optional)"></div>
                                </div>
                                <div class="auth__field"><label for="confirm_password">Confirm new password</label>
                                    <div class="auth__input"><input type="password" id="confirm_password" name="confirm_password" class="box" placeholder="Confirm new password"></div>
                                </div><input type="hidden" name="id" value="<?= (int)$id ?>"><button type="submit" class="admin__btn"><i class="ri-save-line"></i> Save record</button>
                            </form>
                        </div>
                    </div>
                </div>
            </main><?php include "components/footer.php"; ?></div>
    </div><?php include "components/js.php"; ?>
</body>

</html>
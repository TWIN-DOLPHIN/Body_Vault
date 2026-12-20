<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";
$mode = "update";
$error = "";
$a = ["name" => "", "position" => "", "category" => "Staff"];
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ("update" === "update") {
    if (!$id) {
        header("Location: team.php");
        exit;
    }
    $q = $connection->prepare("SELECT * FROM team WHERE id=?");
    $q->bind_param("i", $id);
    $q->execute();
    $a = $q->get_result()->fetch_assoc();
    $q->close();
    if (!$a) {
        header("Location: team.php");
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
            $name = trim($_POST["name"] ?? "");
            $position = trim($_POST["position"] ?? "");
            $category = $_POST["category"] ?? "";
            if ($name === "" || $position === "" || !in_array($category, ["Chief", "Staff"], true)) throw new RuntimeException("Complete the required fields.");
            $image = admin_upload("image", $a["image"] ?? "");
            if ("update" === "create" && $image === "") throw new RuntimeException("Please choose a profile image.");
            if ("update" === "create") {
                $q = $connection->prepare("INSERT INTO team (name,position,category,image) VALUES (?,?,?,?)");
                $q->bind_param("ssss", $name, $position, $category, $image);
            } else {
                $q = $connection->prepare("UPDATE team SET name=?,position=?,category=?,image=? WHERE id=?");
                $q->bind_param("ssssi", $name, $position, $category, $image, $id);
            }
            if (!$q->execute()) throw new RuntimeException("Database operation failed.");
            $q->close();
            admin_flash("Personnel record saved.");
            header("Location: team.php");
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
    <title>Update Personnel | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif"><?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell"><?php include "components/sidebar.php"; ?><div class="admin__main"><?php include "components/topbar.php"; ?><main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <h3>personnel record</h3><a href="team.php" class="admin__btn sm ghost">back to list</a>
                    </div>
                    <div class="panel__body">
                        <div class="auth__card form__card">
                            <div class="auth__intro"><span class="auth__icon"><i class="ri-edit-box-line"></i></span>
                                <h3>Personnel file</h3>
                            </div><?php if (!empty($error)): ?><p style="color:#d77;margin-bottom:1.5rem;"><?= admin_e($error) ?></p><?php endif; ?><form method="post" enctype="multipart/form-data" class="auth__form"><input type="hidden" name="csrf_token" value="<?= admin_e(admin_token()) ?>">
                                <div class="auth__field"><label for="name">Name</label>
                                    <div class="auth__input"><input type="text" id="name" name="name" class="box" value="<?= admin_e($a["name"] ?? "") ?>" placeholder="Name" required></div>
                                </div>
                                <div class="auth__field"><label for="position">Position</label>
                                    <div class="auth__input"><input type="text" id="position" name="position" class="box" value="<?= admin_e($a["position"] ?? "") ?>" placeholder="Position" required></div>
                                </div>
                                <div class="auth__field"><label for="category">Category</label>
                                    <div class="auth__input"><select id="category" name="category" class="box" required><?php foreach (["Chief", "Staff"] as $v): ?><option value="<?= $v ?>" <?= (($a["category"] ?? "") === $v) ? "selected" : "" ?>><?= $v ?></option><?php endforeach; ?></select></div>
                                </div><?php if (!empty($a["image"])): ?><img src="<?= admin_e(admin_image($a["image"])) ?>" alt="Current image" style="width:7rem;height:7rem;object-fit:cover;margin-bottom:1rem;"><?php endif; ?><div class="auth__field"><label for="image">Image</label>
                                    <div class="auth__input"><input type="file" id="image" name="image" class="box"></div>
                                </div><input type="hidden" name="id" value="<?= (int)$id ?>"><button type="submit" class="admin__btn"><i class="ri-save-line"></i> Save record</button>
                            </form>
                        </div>
                    </div>
                </div>
            </main><?php include "components/footer.php"; ?></div>
    </div><?php include "components/js.php"; ?>
</body>

</html>
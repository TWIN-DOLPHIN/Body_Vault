<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";
$mode = "update";
$error = "";
$a = ["title" => "", "author" => "", "classification" => "CLASSIFIED", "status" => "Draft", "description" => "", "content" => ""];
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ("update" === "update") {
    if (!$id) {
        header("Location: blog.php");
        exit;
    }
    $q = $connection->prepare("SELECT * FROM blogs WHERE id=?");
    $q->bind_param("i", $id);
    $q->execute();
    $a = $q->get_result()->fetch_assoc();
    $q->close();
    if (!$a) {
        header("Location: blog.php");
        exit;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!admin_check_token()) {
        $error = "Security token expired. Refresh and try again.";
    } else {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        $a = array_merge($a, $_POST);
        try {
            $title = trim($_POST["title"] ?? "");
            $author = trim($_POST["author"] ?? "");
            $class = $_POST["classification"] ?? "";
            $status = $_POST["status"] ?? "Draft";
            $desc = trim($_POST["description"] ?? "");
            $content = trim($_POST["content"] ?? "");
            if ($title === "" || $author === "" || $content === "" || !in_array($status, ["Published", "Draft"], true)) throw new RuntimeException("Complete the required fields.");
            $image = admin_upload("image", $a["image"] ?? "");
            if ("update" === "create" && $image === "") throw new RuntimeException("Please choose an archive image.");
            if ("update" === "create") {
                $q = $connection->prepare("INSERT INTO blogs (title,author,classification,status,image,description,content,created_at) VALUES (?,?,?,?,?,?,?,NOW())");
                $q->bind_param("sssssss", $title, $author, $class, $status, $image, $desc, $content);
            } else {
                $q = $connection->prepare("UPDATE blogs SET title=?,author=?,classification=?,status=?,image=?,description=?,content=? WHERE id=?");
                $q->bind_param("sssssssi", $title, $author, $class, $status, $image, $desc, $content, $id);
            }
            if (!$q->execute()) throw new RuntimeException("Database operation failed.");
            $q->close();
            admin_flash("Archive saved successfully.");
            header("Location: blog.php");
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
    <title>Update Archive | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif"><?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell"><?php include "components/sidebar.php"; ?><div class="admin__main"><?php include "components/topbar.php"; ?><main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <h3>archive record</h3><a href="blog.php" class="admin__btn sm ghost">back to list</a>
                    </div>
                    <div class="panel__body">
                        <div class="auth__card form__card">
                            <div class="auth__intro"><span class="auth__icon"><i class="ri-edit-box-line"></i></span>
                                <h3>Archive file</h3>
                            </div><?php if (!empty($error)): ?><p style="color:#d77;margin-bottom:1.5rem;"><?= admin_e($error) ?></p><?php endif; ?><form method="post" enctype="multipart/form-data" class="auth__form"><input type="hidden" name="csrf_token" value="<?= admin_e(admin_token()) ?>">
                                <div class="auth__field"><label for="title">Title</label>
                                    <div class="auth__input"><input type="text" id="title" name="title" class="box" value="<?= admin_e($a["title"] ?? "") ?>" placeholder="Title" required></div>
                                </div>
                                <div class="auth__field"><label for="author">Author</label>
                                    <div class="auth__input"><input type="text" id="author" name="author" class="box" value="<?= admin_e($a["author"] ?? "") ?>" placeholder="Author" required></div>
                                </div>
                                <div class="auth__field"><label for="classification">Classification</label>
                                    <div class="auth__input"><select id="classification" name="classification" class="box" required><?php foreach (["CLASSIFIED", "RESTRICTED", "CONFIDENTIAL", "INTERNAL"] as $v): ?><option value="<?= $v ?>" <?= (($a["classification"] ?? "") === $v) ? "selected" : "" ?>><?= $v ?></option><?php endforeach; ?></select></div>
                                </div>
                                <div class="auth__field"><label for="status">Status</label>
                                    <div class="auth__input"><select id="status" name="status" class="box" required><?php foreach (["Published", "Draft"] as $v): ?><option value="<?= $v ?>" <?= (($a["status"] ?? "Draft") === $v) ? "selected" : "" ?>><?= $v ?></option><?php endforeach; ?></select></div>
                                </div><?php if (!empty($a["image"])): ?><img src="<?= admin_e(admin_image($a["image"])) ?>" alt="Current image" style="width:7rem;height:7rem;object-fit:cover;margin-bottom:1rem;"><?php endif; ?><div class="auth__field"><label for="image">Image</label>
                                    <div class="auth__input"><input type="file" id="image" name="image" class="box"></div>
                                </div>
                                <div class="auth__field"><label for="description">Description</label>
                                    <div class="auth__input"><textarea id="description" name="description" class="box" placeholder="Description"><?= admin_e($a["description"] ?? "") ?></textarea></div>
                                </div>
                                <div class="auth__field"><label for="content">Content</label>
                                    <div class="auth__input"><textarea id="content" name="content" class="box" placeholder="Content"><?= admin_e($a["content"] ?? "") ?></textarea></div>
                                </div><input type="hidden" name="id" value="<?= (int)$id ?>"><button type="submit" class="admin__btn"><i class="ri-save-line"></i> Save record</button>
                            </form>
                        </div>
                    </div>
                </div>
            </main><?php include "components/footer.php"; ?></div>
    </div><?php include "components/js.php"; ?>
</body>

</html>
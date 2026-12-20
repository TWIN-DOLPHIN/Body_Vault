<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";
$mode = "update";
$error = "";
$a = ["name" => "", "price" => "", "stock" => "0", "category" => "VIP", "preorder_available" => 0, "tag" => "", "description" => ""];
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ("update" === "update") {
    if (!$id) {
        header("Location: products.php");
        exit;
    }
    $q = $connection->prepare("SELECT * FROM products WHERE id=?");
    $q->bind_param("i", $id);
    $q->execute();
    $a = $q->get_result()->fetch_assoc();
    $q->close();
    if (!$a) {
        header("Location: products.php");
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
            $name = trim($_POST["name"] ?? "");
            $price = (float)($_POST["price"] ?? -1);
            $stock = (int)($_POST["stock"] ?? -1);
            $category = $_POST["category"] ?? "";
            $tag = $_POST["tag"] ?? "";
            $preorder = (int)($_POST["preorder_available"] ?? 0);
            $desc = trim($_POST["description"] ?? "");
            if ($name === "" || $price < 0 || $stock < 0 || !in_array($category, ["VIP", "Regular"], true) || !in_array($tag, ["Exclusive", "VIP", "Premium", "Limited", "Classified", "New"], true) || !in_array($preorder, [0, 1], true)) throw new RuntimeException("Please check all required fields.");
            $image = admin_upload("image", $a["image"] ?? "");
            if ("update" === "create" && $image === "") throw new RuntimeException("Please choose a product image.");
            if ("update" === "create") {
                $q = $connection->prepare("INSERT INTO products (name,price,stock,category,image,tag,description,preorder_available) VALUES (?,?,?,?,?,?,?,?)");
                $q->bind_param("sdissssi", $name, $price, $stock, $category, $image, $tag, $desc, $preorder);
            } else {
                $q = $connection->prepare("UPDATE products SET name=?,price=?,stock=?,category=?,image=?,tag=?,description=?,preorder_available=? WHERE id=?");
                $q->bind_param("sdissssii", $name, $price, $stock, $category, $image, $tag, $desc, $preorder, $id);
            }
            if (!$q->execute()) throw new RuntimeException("Database operation failed.");
            $q->close();
            admin_flash("Product saved successfully.");
            header("Location: products.php");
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
    <title>Update Product | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif"><?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell"><?php include "components/sidebar.php"; ?><div class="admin__main"><?php include "components/topbar.php"; ?><main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <h3>update product</h3><a href="products.php" class="admin__btn sm ghost">back to list</a>
                    </div>
                    <div class="panel__body">
                        <div class="auth__card form__card">
                            <div class="auth__intro"><span class="auth__icon"><i class="ri-edit-box-line"></i></span>
                                <h3>Product record</h3>
                            </div><?php if (!empty($error)): ?><p style="color:#d77;margin-bottom:1.5rem;"><?= admin_e($error) ?></p><?php endif; ?><form method="post" enctype="multipart/form-data" class="auth__form"><input type="hidden" name="csrf_token" value="<?= admin_e(admin_token()) ?>">
                                <div class="auth__field"><label for="name">Name</label>
                                    <div class="auth__input"><input type="text" id="name" name="name" class="box" value="<?= admin_e($a["name"] ?? "") ?>" placeholder="Name" required></div>
                                </div>
                                <div class="auth__field"><label for="price">Price</label>
                                    <div class="auth__input"><input type="number" id="price" name="price" class="box" value="<?= admin_e($a["price"] ?? "") ?>" placeholder="Price" required step="0.01" min="0"></div>
                                </div>
                                <div class="auth__field"><label for="stock">Stock</label>
                                    <div class="auth__input"><input type="number" id="stock" name="stock" class="box" value="<?= admin_e($a["stock"] ?? "") ?>" placeholder="Stock" required min="0"></div>
                                </div>
                                <div class="auth__field"><label for="category">Category</label>
                                    <div class="auth__input"><select id="category" name="category" class="box" required><?php foreach (["VIP", "Regular"] as $v): ?><option value="<?= $v ?>" <?= (($a["category"] ?? "") === $v) ? "selected" : "" ?>><?= $v ?> Inventory</option><?php endforeach; ?></select></div>
                                </div><?php if (!empty($a["image"])): ?><img src="<?= admin_e(admin_image($a["image"])) ?>" alt="Current image" style="width:7rem;height:7rem;object-fit:cover;margin-bottom:1rem;"><?php endif; ?><div class="auth__field"><label for="image">Image</label>
                                    <div class="auth__input"><input type="file" id="image" name="image" class="box"></div>
                                </div>
                                <div class="auth__field"><label for="tag">Tag</label>
                                    <div class="auth__input"><select id="tag" name="tag" class="box" required><?php foreach (["Exclusive", "VIP", "Premium", "Limited", "Classified", "New"] as $v): ?><option value="<?= $v ?>" <?= (($a["tag"] ?? "") === $v) ? "selected" : "" ?>><?= $v ?></option><?php endforeach; ?></select></div>
                                </div>
                                <div class="auth__field"><label for="preorder_available">Pre-order availability</label>
                                    <div class="auth__input"><select id="preorder_available" name="preorder_available" class="box">
                                            <option value="0" <?= ((int)($a["preorder_available"] ?? 0) === 0) ? "selected" : "" ?>>Unavailable</option>
                                            <option value="1" <?= ((int)($a["preorder_available"] ?? 0) === 1) ? "selected" : "" ?>>Available</option>
                                        </select></div>
                                </div>
                                <div class="auth__field"><label for="description">Description</label>
                                    <div class="auth__input"><textarea id="description" name="description" class="box" placeholder="Description"><?= admin_e($a["description"] ?? "") ?></textarea></div>
                                </div><input type="hidden" name="id" value="<?= (int)$id ?>"><button type="submit" class="admin__btn"><i class="ri-save-line"></i> Save record</button>
                            </form>
                        </div>
                    </div>
                </div>
            </main><?php include "components/footer.php"; ?></div>
    </div><?php include "components/js.php"; ?>
</body>

</html>
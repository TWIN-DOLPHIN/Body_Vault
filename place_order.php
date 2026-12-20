<?php include_once "components/auth.php";
    // LOGIN CHECK 
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
    // POST CHECK 
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: cart.php");
        exit;
    }
    $x = (int) $_SESSION["user_id"];
    // CHECK PAYMENT METHOD 
    $y = $_POST["payment_method"] ?? "";
    if (!in_array($y, ["BTC", "BNB"], true)) {
        header("Location: checkout.php");
        exit;
    }
    // FIXED DEMO EXCHANGE RATE 
    $z = ($y == "BNB") ? 20 : 1;
    try {
        // START DATABASE TRANSACTION     
        $connection->begin_transaction();
        // GET CUSTOMER CART     
        $a = $connection->prepare("SELECT             cart.product_id,             cart.quantity,             cart.is_preorder,             products.name,             products.price,             products.stock,             products.preorder_available         FROM cart         INNER JOIN products ON cart.product_id = products.id         WHERE cart.user_id = ?         FOR UPDATE");
        $a->bind_param("i", $x);
        $a->execute();
        $b = $a->get_result();
        $c = [];
        $d = 0;
        $has_regular = false;
        $has_preorder = false;
        // CHECK CART AND CALCULATE TOTAL    
        while ($e = $b->fetch_assoc()) {
            // CHECK QUANTITY         
            if ($e["quantity"] < 1) {
                throw new Exception("Invalid product quantity.");
            }
            // CHECK PRE-ORDER ITEM         
            if ($e["is_preorder"]) {
                if (!$e["preorder_available"]) {
                    throw new Exception("A pre-order product is no longer available.");
                }
                $has_preorder = true;
            } else {
                // CHECK REGULAR PRODUCT STOCK            
                if ($e["quantity"] > $e["stock"]) {
                    throw new Exception("Product stock is insufficient.");
                }
                $has_regular = true;
            }
            // CALCULATE SUBTOTAL        
            $e["subtotal"] = round((float) $e["price"] * (int) $e["quantity"],             8);
            $d += $e["subtotal"];
            $c[] = $e;
        }
        $a->close();
        // EMPTY CART CHECK    
        if (empty($c)) {
            throw new Exception("Your shopping cart is empty.");
        }
        // DETERMINE ORDER TYPE    
        if ($has_regular && $has_preorder) {
            $order_type = "mixed";
        } elseif ($has_preorder) {
            $order_type = "preorder";
        } else {
            $order_type = "regular";
        }
        // CALCULATE PAYMENT AMOUNT    
        $e = round($d * $z, 8);
        // CREATE ORDER     
        $a = $connection->prepare("INSERT INTO orders         (user_id, total_btc, status, order_type, preorder_status)         VALUES (?, ?, 'pending', ?, ?)");
        $preorder_status = $has_preorder ? "awaiting_release" : null;
        $a->bind_param("idss",         $x,         $d,         $order_type,         $preorder_status);
        $a->execute();
        $f = $connection->insert_id;
        $a->close();
        // SAVE ORDER ITEMS    
        $a = $connection->prepare("INSERT INTO order_items         (             order_id,             product_id,             product_name,             price_btc,             quantity,             subtotal_btc,             is_preorder         )         VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($c as $g) {
            $h = (int) $g["product_id"];
            $i = (string) $g["name"];
            $j = (float) $g["price"];
            $k = (int) $g["quantity"];
            $l = (float) $g["subtotal"];
            $m = (int) $g["is_preorder"];
            $a->bind_param("iisdidi",             $f,             $h,             $i,             $j,             $k,             $l,             $m);
            $a->execute();
        }
        $a->close();
        // CREATE PAYMENT RECORD    
        $a = $connection->prepare("INSERT INTO payments         (order_id, payment_method, amount, exchange_rate, payment_status)         VALUES (?, ?, ?, ?, 'pending')");
        $a->bind_param("isdd", $f, $y, $e, $z);
        $a->execute();
        $a->close();
        // CLEAR CUSTOMER CART    
        $a = $connection->prepare("DELETE FROM cart WHERE user_id = ?");
        $a->bind_param("i", $x);
        $a->execute();
        $a->close();
        // SAVE EVERYTHING     
        $connection->commit();
        // GO TO PAYMENT PAGE     
        header("Location: payment.php?order_id=" . $f);
        exit;
    } catch (Throwable $e) {
        // CANCEL DATABASE CHANGES     
        $connection->rollback();
        echo "Order Error: " . htmlspecialchars($e->getMessage());
    }  ?>
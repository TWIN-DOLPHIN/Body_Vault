<?php include_once "components/auth.php";
 // Check login 
 if (!isset($_SESSION["user_id"])) {     
     // AJAX response    
      if (         isset($_SERVER["HTTP_X_REQUESTED_WITH"]) &&         strtolower($_SERVER["HTTP_X_REQUESTED_WITH"]) === "xmlhttprequest"     ) {         http_response_code(401);         header("Content-Type: application/json");         echo json_encode([             "success" => false,             "message" => "Please log in to save products."         ]);         exit;     }      $_SESSION["flash"] = [         "message" => "Please log in to save products.",         "type" => "error",         "title" => "ACCESS REQUIRED"     ];      header("Location: login.php");     exit; }  
      // Check request type 
      $is_ajax = (     isset($_SERVER["HTTP_X_REQUESTED_WITH"]) &&     strtolower($_SERVER["HTTP_X_REQUESTED_WITH"]) === "xmlhttprequest" );  
      // Get submitted data 
      $x = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT); $y = $_POST["action"] ?? "";  
      // Function to return response 
      function f($x, $y, $is_ajax) {      if ($is_ajax) {         header("Content-Type: application/json");         echo json_encode([             "success" => false,             "message" => $x         ]);         exit;     }      $_SESSION["flash"] = [         "message" => $x,         "type" => "error",         "title" => "REQUEST FAILED"     ];      header("Location: shop.php");     exit; }  
      // Validate action and product ID 
      if (!$x || !in_array($y, ["favorite", "wishlist"], true)) {     f("Invalid request.", $y, $is_ajax); }  
      // Select table 
      if ($y === "favorite") {     $z = "favorites"; } else {     $z = "wishlist"; }  
      // Check product exists
       $a = $connection->prepare("SELECT id FROM products WHERE id = ?"); $a->bind_param("i", $x); $a->execute();  $b = $a->get_result(); $c = $b->fetch_assoc();  $a->close();  if (!$c) {     f("Product not found.", $y, $is_ajax); }  
       // Get user ID 
       $d = (int) $_SESSION["user_id"];  
       // Check whether product is already saved 
       $a = $connection->prepare(     "SELECT id FROM $z WHERE user_id = ? AND product_id = ?" );  $a->bind_param("ii", $d, $x); $a->execute();  $b = $a->get_result(); $c = $b->fetch_assoc();  $a->close();  
       // Toggle saved state
        if ($c) {      $a = $connection->prepare(         "DELETE FROM $z WHERE user_id = ? AND product_id = ?"     );      $a->bind_param("ii", $d, $x);     $a->execute();     $a->close();      $status = "removed";     $message = ucfirst($y) . " removed.";  } else {      $a = $connection->prepare(         "INSERT INTO $z (user_id, product_id) VALUES (?, ?)"     );      $a->bind_param("ii", $d, $x);     $a->execute();     $a->close();      $status = "saved";     $message = ucfirst($y) . " saved."; }  
        // AJAX response 
        if ($is_ajax) {      header("Content-Type: application/json");      echo json_encode([         "success" => true,         "action" => $y,         "status" => $status,         "saved" => ($status === "saved"),         "message" => $message     ]);      exit; }  
        // Normal form response
         $_SESSION["flash"] = [     "message" => $message,     "type" => "success",     "title" => "RECORD UPDATED" ];  header("Location: shop.php"); exit; ?>
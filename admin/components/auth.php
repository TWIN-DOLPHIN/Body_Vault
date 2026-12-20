<?php

// include_once __DIR__ . "../components/auth.php";
include_once __DIR__ . "/../../components/auth.php";


// ADMIN CHECK
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit;
}

?>
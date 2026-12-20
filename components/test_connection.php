<?php
include "connection.php";

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

echo "BodyVault database connected successfully!";

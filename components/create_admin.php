<?php
include "connection.php";

$x = password_hash("12345", PASSWORD_DEFAULT);
$y = "admin@bodyvault.com";

$stmt = $connection->prepare(
    "UPDATE users SET password = ? WHERE email = ?"
);

$stmt->bind_param("ss", $x, $y);

if ($stmt->execute()) {
    echo "Admin password updated successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$connection->close();
?>
<?php
include "connection.php";

$x = "admin@bodyvault.com";
$y = "12345";

$stmt = $connection->prepare(
    "SELECT password FROM users WHERE email = ?"
);

$stmt->bind_param("s", $x);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row && password_verify($y, $row['password'])) {
    echo "Email and password are correct!";
} else {
    echo "Email or password is incorrect!";
}
?>
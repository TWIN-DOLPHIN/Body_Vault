<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "bodyvault";

$connection = new mysqli($hostname, $username, $password, $database);
$connection->set_charset("utf8mb4");
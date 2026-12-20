<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include_once __DIR__ . "/connection.php";

// An active session does not need remember-device authentication.
if (isset($_SESSION["user_id"])) {
    return;
}

if (!isset($_COOKIE["remember_device"])) {
    return;
}

// Validate the cookie structure before using its selector in a query.
$x = explode(":", $_COOKIE["remember_device"]);

if (
    count($x) !== 2 ||
    !preg_match('/^[a-f0-9]{32}$/', $x[0]) ||
    !preg_match('/^[a-f0-9]{64}$/', $x[1])
) {
    setcookie("remember_device", "", [
        "expires" => time() - 3600,
        "path" => "/",
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    unset($_COOKIE["remember_device"]);
    return;
}

$a = $x[0];
$b = $x[1];

// Find an unexpired remember-device token.
$c = $connection->prepare(
    "SELECT user_id, token_hash
    FROM remember_tokens
    WHERE selector = ? AND expires_at > NOW()
    LIMIT 1"
);

$c->bind_param("s", $a);
$c->execute();
$d = $c->get_result()->fetch_assoc();
$c->close();

$valid = false;

if ($d && hash_equals($d["token_hash"], hash("sha256", $b))) {
    // Confirm that the account still exists before restoring the session.
    $e = $connection->prepare(
        "SELECT id, username, email, role
        FROM users
        WHERE id = ?
        LIMIT 1"
    );

    $e->bind_param("i", $d["user_id"]);
    $e->execute();
    $f = $e->get_result()->fetch_assoc();
    $e->close();

    if ($f) {
        session_regenerate_id(true);

        $_SESSION["user_id"] = $f["id"];
        $_SESSION["username"] = $f["username"];
        $_SESSION["email"] = $f["email"];
        $_SESSION["role"] = $f["role"];

        $valid = true;
    }
}

// Invalid, expired, or orphaned tokens must not remain active.
if (!$valid) {
    $g = $connection->prepare(
        "DELETE FROM remember_tokens WHERE selector = ?"
    );

    $g->bind_param("s", $a);
    $g->execute();
    $g->close();

    setcookie("remember_device", "", [
        "expires" => time() - 3600,
        "path" => "/",
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    unset($_COOKIE["remember_device"]);
}
?>

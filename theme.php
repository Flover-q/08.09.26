<?php
$current = isset($_COOKIE["theme"]) ? $_COOKIE["theme"] : "light";
$new = ($current === "dark") ? "light" : "dark";
setcookie("theme", $new, time() + 3600 * 24 * 30, "/");
header("Location: cabinet.php");
exit;
?>

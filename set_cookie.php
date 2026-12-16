<?php
$theme = "dark";
$username = "Иван";
setcookie("theme", $theme, time() + 3600, "/");
setcookie("username", $username, time() + 3600, "/");
echo "<!DOCTYPE html><html lang='ru'><head><meta charset='UTF-8'>";
echo "<title>Установка Cookie</title></head><body>";
echo "<h1>Cookie установлены</h1>";
echo "<p>theme = " . $theme . "</p>";
echo "<p>username = " . $username . "</p>";
echo "<p><a href='login.php'>Перейти к входу</a></p>";
echo "</body></html>";
?>

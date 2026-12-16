<?php
session_start();
if (!isset($_SESSION["visits"])) {
    $_SESSION["visits"] = 0;
}
$_SESSION["visits"]++;
echo "<h1>Счётчик посещений</h1>";
echo "<p>Вы открыли эту страницу <b>" . $_SESSION["visits"] . "</b> раз(а).</p>";
echo "<p><a href='counter.php'>Обновить</a> | <a href='cabinet.php'>Кабинет</a></p>";
?>

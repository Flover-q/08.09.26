<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
$theme = isset($_COOKIE["theme"]) ? $_COOKIE["theme"] : "light";
$bg = ($theme === "dark") ? "#1e1e2f" : "#f4f6f8";
$fg = ($theme === "dark") ? "#ffffff" : "#222222";
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Личный кабинет</title>
<style>
body { background: <?= $bg ?>; color: <?= $fg ?>; font-family: Arial, sans-serif; padding: 30px; }
a { color: <?= ($theme === "dark") ? "#7fb3ff" : "#2d6cdf" ?>; }
</style>
</head>
<body>
    <h1>Добро пожаловать, <?= htmlspecialchars($_SESSION["username"]) ?>!</h1>
    <p>Время входа: <?= $_SESSION["login_time"] ?></p>
    <p>Тема оформления (из Cookie): <b><?= htmlspecialchars($theme) ?></b></p>
    <p>
        <a href="theme.php">Переключить тему</a> |
        <a href="counter.php">Счётчик посещений</a> |
        <a href="logout.php">Выйти</a>
    </p>
    <hr>
    <h2>Данные $_COOKIE</h2>
    <pre><?php print_r($_COOKIE); ?></pre>
    <h2>Данные $_SESSION</h2>
    <pre><?php print_r($_SESSION); ?></pre>
</body>
</html>

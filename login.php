<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["username"])) {
    $_SESSION["username"] = trim($_POST["username"]);
    $_SESSION["login_time"] = date("H:i:s");
    setcookie("username", $_SESSION["username"], time() + 3600, "/");
    header("Location: cabinet.php");
    exit;
}
$cookieName = isset($_COOKIE["username"]) ? $_COOKIE["username"] : "";
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Вход</title></head>
<body>
    <h1>Вход в личный кабинет</h1>
    <?php if ($cookieName): ?>
        <p>С прошлого визита вас звали: <b><?= htmlspecialchars($cookieName) ?></b></p>
    <?php endif; ?>
    <form method="post">
        <label>Ваше имя: <input type="text" name="username" required></label>
        <button type="submit">Войти</button>
    </form>
    <p><a href="set_cookie.php">Установить Cookie</a></p>
</body>
</html>

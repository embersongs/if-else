<?php

$login = "admin";
$password = "1223";

$auth = $login === "admin" && $password === "123";

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>

<?php if ($auth): ?>
    <b class="class">Добро пожаловать</b>
<?php else: ?>
    <b style="color:red">Вход запрещен</b>
<?php endif;?>


</body>
</html>

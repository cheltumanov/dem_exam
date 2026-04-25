<?php
require 'config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $login = $_POST['login'];
    $password = $_POST['password'];

    if ($login == "Admin" && $password == "KorokNET") {
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit();
    }

    $sql = mysqli_query($conn, "SELECT * FROM users WHERE login='$login' AND password='$password'");

    if (mysqli_num_rows($sql) > 0) {

        $user = mysqli_fetch_assoc($sql);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fio'] = $user['fio'];

        header("Location: dashboard.php");
        exit();

    } else {
        $error = "Неверный логин или пароль";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Авторизация</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
<div class="container">
<span class="navbar-brand">Корочки.есть</span>
<a href="register.php" class="btn btn-light">Регистрация</a>
</div>
</nav>

<div class="container mt-5">
<div class="card p-4 shadow">

<h2>Авторизация</h2>

<?php if($error!=""){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<input type="text" name="login" class="form-control mb-3" placeholder="Логин" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Пароль" required>

<button class="btn btn-primary w-100">Войти</button>

</form>

<div class="mt-3 text-center">
<a href="register.php">Еще не зарегистрированы? Регистрация</a>
</div>

</div>
</div>

</body>
</html>
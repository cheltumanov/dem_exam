<?php
require 'config.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $login = $_POST['login'];
    $password = $_POST['password'];
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE login='$login'");

    if (mysqli_num_rows($check) > 0) {
        $error = "Логин уже занят";
    } else {

        mysqli_query($conn, "INSERT INTO users(login,password,fio,phone,email)
        VALUES('$login','$password','$fio','$phone','$email')");

        $success = "Регистрация успешна";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Регистрация</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
<div class="container">
<span class="navbar-brand">Корочки.есть</span>
<a href="login.php" class="btn btn-light">Авторизация</a>
</div>
</nav>

<div class="container mt-5">
<div class="card p-4 shadow">

<h2>Регистрация</h2>

<?php if($error!=""){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<?php if($success!=""){ ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php } ?>

<form method="POST">

<input type="text" name="login" class="form-control mb-3" placeholder="Логин" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Пароль" required>

<input type="text" name="fio" class="form-control mb-3" placeholder="ФИО" required>

<input type="text" name="phone" class="form-control mb-3" placeholder="Телефон" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<button class="btn btn-primary w-100">Создать пользователя</button>

</form>

<div class="mt-3 text-center">
<a href="login.php">Уже зарегистрированы? Авторизация</a>
</div>

</div>
</div>

</body>
</html>
<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $course = $_POST['course'];
    $date = $_POST['date'];
    $payment = $_POST['payment'];

    mysqli_query($conn, "INSERT INTO requests(user_id,course,start_date,payment,status)
    VALUES('$user_id','$course','$date','$payment','Новая')");

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Новая заявка</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
<div class="container">
<span class="navbar-brand">Корочки.есть</span>
<a href="dashboard.php" class="btn btn-light btn-sm">Назад</a>
</div>
</nav>

<div class="container mt-4">

<div class="card p-4 shadow">

<h3>Создание заявки</h3>

<form method="POST">

<select name="course" class="form-control mb-3">
<option>Основы алгоритмизации и программирования</option>
<option>Основы веб-дизайна</option>
<option>Основы проектирования баз данных</option>
</select>

<input type="text" name="date" class="form-control mb-3" placeholder="ДД.ММ.ГГГГ" required>

<select name="payment" class="form-control mb-3">
<option>Наличными</option>
<option>Перевод по номеру телефона</option>
</select>

<button class="btn btn-primary w-100">Отправить заявку</button>

</form>

</div>

</div>

</body>
</html>
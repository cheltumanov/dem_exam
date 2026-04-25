<?php
require 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE requests SET status='$status' WHERE id='$id'");
}

$sql = mysqli_query($conn, "
SELECT requests.*, users.fio 
FROM requests 
JOIN users ON users.id = requests.user_id
");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Админ панель</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
<div class="container">
<span class="navbar-brand">Админ панель</span>
<a href="logout.php" class="btn btn-light btn-sm">Выход</a>
</div>
</nav>

<div class="container mt-4">

<table class="table table-bordered bg-white">

<tr>
<th>ФИО</th>
<th>Курс</th>
<th>Дата</th>
<th>Оплата</th>
<th>Статус</th>
<th>Изменить</th>
</tr>

<?php while($row = mysqli_fetch_assoc($sql)) { ?>

<tr>
<td><?= $row['fio'] ?></td>
<td><?= $row['course'] ?></td>
<td><?= $row['start_date'] ?></td>
<td><?= $row['payment'] ?></td>

<td><?= $row['status'] ?></td>

<td>

<form method="POST">
<input type="hidden" name="id" value="<?= $row['id'] ?>">

<select name="status" class="form-control mb-1">
<option>Новая</option>
<option>Идет обучение</option>
<option>Обучение завершено</option>
</select>

<button name="update" class="btn btn-primary btn-sm">OK</button>
</form>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
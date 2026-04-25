<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = mysqli_query($conn, "SELECT * FROM requests WHERE user_id='$user_id'");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Личный кабинет</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
<div class="container">
<span class="navbar-brand">Корочки.есть</span>
<div>
<a href="create_request.php" class="btn btn-warning btn-sm">Новая заявка</a>
<a href="logout.php" class="btn btn-light btn-sm">Выход</a>
</div>
</div>
</nav>

<div class="container mt-4">

<h3>Мои заявки</h3>

<table class="table table-bordered bg-white">
<tr>
<th>Курс</th>
<th>Дата</th>
<th>Оплата</th>
<th>Статус</th>
<th>Отзыв</th>
</tr>

<?php while($row = mysqli_fetch_assoc($sql)) { ?>

<tr>
<td><?= $row['course'] ?></td>
<td><?= $row['start_date'] ?></td>
<td><?= $row['payment'] ?></td>
<td><?= $row['status'] ?></td>
<td>
<?php if($row['status'] == "Обучение завершено") { ?>
<form method="POST" action="create_review.php">
<input type="hidden" name="id" value="<?= $row['id'] ?>">
<textarea name="review" class="form-control mb-1"></textarea>
<button class="btn btn-success btn-sm">Отправить</button>
</form>
<?php } else { ?>
<span class="text-muted">Недоступно</span>
<?php } ?>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>
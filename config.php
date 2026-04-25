<?php
session_start();

$conn = mysqli_connect("localhost", "root", "5379", "korochki");

if (!$conn) {
    die("Ошибка подключения к базе данных");
}
?>
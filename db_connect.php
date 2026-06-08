<?php
$host = "localhost";
$database = "uxvxmttu_m2";
$user = "uxvxmttu";
$password = "84k3Gp";

$mysqli = mysqli_connect($host, $user, $password, $database);

if(mysqli_connect_errno()){
    die('Ошибка подключения к БД' . mysqli_connect_error());
}
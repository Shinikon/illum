<?php
$host = 'illum';
$dbname = 'illum';
$username = 'root';
$password = '';

$connection = mysqli_connect($host, $username, $password, $dbname);

if (!$connection) {
    die('Нет подключения к БД: ' . mysqli_connect_error());
}

mysqli_set_charset($connection, 'utf8');
?>
<?php

$db_host = getenv('DB_HOST');
$db_name = getenv('DB_DATABASE');
$db_user = getenv('DB_USER');
$db_pass = getenv('DB_PASSWORD');


$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

mysqli_set_charset($conn, "utf8");

if (!$conn) {
    die("Erro: Falha na conexão com o banco de dados MySQL. " . mysqli_connect_error());
}
?>
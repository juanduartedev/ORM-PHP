<?php

require_once __DIR__ . '/Config/database.php';
require_once __DIR__ . '/Model/Model.php';
require_once __DIR__ . '/Model/UserModel.php';

$database = new Database();
$pdo = $database->connect();
Model::set_connect($pdo);
$user_total = UserModel::get_total();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Muestra del Usuario
    </title>
</head>
<body>
    <h1>
        <?=  $user_total; ?>
    </h1>
</body>
</html>
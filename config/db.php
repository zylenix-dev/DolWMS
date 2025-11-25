<?php


$config = require_once "db_config.php";
$db = "mysql:host={$config['host']};dbname={$config['db']};charset=UTF8";
try{
    $pdo = new PDO($db,$config['user'],$config['password']);
}catch(PDOException $error){
    die("Error ".$error->getMessage());
}
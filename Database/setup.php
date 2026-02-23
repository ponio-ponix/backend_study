<?php

use Database\MySQLWrapper;

$mysqli = new MySQLWrapper();

// cars-setup.sql の中身を読み込んで、そのSQLを実行する
$sql = file_get_contents(__DIR__ . '/Examples/cars-setup.sql');
if ($sql === false) {
    throw new Exception('Could not read cars-setup.sql');
}

$result = $mysqli->query($sql);

if ($result === false) throw new Exception('Could not execute query.');
else print("Successfully ran all SQL setup queries." . PHP_EOL);
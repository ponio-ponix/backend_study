<?php

use Database\MySQLWrapper;

spl_autoload_extensions(".php");
spl_autoload_register(function($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class). '.php';
    if (file_exists($file)) include($file);
});

$mysqli = new MySQLWrapper();

// prepared INSERT
$stmt = $mysqli->prepare("
    INSERT INTO cars (make, model, year, color, price, mileage, transmission, engine, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "ssissdsss", 
    $make, $model, $year, $color, $price, $mileage, $transmission, $engine, $status
);

// dummy data
$make = "Toyota";
$model = "Corolla";
$year = 2015;
$color = "White";
$price = 12000.50;
$mileage = 55000;
$transmission = "AT";
$engine = "Gasoline";
$status = "used";

$stmt->execute();

echo "Inserted ID: ".$stmt->insert_id.PHP_EOL;
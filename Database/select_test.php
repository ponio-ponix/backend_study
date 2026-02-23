<?php

use Database\MySQLWrapper;

spl_autoload_extensions(".php");
spl_autoload_register(function($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class). '.php';
    if (file_exists($file)) include($file);
});

$mysqli = new MySQLWrapper();

$result = $mysqli->query("SELECT * FROM cars");

while ($row = $result->fetch_assoc()) {
    print_r($row);
}
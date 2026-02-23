<?php

spl_autoload_extensions(".php");
spl_autoload_register(function($class) {
    $file = __DIR__ . '/' . str_replace('\\', '/', $class). '.php';
    if (file_exists($file)) include($file);
});

use Database\Dao\CarsDao;

$dao = new CarsDao();
$rows = $dao->findAll();

print_r($rows);
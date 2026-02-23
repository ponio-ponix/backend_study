<?php

// プロジェクトルートを include_path に追加
set_include_path(
    get_include_path() . PATH_SEPARATOR . realpath(__DIR__ . '/..')
);

// オートロード（今使ってるやつと同じパターン）
spl_autoload_extensions(".php");
spl_autoload_register(function($class) {
    $file = realpath(__DIR__ . '/..') . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        include $file;
    }
});

use Routing\Router;

// ルート定義読み込み
$routes = require __DIR__ . '/../Routing/routes.php';

$router = new Router($routes);

// /random/part みたいなパスだけ取り出す
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// ディスパッチ
$router->dispatch($path);

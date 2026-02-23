<?php

// namespace Routing;

// class Router
// {
//     private array $routes;

//     public function __construct(array $routes)
//     {
//         $this->routes = $routes;
//     }

//     public function dispatch(string $path): void
//     {
//         // 先頭の / を削る
//         $path = ltrim($path, '/');

//         if (!isset($this->routes[$path])) {
//             http_response_code(404);
//             echo "404 Not Found";
//             return;
//         }

//         [$controllerClass, $method] = $this->routes[$path];

//         $controller = new $controllerClass();

//         // 細かいことは抜きにして、GETパラメータをそのまま渡す
//         $controller->$method($_GET);
//     }

// Routing/Router.php

namespace Routing;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function dispatch(string $path): void
    {
        $path = ltrim($path, '/');

        if (!isset($this->routes[$path])) {
            http_response_code(404);
            echo "404 Not Found";
            return;
        }

        [$controllerClass, $method] = $this->routes[$path];

        // ★★★ デバッグ用の読みやすい出力 ★★★
        echo "<pre>";
        echo "=== ルーティング結果 ===\n";
        echo "■ コントローラクラス名:\n";
        var_dump($controllerClass);

        echo "\n■ 呼び出すメソッド名:\n";
        var_dump($method);
        echo "</pre>";

        // クラスを実際に new する
        $controller = new $controllerClass();

        // ★★★ ここでも出力 ★★★
        echo "<pre>";
        echo "■ new されたコントローラ実体:\n";
        var_dump($controller);
        echo "</pre>";

        // GET パラメータを渡して実行
        $controller->$method($_GET);
    }


    
}

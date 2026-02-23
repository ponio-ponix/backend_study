<?php

namespace Controllers;

class BaseController
{
    protected function render(string $viewName, array $params = []): void
    {
        // ['part' => $part] を $part 変数に展開
        extract($params);

        $file = __DIR__ . '/../Views/' . $viewName . '.php';

        if (!file_exists($file)) {
            throw new \RuntimeException("View not found: {$viewName}");
        }

        ob_start();
        include $file;
        $content = ob_get_clean();

        include __DIR__ . '/../Views/layout.php';
    }
}

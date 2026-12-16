<?php

namespace App\Views;

class View {

    public static function show(string $view = 'index', array $datas = []): void {

        $file = __DIR__ . '/' . basename($view) . '.html';

        if (!is_file($file)) {

            http_response_code(404);
            return;

        }

        extract($datas, EXTR_SKIP);

        require $file;

    }

}

?>
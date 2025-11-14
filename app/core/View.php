<?php
namespace App\Core;

class View {

    public static function render($content, $data) {
        // инициализируем шабрлонизатор twig
        $loader = new \Twig\Loader\FilesystemLoader("app/views");
        $twig = new \Twig\Environment($loader);

        // подключаем дочерний шаблон
        echo $twig->render($content . '.php', $data);
    }
}



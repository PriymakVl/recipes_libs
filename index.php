<?php
// отображение всех типов ошибок
ini_set('display_errors', 1);

// подключаем файл автозагрузки Composer
require_once 'vendor/autoload.php';

// устанавливаем соединение с базой данных
App\Models\Model::connectDB(); 

// Установление маршрутов
require_once 'routes.php';





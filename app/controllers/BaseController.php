<?php
namespace  App\Controllers;

use App\Core\View;

class BaseController 
{
    // protected $layout = 'main';

    // public function render($content, $data = [])
    // {
    //     // путь к файлу с контентом страницы
    //     $data['content'] = $content;
        
    //     View::render($this->layout, $data);
    // }

    public function render($content, $data = [])
    {  
        View::render($content, $data);
    }
}
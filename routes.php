<?php
use Pecee\SimpleRouter\SimpleRouter;

// public
SimpleRouter::get('/', 'MainController@index');
SimpleRouter::get('/recipe/{id}', 'MainController@recipe');

// admin
SimpleRouter::get('/admin/recipes', 'RecipeController@index');

// namespace
SimpleRouter::setDefaultNamespace('App\Controllers');

// запускаем маршрутизатор
SimpleRouter::start();
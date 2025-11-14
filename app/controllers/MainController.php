<?php
namespace  App\Controllers;

use App\Models\Recipe;

class MainController extends BaseController 
{

    public function index()
    {
        $recipes = Recipe::findAll();
        // dd($recipes);
        return $this->render('main/index', ['recipes' => $recipes]);
    }


}
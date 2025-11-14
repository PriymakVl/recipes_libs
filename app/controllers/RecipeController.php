<?php
namespace App\Controllers;

use App\Models\Recipe;

class RecipeController extends BaseController
{
    public function index()
    {
        $recipes = Recipe::findAll();
        // dd($recipes);
        $this->render('recipe/index', compact('recipes'));
    }

    // public function single($id)
    // {
    //     $product = Product::findOne($id);
    //     $this->render('product/single', compact('product'));
    // }
}
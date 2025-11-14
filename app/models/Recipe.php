<?php
namespace App\Models;

class Recipe extends Model
{

	public static function getTable()
	{
		return 'recipes';
	}

	// public static function add($form) 
	// {
	// 	$product = ORM::forTable('products')->create();
	// 	$product->name = $form['name'];
	// 	$product->price = $form['price'];
	// 	$product->img = self::addImage();
	// 	// $product->save();
	// 	return $product->id();
	// }

	// public static function edit($form) 
	// {
	// 	$product = ORM::forTable('products')->findOne($form['id']);
	// 	if ($_FILES['img']['error'] == UPLOAD_ERR_OK) {
	// 		if (file_exists($product->img)) unlink( 'public/img/'. $product->img);
	// 		$form['img'] = self::addImage();
	// 	}
	// 	$product->set($form);
	// 	return $product->save();
	// }

	// private static function addImage()
	// {
	// 	try {
	// 		$storage = new \Upload\Storage\FileSystem('assets/img');
	// 		$file = new \Upload\File('img', $storage);
	// 		$file->setName(uniqid());
	// 		$file = self::validateImage($file);
	// 		$file->upload();
	// 	} catch (\Exception $e) {
	// 		$errors = $file->getErrors();
	// 		$errors = serialize($errors);
	// 		header('Location: /product/add?error=' . $errors);
	// 		exit;		
	// 	}
	// }

	// private static function validateImage($file)
	// {
	// 	$types = ['image/png', 'image/jpg'];
	// 	$valid_types = new \Upload\Validation\Mimetype($types);
	// 	$max_size = new \Upload\Validation\Size('5M');
	// 	$rules = [$valid_types, $max_size];
	// 	$file->addValidations($rules);
	// 	return $file;
	// }

}
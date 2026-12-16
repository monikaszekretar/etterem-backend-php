<?php

namespace App\Controllers;

use App\Views\View;
use App\Models\DishModel;
use App\Models\DishTypeModel;

class DishController {

    public static function index(): void {

        $dish = new DishModel;

        $dishType = new DishTypeModel;

        View::show('admin-food', [
            'dishes' => $dish->getAll(),
            'dishTypes' => $dishType->getAll(),
        ]);

    }

    public static function store() {

        $fields=['name', 'description', 'price', 'isActive', 'dishTypeId'];

        foreach ($fields as $field) {

            if(isset($_POST[$field]) && $_POST[$field] != "") {

                $value = trim($_POST[$field]);

                $value = htmlspecialchars($value);

                $$field = $value;

            }

            else {

                $$field = "";

            }

        }

        $model = new DishModel();

        $model-> create($name, $description, $price, $isActive, $dishTypeId);
            
        header("location: /admin/uj-etel");

        die();

    }

    public static function edit() {

        $id = $_GET['id'];

        $dish = new DishModel;

        $dishType = new DishTypeModel;

        $dishData = $dish->getOneById($id);

        View::show('admin-food', [
            'dish' => $dishData,
            'dishes' => $dish->getAll(),
            'dishTypes' => $dishType->getAll(),
        ]);

    }

    public static function update() {

        $id = $_GET['id'];

        $fields=['name', 'description', 'price', 'isActive', 'dishTypeId'];

        foreach ($fields as $field) {

            if(isset($_POST[$field]) && $_POST[$field] != "") {

                $value = trim($_POST[$field]);

                $value = htmlspecialchars($value);
                
                $$field = $value;

            }

            else {

                $$field = "";

            }

        }

        $model = new DishModel();

        $model-> update($name, $description, $price, $isActive, $dishTypeId, $id);
            
        header("location: /admin/uj-etel");

        die();

    }

    public static function destroy() {

        $id = $_GET['id'];

        $dish = new DishModel;

        $dish->deleteOneById($id);

        header("location: /admin/uj-etel");

        die();

    }

}

?>
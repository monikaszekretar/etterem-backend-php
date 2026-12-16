<?php

namespace App\Controllers;

use App\Views\View;
use App\Models\DishModel;
use App\Models\DishTypeModel;

class DishTypeController {

    public static function index(): void {

        $dish = new DishModel;

        $dishType = new DishTypeModel;

        View::show('admin-food-type', [
            'dishes' => $dish->getAll(),
            'dishTypes' => $dishType->getAll(),
        ]);

    }

    public static function store() {

        $fields=['name', 'description'];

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

        $model = new DishTypeModel();

        $model-> create($name, $description);

        header("location: /admin/uj-etel-tipus");

        die();

    }

    public static function edit() {

        $id = $_GET['id'];

        $dishType = new DishTypeModel;

        $dishTypeData = $dishType->getOneById($id);

        View::show('admin-food-type', [
            'dishType' => $dishTypeData,
            'dishTypes' => $dishType->getAll(),
        ]);

    }

    public static function update() {

        $id = $_GET['id'] ?? "";

        $fields=['name', 'description'];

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

        $model = new DishTypeModel();

        $model-> update($name, $description, $id);

        header("location: /admin/uj-etel-tipus");

        die();

    }

    public static function destroy() {

        $id = $_GET['id'];

        $dishType = new DishTypeModel;
        $dishType->deleteOneById($id);

        header("location: /admin/uj-etel-tipus");
        die();

    }

}


?>
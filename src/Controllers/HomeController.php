<?php

namespace App\Controllers;

use App\Views\View;
use App\Models\DishModel;
use App\Models\DishTypeModel;

class HomeController {

    public static function index(): void {

        $dish = new DishModel;
        $dishtype = new DishTypeModel;

        $dishTypes = $dishtype->getAll();

        $selectedTypeId = isset($_GET['type']) ? (int) $_GET['type'] : ($dishTypes[0]['id'] ?? 0);

        $perPage = 6;

        $page = isset($_GET['page']) && (int) $_GET['page'] > 0 ? (int) $_GET['page'] : 1;

        $totalActive = $dish->countActiveByType($selectedTypeId);
        
        $totalPages = max(1, (int) ceil($totalActive / $perPage));

        if ($page > $totalPages) {

            $page = $totalPages;

        }

        $offset = ($page - 1) * $perPage;

        View::show('index', [
            'dishes' => $dish->getAll(),
            'dishTypes' => $dishTypes,
            'selectedTypeId' => $selectedTypeId,
            'pagedDishes' => $dish->getActiveByType($selectedTypeId, $perPage, $offset),
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);

    }

}

?>
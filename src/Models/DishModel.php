<?php

namespace App\Models;

class DishModel extends Model {

    public function __construct() {

        parent::__construct();

    }

    public function getAll() {
        
        $sql = "SELECT * FROM `dishes` ORDER BY name ASC";

        $result = mysqli_query($this->mysqli, $sql);

        $data = $result->fetch_all(MYSQLI_ASSOC);

        return $data;

    }

    public function getActiveByType(int $dishTypeId, int $limit, int $offset) {

        $sql = "SELECT * FROM `dishes`
                WHERE isActive = 1 AND dishTypeId = ?
                ORDER BY name ASC
                LIMIT ? OFFSET ?";

        $stmt = $this->mysqli->prepare($sql);

        $stmt->bind_param("iii", $dishTypeId, $limit, $offset);

        $stmt->execute();

        $result = $stmt->get_result();

        $data = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->free_result();

        return $data;

    }

    public function countActiveByType(int $dishTypeId) {

        $sql = "SELECT COUNT(*) AS total FROM `dishes`
                WHERE isActive = 1 AND dishTypeId = ?";

        $stmt = $this->mysqli->prepare($sql);

        $stmt->bind_param("i", $dishTypeId);

        $stmt->execute();

        $result = $stmt->get_result();

        $row = $result->fetch_assoc();

        $stmt->free_result();

        return (int) $row['total'];

    }

    public function create($name, $description, $price, $isActive, $dishTypeId) {

        $sql = "INSERT INTO `dishes` (name, description, price, isActive, dishTypeId)
                VALUES (?, ?, ?, ?, ?);";
        
        $stmt = $this->mysqli->prepare($sql);

        $stmt->bind_param("ssiii", $name, $description, $price, $isActive, $dishTypeId);

        $stmt->execute();

    }

    public function getOneById(int $id) {

        $sql = "SELECT * FROM `dishes` WHERE id = ?";

        $stmt = $this->mysqli->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $result = $stmt->get_result();

        $data = $result->fetch_assoc();

        $stmt->free_result();

        return $data;

    }

    public function update($name, $description, $price, $isActive, $dishTypeId, $id) {

        $sql = "UPDATE `dishes`
                SET
                name = ?,
                description = ?,
                price = ?,
                isActive = ?,
                dishTypeId = ?
                WHERE id = ?";
        
        $stmt = $this->mysqli->prepare($sql);

        $stmt->bind_param("ssiiii", $name, $description, $price, $isActive, $dishTypeId, $id);

        $stmt->execute();

    }

    public function deleteOneById(int $id) {

        $sql = "DELETE from `dishes` WHERE id = ?";

        $stmt = $this->mysqli->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

    }

    public function __destruct() {

        parent::__destruct();

    }


}

?>
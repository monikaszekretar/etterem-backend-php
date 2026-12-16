<?php

namespace App\Models;

class DishTypeModel extends Model {

    public function __construct() {

        parent::__construct();

    }

    public function getAll() {
        
        $sql = "SELECT * FROM `dishtypes`";

        $result = mysqli_query($this->mysqli, $sql);

        $data = $result->fetch_all(MYSQLI_ASSOC);

        return $data;

    }

    public function create($name, $description) {

        $sql = "INSERT INTO `dishtypes` (name, description)
                VALUES (?, ?)";
        
        $stmt = $this->mysqli->prepare($sql);

        $stmt->bind_param("ss", $name, $description);

        $stmt->execute();

    }

    public function getOneById(int $id) {

        $sql = "SELECT * FROM `dishtypes` WHERE id = ?";

        $stmt = $this->mysqli->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $result = $stmt->get_result();

        $data = $result->fetch_assoc();

        $stmt->free_result();

        return $data;

    }

    public function update($name, $description, $id) {

        $sql = "UPDATE `dishtypes`
                SET
                name = ?,
                description = ?
                WHERE id = ?";
        
        $stmt = $this->mysqli->prepare($sql);

        $stmt->bind_param("ssi", $name, $description, $id);

        $stmt->execute();

    }

    public function deleteOneById(int $id) {

        $sql = "DELETE from `dishtypes` WHERE id = ?";

        $stmt = $this->mysqli->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

    }

    public function __destruct() {

        parent::__destruct();

    }


}

?>
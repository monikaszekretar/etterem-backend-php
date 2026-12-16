<?php

namespace App\Models;

use mysqli;

class Model {

    protected mysqli $mysqli;

    public function __construct() {

        $this->mysqli = new mysqli($_ENV['DB_server'], $_ENV['DB_user'], $_ENV['DB_password'], $_ENV['DB_database']);

    }

    public function __destruct() {

        $this->mysqli->close();

    }

}

?>
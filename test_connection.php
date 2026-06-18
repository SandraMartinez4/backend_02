<?php

require_once "config/database.php";

echo json_encode([
    "success"=>true,
    "message"=>"Conexion MySQL exitosa"
]);
<?php
//api url filter
if(strpos($_SERVER['REQUEST_URI'],"DB.php")){
    require_once 'Utils.php';
    PlainDie();
}

$conn = new mysqli("localhost", "REMOVED_DB_USER", "REMOVED_DB_USER", "REMOVED_DB_USER");
if($conn->connect_error != null){
    die($conn->connect_error);
}

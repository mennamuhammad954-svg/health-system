<?php
require_once "config/connection.php";

$db = new Database();
$conn = $db->connect();

if($conn){
    echo "Connected successfully";
}
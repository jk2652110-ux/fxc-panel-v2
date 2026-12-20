<?php

$servername = "localhost";
$username = "REMOVED_DB_USER";
$password = "REMOVED_DB_USER";
$dbname = "REMOVED_DB_USER";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn) {

die(" PROBLEM WITH CONNECTION : " . mysqli_connect_error());

}
  
?>
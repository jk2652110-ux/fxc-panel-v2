<?php

//panel
session_start();
$panel_type = $_SESSION['panel_type'] ?? 'normal';

// Database configuration based on panel type
if ($panel_type === 'sdk') {
    // SDK panel: use PostgreSQL via compatibility shim
    $servername = "localhost";
    $username = "ijhkjeqw_sdkzero";
    $password = "ijhkjeqw_sdkzero";
    $dbname = "ijhkjeqw_sdkzero";
} else {
    // Normal panel: use MySQL
    $servername = "localhost";
    $username = "REMOVED_DB_USER";
    $password = "REMOVED_DB_USER";
    $dbname = "REMOVED_DB_USER";
}

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn) {

die(" PROBLEM WITH CONNECTION : " . mysqli_connect_error());

}
  
?>
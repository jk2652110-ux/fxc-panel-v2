<?php
/*
 * Alternate lib-link update handler (kept in sync with file_upload.php).
 * Stores a direct download URL in the lib table; no file is kept on disk.
 */
if (isset($_POST['liblink'])) {
    include "db.php";
    $token = $_POST['token'];
    $sql2 = "SELECT * FROM lib WHERE token='$token'";
    $result2 = mysqli_query($conn, $sql2);
    $userDetails2 = mysqli_fetch_assoc($result2);

    $row = mysqli_num_rows($result2);
    if ($row > 0) {
        date_default_timezone_set("Asia/Kolkata");
        $errors = array();
        $link = trim($_POST['liblink']);

        if (!filter_var($link, FILTER_VALIDATE_URL)) {
            $errors[] = "Please enter a valid download link (http/https).";
        }

        $url_parts = parse_url($link);
        $file_name = basename($url_parts['path'] ?? $link);
        if ($file_name === '' || $file_name === '/' || $file_name === false) {
            $file_name = 'lib.so';
        }

        if (empty($errors)) {
            $safe_link  = mysqli_real_escape_string($conn, $link);
            $safe_name  = mysqli_real_escape_string($conn, $file_name);
            $t          = time();
            $sqlop = "UPDATE lib SET name='$safe_name', path='ONLINELIB/$safe_name', size='Link', link='$safe_link', token=NULL, last_modified='$t' WHERE id='1'";
            $result3 = mysqli_query($conn, $sqlop);
            if ($result3) {
                echo "Success";
            }
        } else {
            print_r($errors);
        }
    }
}

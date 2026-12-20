<?php
/*
 * Update the lib download link.
 *
 * Users paste a direct download URL (e.g. GitHub raw). The old link is
 * replaced; no file is stored on the server because Render has no
 * persistent disk. The panel just shows this link and users download
 * the .so from it directly.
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

        // Basic URL validation
        if (!filter_var($link, FILTER_VALIDATE_URL)) {
            $errors[] = "Please enter a valid download link (http/https).";
        }

        // Extract filename from URL for display in the UI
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

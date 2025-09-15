<?php
// Oracle Database Connection
$db_host = 'localhost'; // or your host
$db_port = '1521';      // default Oracle port
$db_sid = 'XE';         // or your SID
$db_user = 'system';
$db_pass = 'manage';

// Create connection
$conn = oci_connect($db_user, $db_pass, $db_host . ':' . $db_port . '/' . $db_sid);

if (!$conn) {
    $e = oci_error();
    trigger_error(htmlentities($e['message'], ENT_QUOTES), E_USER_ERROR);
}
?>
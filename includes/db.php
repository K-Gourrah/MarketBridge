<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "fdb1032.awardspace.net";
$username = "4765378_marketbridge";
$password = "Redacted";
$database = "4765378_marketbridge";

try {

    $conn = new mysqli(
        $servername,
        $username,
        $password,
        $database
    );

} catch (Exception $e) {

    die("Database Error: " . $e->getMessage());

}

?>
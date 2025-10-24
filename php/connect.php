<?php

require_once __DIR__ . '/env.php';

loadEnv(__DIR__ . '/../.env');

$dbhost = env('DB_HOST');
$dbuser = env('DB_USER');
$dbpass = env('DB_PASS');
$dbname = env('DB_NAME');

$con = mysqli_connect($dbhost, $dbuser, $dbpass);
if (!$con) {
    die('Could not connect: ' . mysqli_error($con));
}

mysqli_select_db($con, $dbname);

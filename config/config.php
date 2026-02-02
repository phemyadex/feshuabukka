<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

define('PAYSTACK_SECRET_KEY', 'sk_test_3ccf3326c821490800bc14f1d83e561d9508af17');

define('PAYSTACK_PUBLIC_KEY', 'pk_test_3230e679b3121ea7b8bf6a1297ef391c2b43bdcb');
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', 'http://localhost:8070/feshuabukka/');
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'feshuabu_bukka');

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) die("DB Connection Failed: ".$mysqli->connect_error);

function redirect($url){ header("Location: $url"); exit; }
function clean($data){ global $mysqli; return htmlspecialchars($mysqli->real_escape_string(trim($data))); }



// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// // // production
// session_start();

// define('PAYSTACK_SECRET_KEY', 'sk_test_3ccf3326c821490800bc14f1d83e561d9508af17');

// define('PAYSTACK_PUBLIC_KEY', 'pk_test_3230e679b3121ea7b8bf6a1297ef391c2b43bdcb');

// define('BASE_PATH', dirname(__DIR__));
// define('BASE_URL', 'https://feshuabukka.com/feshuabukka/');
// define('DB_HOST', 'localhost');
// define('DB_USER', 'feshuabu');
// define('DB_PASS', 'hml7#59KE!P6Qe');
// define('DB_NAME', 'feshuabu_bukka');

// $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
// if ($mysqli->connect_error) die("DB Connection Failed: ".$mysqli->connect_error);

// function redirect($url){ header("Location: $url"); exit; }
// function clean($data){ global $mysqli; return htmlspecialchars($mysqli->real_escape_string(trim($data))); }


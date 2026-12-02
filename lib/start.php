<?php 

    // echo md5("123456ds9gdsags");
    // exit;

    mb_internal_encoding("UTF-8");
    error_reporting(E_ALL);
    ini_set("display_errors", 1);
    session_start();

    $message = false;

    define("SECRET", "ds9gdsags");
    define("ADM_LOGIN", "admin");
    define("ADM_PASSWORD", "9e5e6bbc77e83a33ddeb9f64f4da3420");

    define("DB_HOST", "127.0.0.1");
    define("DB_USER", "root");
    define("DB_PASSWORD", "");
    define("DB_NAME", "landing-order");

    define("FORMAT_DATE", "Y.m.d H:i:s");

    require_once __DIR__ . "/functions.php";
    require_once __DIR__ . "/request.php";

?>
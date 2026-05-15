<?php
    define('HOST','localhost');
    define('USER','root');
    define('PASS','');
    define('DBNAME','dental_clinic');
    define('PORT', 3307);

    $conn = new mysqli(HOST,USER,PASS,DBNAME,PORT);
    //arabic
    $conn -> set_charset('utf8');
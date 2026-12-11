<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "automarket";

$link = mysqli_connect($host, $username, $password, $database);

if (!$link) {
    die("Errore di connessione: " . mysqli_connect_error());
}

mysqli_set_charset($link, "utf8mb4");
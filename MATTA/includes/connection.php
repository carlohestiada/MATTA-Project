<?php

function connectionDatabase() {
    $databaseHostName = "localhost";
    $databaseUsername = "root";
    $databasePassword = "";
    $databaseName = "db_matta";

    $conn = mysqli_connect($databaseHostName, $databaseUsername, $databasePassword, $databaseName);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    mysqli_set_charset($conn, 'utf8mb4');

    return $conn;
}
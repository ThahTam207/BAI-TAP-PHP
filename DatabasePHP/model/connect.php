<?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "db_fashion_mylishop";
    $conn = mysqli_connect($host, $user, $password, $database);
    mysqli_set_charset($conn, "utf8");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    else {
        echo "Connected successfully";
    }

?>
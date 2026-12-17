<?php
    // 1. Kết nối database
    $mysqli = new mysqli("localhost", "root", "", "thoitrang");

    // 2. Kiểm tra kết nối
    if ($mysqli->connect_error) {
        die("ERROR: Could not connect. " . $mysqli->connect_error);
    }

    echo "Connected successfully!";

    // 3. Tạo bảng THOITRANG
    $sql = "CREATE TABLE IF NOT EXISTS THOITRANG (
        id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
        img VARCHAR(100) NOT NULL,
        names VARCHAR(50) NOT NULL,
        price VARCHAR(30) NOT NULL
    )";

    // 4. Thực thi câu lệnh
    if ($mysqli->query($sql) === true) {
        echo "<br>Table created successfully.";
    } else {
        echo "<br>ERROR: " . $mysqli->error;
    }

    // 5. Đóng kết nối
    $mysqli->close();
?>
<?php
// 1. Kết nối database
$mysqli = new mysqli("localhost", "root", "", "thoitrang");

// Kiểm tra kết nối
if ($mysqli->connect_error) {
    die("ERROR: " . $mysqli->connect_error);
}

echo "Connected successfully!";

// 2. Truy vấn dữ liệu từ persons
$sql = "SELECT * FROM persons";

if ($result = $mysqli->query($sql)) {

    // 3. Kiểm tra dữ liệu
    if ($result->num_rows > 0) {

        echo "<table border='1'>";

        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>FIRST_NAME</th>";
        echo "<th>LAST_NAME</th>";
        echo "<th>EMAIL</th>";
        echo "</tr>";

        // 4. Hiển thị từng dòng dữ liệu
        while ($row = $result->fetch_assoc()) {

            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['first_name'] . "</td>";
            echo "<td>" . $row['last_name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";

        $result->free();

    } else {
        echo "No records matching your query were found.";
    }

} else {
    echo "ERROR: " . $mysqli->error;
}

// 5. Đóng kết nối
$mysqli->close();
?>
<?php

if (isset($_POST["ok"])) {

    $hk1 = $_POST["hk1"];
    $hk2 = $_POST["hk2"];
    $year = $_POST["year"];

    // Tính điểm trung bình
    $diemTB = ($hk1 + $hk2) / 2;

    // Xét học lực
    switch (true) {

        case ($diemTB >= 9):
            $hocluc = "Xuất sắc";
            break;

        case ($diemTB >= 8):
            $hocluc = "Giỏi";
            break;

        case ($diemTB >= 7):
            $hocluc = "Khá";
            break;

        case ($diemTB >= 5):
            $hocluc = "Trung bình";
            break;

        default:
            $hocluc = "Yếu";
            break;
    }

    echo "<h2>KẾT QUẢ HỌC TẬP</h2>";

    echo "Năm học: $year <br>";
    echo "Điểm học kỳ 1: $hk1 <br>";
    echo "Điểm học kỳ 2: $hk2 <br>";
    echo "Điểm trung bình: $diemTB <br>";
    echo "Học lực: $hocluc";

}

?>

<?php

if (isset($_POST["hk1"]) && isset($_POST["hk2"]) && isset($_POST["year"])) {

    $hk1 = $_POST["hk1"];
    $hk2 = $_POST["hk2"];
    $year = $_POST["year"];

    // 1. Kiểm tra dữ liệu không được để trống

    if ($hk1 === "" || $hk2 === "" || $year === "") {
        echo "Vui lòng nhập đầy đủ thông tin!";
        exit;
    }

    // 2. Kiểm tra điểm phải là số

    if (!is_numeric($hk1) || !is_numeric($hk2)) {
        echo "Điểm phải là số!";
        exit;
    }

    // 3. Kiểm tra điểm từ 0 đến 10

    if ($hk1 < 0 || $hk1 > 10 || $hk2 < 0 || $hk2 > 10) {
        echo "Điểm phải nằm trong khoảng từ 0 đến 10!";
        exit;
    }

    // 4. Kiểm tra năm học

    if (!in_array($year, ["1", "2"])) {
        echo "Năm học không hợp lệ!";
        exit;
    }

    // 5. Tính điểm trung bình

    $diemTB = ($hk1 + $hk2) / 2;

    // 6. Xếp loại bằng switch case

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

    // 7. Hiển thị kết quả

    echo "<h3>KẾT QUẢ</h3>";
    echo "Năm học: Năm $year <br>";
    echo "Điểm học kỳ 1: $hk1 <br>";
    echo "Điểm học kỳ 2: $hk2 <br>";
    echo "Điểm trung bình: " . number_format($diemTB, 2) . "<br>";
    echo "Học lực: $hocluc";

} else {
    echo "Vui lòng nhập đầy đủ thông tin!";
}

?>

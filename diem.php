
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điểm học sinh</title>
</head>
<body>

    <h2>BẢNG ĐIỂM CỦA EM</h2>

    <form action="" method="post">

        Semester 1:
        <input type="number" name="hk1" step="0.1" min="0" max="10" required>
        <br><br>

        Semester 2:
        <input type="number" name="hk2" step="0.1" min="0" max="10" required>
        <br><br>

        Year:
        <select name="year">
            <option value="2">Năm 2</option>
        </select>

        <br><br>

        <button type="submit" name="ok">OK</button>
        <button type="reset">Cancel</button>

    </form>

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

        echo "<h3>KẾT QUẢ</h3>";

        echo "Năm học: $year <br>";
        echo "Điểm trung bình: $diemTB <br>";
        echo "Học lực: $hocluc";

    }

    ?>

</body>
</html>

<?php
// Nếu mở thẳng file này thì quay về form
if (!isset($thongBao)) {
    echo '<meta http-equiv="refresh" content="0; url=index.php">';
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả</title>
    <style>
        .khung { width: 420px; margin: 50px auto; padding: 20px; border: 3px solid #1e6fd9; background-color: #e8f2ff; border-radius: 10px; text-align: center; }
        h2 { color: #1e6fd9; }
        button { background-color: #1e6fd9; color: white; border: none; padding: 8px 30px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="khung">
        <h2>Kết quả</h2>

        <?php
        if ($msg == "") {
            echo "<p>Bạn chưa nhập nội dung!</p>";
        } else {
            echo "<p>Bạn đã nhận được thông báo từ " . $loai . "</p>";
            echo "<p style='white-space: pre-wrap; word-wrap: break-word;'>";
            $thongBao->send($msg);
            echo "</p>";
        }
        ?>

        <a href="index.php">Quay lại</a>
    </div>
</body>
</html>
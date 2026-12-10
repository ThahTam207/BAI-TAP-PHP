<?php
// FILE 2: XỬ LÝ

// Interface: bắt buộc class nào dùng nó cũng phải có hàm send
interface Notification
{
    public function send(string $msg): void;
}

class EmailNotification implements Notification
{
    public function send(string $msg): void
    {
        echo "Gửi Email: " . $msg;
    }
}

class SMSNotification implements Notification
{
    public function send(string $msg): void
    {
        echo "Gửi SMS: " . $msg;
    }
}

// Nếu mở thẳng file này (chưa bấm OK) thì quay về form
if (!isset($_POST['msg'], $_POST['loai'])) {
    header("Location: index.php");
    exit;
}

// Lấy dữ liệu từ form
$msg  = htmlspecialchars(trim($_POST['msg'])); // chặn người dùng chèn mã HTML
$loai = $_POST['loai'];

// Chọn class theo cách gửi
if ($loai == "Email") {
    $thongBao = new EmailNotification();
} else {
    $loai = "Message";
    $thongBao = new SMSNotification();
}

// Hiện trang kết quả
include "ketqua.php";
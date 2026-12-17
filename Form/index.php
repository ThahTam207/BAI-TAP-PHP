<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông báo</title>
    <style>
        .khung { width: 420px; margin: 50px auto; padding: 20px; border: 3px solid #1e6fd9; background-color: #e8f2ff; border-radius: 10px; text-align: center; }
        h2 { color: #1e6fd9; }
        button { background-color: #1e6fd9; color: white; border: none; padding: 8px 30px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="khung">
        <h2>Thông báo</h2>

        <form action="xuly.php" method="POST">
            <p>Message:</p>
            <textarea name="msg" rows="8" cols="45" required></textarea>

            <p>
                Gửi bằng:
                <input type="radio" name="loai" value="Email" checked> Email
                <input type="radio" name="loai" value="Message"> Message
            </p>

            <button type="submit">OK</button>
        </form>
    </div>
</body>
</html>
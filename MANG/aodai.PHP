
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm áo dài</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #fff;
        }

        h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .product {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
        }

        .product img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product h3 {
            font-size: 16px;
            margin: 10px 0;
        }

        .price {
            color: red;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .container {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

    <h2>Sản phẩm áo dài</h2>

    <?php

    // Khai báo mảng sản phẩm
    $product = array(

        'Sanpham1' => array(
            'name' => 'Áo dài truyền thống',
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTe142AJI6lINDrOtk0NT9ichloueOP_YdDZqdOyPN8CQ&s=100',
            'Price' => 200000
        ),

        'Sanpham2' => array(
            'name' => 'Áo dài thêu hoa văn',
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTe142AJI6lINDrOtk0NT9ichloueOP_YdDZqdOyPN8CQ&s=100',
            'Price' => 250000
        ),

        'Sanpham3' => array(
            'name' => 'Áo dài cách tân',
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTe142AJI6lINDrOtk0NT9ichloueOP_YdDZqdOyPN8CQ&s=100',
            'Price' => 300000
        ),

        'Sanpham4' => array(
            'name' => 'Áo dài hoa văn hiện đại',
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTe142AJI6lINDrOtk0NT9ichloueOP_YdDZqdOyPN8CQ&s=100',
            'Price' => 350000
        )

    );

    ?>

    <div class="container">

        <?php foreach ($product as $sp) { ?>

            <div class="product">

                <img src="<?php echo htmlspecialchars($sp['image']); ?>"
                     alt="<?php echo htmlspecialchars($sp['name']); ?>">

                <h3>
                    <?php echo htmlspecialchars($sp['name']); ?>
                </h3>

                <p class="price">
                    <?php echo number_format($sp['Price'], 0, ',', '.'); ?> VNĐ
                </p>

            </div>

        <?php } ?>

    </div>

</body>
</html>

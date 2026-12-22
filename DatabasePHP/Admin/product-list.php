```php
<?php
    include 'header.php';
    require_once("../model/connect.php");
    error_reporting(2);


    // Thông báo xóa sản phẩm
    if (isset($_GET['ps'])) {
        echo "<script>alert('Bạn đã xóa sản phẩm thành công!');</script>";
    }

    if (isset($_GET['pf'])) {
        echo "<script>alert('Không thể xóa sản phẩm!');</script>";
    }

    // Thông báo thêm sản phẩm
    if (isset($_GET['addps'])) {
        echo "<script>alert('Bạn đã thêm sản phẩm thành công!');</script>";
    }

    if (isset($_GET['addpf'])) {
        echo "<script>alert('Thêm sản phẩm thất bại!');</script>";
    }
?>
    <link rel="stylesheet" href="products.css">


<div id="page-wrapper">
    <div class="container-fluid">

        <!-- Tiêu đề -->
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">
                    <i class="fa fa-shopping-bag"></i>
                    Danh sách sản phẩm
                </h1>
            </div>
        </div>

        <!-- Khung chứa bảng -->
        <div class="product-container">

            <div class="product-heading">
                <h3><i class="fa fa-list"></i> Quản lý sản phẩm</h3>
                <span>Danh sách tất cả sản phẩm hiện có</span>
            </div>

            <div class="table-responsive">
                <table class="table product-table" id="dataTables-example">

                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên sản phẩm</th>
                            <th>Mã danh mục</th>
                            <th>Hình ảnh</th>
                            <th>Giá</th>
                            <th>Giảm giá</th>
                            <th>Chỉnh sửa</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                            $sql = "SELECT * FROM products ORDER BY id DESC";
                            $result = mysqli_query($conn, $sql);

                            if ($result) {
                                while ($row = mysqli_fetch_assoc($result)) {

                                    if (empty($row['image'])) {
                                        $thumbImage = "";
                                    } else {
                                        $thumbImage = "../" . $row['image'];
                                    }
                        ?>

                        <tr>
                            <td>
                                <span class="product-id">
                                    <?php echo $row['id']; ?>
                                </span>
                            </td>

                            <td class="product-name">
                                <?php echo htmlspecialchars($row['name']); ?>
                            </td>

                            <td>
                                <span class="category-badge">
                                    <?php echo $row['category_id']; ?>
                                </span>
                            </td>

                            <td>
                                <?php if ($thumbImage != "") { ?>
                                    <img
                                        src="<?php echo htmlspecialchars($thumbImage); ?>"
                                        class="product-image"
                                        alt="Ảnh sản phẩm"
                                    >
                                <?php } else { ?>
                                    <span class="no-image">Chưa có ảnh</span>
                                <?php } ?>
                            </td>

                            <td>
                                <span class="price">
                                    <?php echo number_format($row['price']); ?>đ
                                </span>
                            </td>

                            <td>
                                <span class="sale-price">
                                    <?php echo number_format($row['saleprice']); ?>đ
                                </span>
                            </td>

                            <td>
                                <a
                                    href="product-edit.php?idProduct=<?php echo $row['id']; ?>"
                                    class="action-link btn-edit"
                                >
                                    <i class="fa fa-pencil"></i>
                                    Sửa
                                </a>
                            </td>

                            <td>
                                <a
                                    href="product-delete.php?idProducts=<?php echo $row['id']; ?>"
                                    class="action-link btn-delete"
                                    onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');"
                                >
                                    <i class="fa fa-trash"></i>
                                    Xóa
                                </a>
                            </td>
                        </tr>

                        <?php
                                }
                            }
                        ?>
                    </tbody>

                </table>
            </div>
        </div>

    </div>
</div>
```

<?php
session_start();

// 1. Khởi tạo mảng SESSION nếu chưa tồn tại
if (!isset($_SESSION["products"])) {
    $_SESSION["products"] = [];
}

// 2. Kiểm tra dữ liệu được gửi từ FORM
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Lấy thông tin từ FORM
    $productName = $_POST["productName"];
    $productPrice = $_POST["productPrice"];

    // 3. Thêm sản phẩm vào mảng SESSION
    array_push($_SESSION["products"], [
        "name" => $productName,
        "price" => $productPrice
    ]);

    // Chuyển hướng về trang chính
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
</head>

<body>

    <h2>THÊM SẢN PHẨM</h2>

    <form method="POST">

        Tên sản phẩm:
        <input type="text" name="productName" required>
        <br><br>

        Giá sản phẩm:
        <input type="number" name="productPrice" required>
        <br><br>

        <button type="submit">Thêm sản phẩm</button>

    </form>

    <h2>DANH SÁCH SẢN PHẨM</h2>

    <?php
    // 4. Kiểm tra mảng SESSION có tồn tại không
    if (isset($_SESSION["products"])) {

        // 5. Duyệt mảng bằng FOREACH
        foreach ($_SESSION["products"] as $index => $item) {

            echo "Sản phẩm " . ($index + 1) . "<br>";
            echo "Tên: " . htmlspecialchars($item["name"]) . "<br>";
            echo "Giá: " . number_format($item["price"]) . " VNĐ<br><br>";

        }

    } else {

        echo "Danh sách sản phẩm chưa tồn tại!";

    }
    ?>

</body>
</html>

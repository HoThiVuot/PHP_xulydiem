
<?php
session_start();

// 1. Khai báo danh sách sản phẩm bằng SESSION
$_SESSION["products"] = [
    [
        "name" => "Đầm trắng xòe",
        "price" => 150000,
        "image" => "https://247store.vn/uploads/products/20241219/z6128935960040b1ff4fcb645b281968dee5950a9dd441.jpg"
    ],
    [
        "name" => "Váy nữ xinh",
        "price" => 350000,
        "image" => "https://cdn.elle.vn/bjHHCUaBI3-jxRoADekMprM70cmfgjLVObWntuzIAg8/quality:82/aHR0cHM6Ly9iYXNlYXBpLmVsbGUudm4vdXBsb2Fkcy84Xzk4YTMzMjQxYWYucG5n.webp"
    ],
    [
        "name" => "Váy Lsoul",
        "price" => 950000,
        "image" => "https://down-vn.img.susercontent.com/file/vn-11134207-81ztc-mso5b7x9z6dic6"
    ],
    [
        "name" => "Áo Mangto nữ",
        "price" => 550000,
        "image" => "https://down-vn.img.susercontent.com/file/vn-11134207-81ztc-mso8aeqa6kna51"
    ]
];
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .product-list {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            gap: 20px;
        }

        .product {
            width: 180px;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
        }

        .product img {
            width: 150px;
            height: 150px;
            object-fit: cover;
        }
    </style>
</head>

<body>

    <h2>DANH SÁCH SẢN PHẨM</h2>

    <div class="product-list">

        <?php
        // 2. Kiểm tra mảng có tồn tại không
        if (isset($_SESSION["products"])) {

            // 3. Duyệt mảng bằng FOREACH
            foreach ($_SESSION["products"] as $index => $item) {

                echo "<div class='product'>";
                echo "<strong>Sản phẩm " . ($index + 1) . "</strong><br>";
                echo "<img src='" . $item["image"] . "' alt='" . $item["name"] . "'>";
                echo "<br>Tên: " . $item["name"];
                echo "<br>Giá: " . number_format($item["price"]) . " VNĐ";
                echo "</div>";
            }

        } else {

            echo "Danh sách sản phẩm chưa tồn tại!";

        }
        ?>

    </div>

</body>
</html>

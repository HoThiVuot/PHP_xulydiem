<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  
<?php
$Sanpham = array(
    array(
        "id" => 1,
        "name" => "Áo dài truyền thống",
        "image" => "https://lamia.com.vn/storage/so-mi/huy09508.jpg",
        "price" => 10987340
    ),
    array(
        "id" => 2,
        "name" => "Áo dài cách tân",
        "image" => "https://bizweb.dktcdn.net/100/456/597/products/lad408-jpeg-35964394-52a5-409c-9f12-bfa15d6078fe.jpg?v=1775909473363",
        "price" => 850000
    ),
    array(
        "id" => 3,
        "name" => "Áo dài trắng",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR2_gjY7Hp9aR9hpgeOQ6Opfwr4BJvLBgg6Zm8htvDmSbxvJpNFBpU4UD4z&s=10",
        "price" => 750000
    ),
    array(
        "id" => 4,
        "name" => "Áo dài hoa sen",
        "image" => "https://lorienthaus.com/cdn/shop/articles/blog-aodai-ad21.jpg?v=1793047429",
        "price" => 1200000
    ),
    array(
        "id" => 5,
        "name" => "Áo dài đỏ",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSk2_hd57g_JiFQtFPY7KCngkZtc-Wk8x_uOkV7tQOHx_x8f0GejuaswOw&s=10",
        "price" => 950000
    ),
    array(
        "id" => 6,
        "name" => "Áo dài xanh",
        "image" => "https://cdn.hstatic.net/products/200001084062/fb9f4b2d-5b57-4817-b677-a6cf21c8985b_15c20f9c2f9f4804911ccb8a37f6d4cb_master.jpg",
        "price" => 890000
    ),
    array(
        "id" => 7,
        "name" => "Áo dài ren",
        "image" => "https://images2.thanhnien.vn/528068263637045248/2025/12/4/edit-ao-dai-nhieu-lop-oyster-4-17648225769501170437666.jpeg",
        "price" => 1350000
    ),
    array(
        "id" => 8,
        "name" => "Áo dài dự tiệc",
        "image" => "https://pos.nvncdn.com/af3c03-152482/ps/20260119_GX6OpZprV4.jpeg?v=1768811283",
        "price" => 1500000
    )
);

// 2. XỬ LÝ THÊM SẢN PHẨM
if (isset($_POST["them"])) {
    $idMoi = 1;

    foreach ($Sanpham as $sp) {
        if ($sp["id"] >= $idMoi) {
            $idMoi = $sp["id"] + 1;
        }
    }

    $sanPhamMoi = array(
        "id" => $idMoi,
        "name" => $_POST["name"],
        "image" => $_POST["image"],
        "price" => intval($_POST["price"])
    );

    array_push($Sanpham, $sanPhamMoi);
}

// 3. XỬ LÝ SỬA SẢN PHẨM
if (isset($_POST["sua"])) {
    foreach ($Sanpham as $key => $sp) {
        if ($sp["id"] == $_POST["id"]) {
            $Sanpham[$key]["name"] = $_POST["name"];
            $Sanpham[$key]["image"] = $_POST["image"];
            $Sanpham[$key]["price"] = intval($_POST["price"]);
        }
    }
}

// 4. XỬ LÝ XÓA SẢN PHẨM
if (isset($_POST["xoa"])) {
    foreach ($Sanpham as $key => $sp) {
        if ($sp["id"] == $_POST["id"]) {
            unset($Sanpham[$key]);
        }
    }
}

// 5. LẤY THÔNG TIN SẢN PHẨM CẦN SỬA
$sanPhamSua = null;

if (isset($_GET["edit"])) {
    foreach ($Sanpham as $sp) {
        if ($sp["id"] == $_GET["edit"]) {
            $sanPhamSua = $sp;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm áo dài</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }

        h1, h2 {
            text-align: center;
            color: darkred;
        }

        .form-box {
            background-color: white;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 8px;
        }

        .form-box input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button, .edit-link {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            display: inline-block;
            margin: 3px;
        }

        .add-btn {
            background-color: seagreen;
        }

        .edit-btn {
            background-color: steelblue;
        }

        .delete-btn {
            background-color: firebrick;
        }

        .cart-btn {
            background-color: darkorange;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .product-card {
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }

        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .price {
            color: firebrick;
            font-weight: bold;
        }

        #cartPanel {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            display: none;
            border-radius: 8px;
        }

        @media (max-width: 900px) {
            .products {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .products {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <h1>SHOP ÁO DÀI</h1>

    <!-- GIỎ HÀNG -->
    <div style="text-align: right;">
        <button class="cart-btn" onclick="toggleCart()">
            Giỏ hàng (<span id="cartCount">0</span>)
        </button>
    </div>

    <div id="cartPanel">
        <h2>GIỎ HÀNG CỦA BẠN</h2>
        <div id="cartItems"></div>
        <h3>Tổng tiền: <span id="cartTotal">0</span> VNĐ</h3>
        <button class="delete-btn" onclick="clearCart()">Xóa giỏ hàng</button>
    </div>

    <!-- FORM THÊM VÀ SỬA -->
    <div class="form-box">

        <?php if ($sanPhamSua != null) { ?>

            <h2>SỬA SẢN PHẨM</h2>

            <form method="post">
                <input type="hidden" name="id"
                    value="<?php echo $sanPhamSua["id"]; ?>">

                <label>Tên sản phẩm:</label>
                <input type="text" name="name"
                    value="<?php echo htmlspecialchars($sanPhamSua["name"]); ?>"
                    required>

                <label>Đường dẫn hình ảnh:</label>
                <input type="text" name="image"
                    value="<?php echo htmlspecialchars($sanPhamSua["image"]); ?>"
                    required>

                <label>Giá sản phẩm:</label>
                <input type="number" name="price"
                    value="<?php echo $sanPhamSua["price"]; ?>"
                    required>

                <button type="submit" name="sua" class="edit-btn">
                    Cập nhật sản phẩm
                </button>

                <a href="index.php">Hủy</a>
            </form>

        <?php } else { ?>

            <h2>THÊM SẢN PHẨM</h2>

            <form method="post">
                <label>Tên sản phẩm:</label>
                <input type="text" name="name"
                    placeholder="Nhập tên sản phẩm" required>

                <label>Đường dẫn hình ảnh:</label>
                <input type="text" name="image"
                    placeholder="Nhập đường dẫn hình ảnh" required>

                <label>Giá sản phẩm:</label>
                <input type="number" name="price"
                    placeholder="Nhập giá sản phẩm" required>

                <button type="submit" name="them" class="add-btn">
                    Thêm sản phẩm
                </button>
            </form>

        <?php } ?>

    </div>

    <!-- DANH SÁCH SẢN PHẨM -->
    <h2>DANH SÁCH SẢN PHẨM</h2>

    <div class="products">

        <?php foreach ($Sanpham as $sp) { ?>

            <div class="product-card">

                <img src="<?php echo htmlspecialchars($sp["image"]); ?>"
                    alt="<?php echo htmlspecialchars($sp["name"]); ?>">

                <h3>
                    <?php echo htmlspecialchars($sp["name"]); ?>
                </h3>

                <p class="price">
                    <?php echo number_format($sp["price"], 0, ",", "."); ?> VNĐ
                </p>

                <button class="cart-btn"
                    onclick="addToCart(
                        <?php echo $sp['id']; ?>,
                        '<?php echo htmlspecialchars(addslashes($sp['name']), ENT_QUOTES); ?>',
                        <?php echo $sp['price']; ?>
                    )">
                    Thêm vào giỏ
                </button>

                <a class="edit-link edit-btn"
                    href="index.php?edit=<?php echo $sp['id']; ?>">
                    Sửa
                </a>

                <form method="post"
                    onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">

                    <input type="hidden" name="id"
                        value="<?php echo $sp['id']; ?>">

                    <button type="submit" name="xoa" class="delete-btn">
                        Xóa
                    </button>

                </form>

            </div>

        <?php } ?>

    </div>

    <script>
        // LẤY GIỎ HÀNG TỪ LOCAL STORAGE
        let cart = JSON.parse(localStorage.getItem("aoDaiCart")) || {};

        // THÊM SẢN PHẨM VÀO GIỎ HÀNG
        function addToCart(id, name, price) {
            if (cart[id]) {
                cart[id].quantity++;
            } else {
                cart[id] = {
                    name: name,
                    price: price,
                    quantity: 1
                };
            }

            saveCart();
        }

        // LƯU GIỎ HÀNG
        function saveCart() {
            localStorage.setItem("aoDaiCart", JSON.stringify(cart));
            renderCart();
        }

        // HIỂN THỊ GIỎ HÀNG
        function renderCart() {
            let cartItems = document.getElementById("cartItems");
            let cartCount = document.getElementById("cartCount");
            let cartTotal = document.getElementById("cartTotal");

            let html = "";
            let count = 0;
            let total = 0;

            for (let id in cart) {
                let item = cart[id];

                count += item.quantity;
                total += item.price * item.quantity;

                html += `
                    <p>
                        ${item.name} -
                        ${item.quantity} sản phẩm -
                        ${item.price.toLocaleString("vi-VN")} VNĐ

                        <button onclick="removeItem(${id})">
                            Xóa
                        </button>
                    </p>
                `;
            }

            cartItems.innerHTML = html;
            cartCount.innerHTML = count;
            cartTotal.innerHTML = total.toLocaleString("vi-VN");
        }

        // XÓA MỘT SẢN PHẨM KHỎI GIỎ HÀNG
        function removeItem(id) {
            delete cart[id];
            saveCart();
        }

        // XÓA TOÀN BỘ GIỎ HÀNG
        function clearCart() {
            cart = {};
            saveCart();
        }

        // ẨN / HIỆN GIỎ HÀNG
        function toggleCart() {
            let panel = document.getElementById("cartPanel");

            if (panel.style.display == "none") {
                panel.style.display = "block";
            } else {
                panel.style.display = "none";
            }
        }

        renderCart();
    </script>

</body>
</html>
  
</body>
</html>
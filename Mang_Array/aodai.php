<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Áo Dài </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
        }
        .products {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        .product {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 8px;
        }
        .product img {
            width: 100%;
            height: 320px;
            object-fit: contain;
            display: block;
        }
        .cart-header {
            display: flex;
            justify-content: flex-end;
            position: relative;
            margin-bottom: 16px;
        }
        .cart-toggle,
        .add-to-cart {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            border-radius: 6px;
            background: #8b1e3f;
            color: white;
            cursor: pointer;
            padding: 10px 14px;
        }
        .cart-toggle svg,
        .add-to-cart svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 2;
        }
        .cart-count {
            min-width: 20px;
            border-radius: 10px;
            background: white;
            color: #8b1e3f;
            font-weight: bold;
            text-align: center;
        }
        .cart-panel {
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 16px;
        }
        .cart-panel ul {
            padding-left: 20px;
        }
        .add-to-cart {
            width: 100%;
        }
        .cart-message {
            min-height: 1.5em;
        }
        @media (max-width: 800px) {
            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 480px) {
            .products {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php
    $Sanpham = array (
        "sp1" => array (
            "name" => "Áo Dài Traditional",
            "image" =>"https://bizweb.dktcdn.net/100/456/597/products/lad408-jpeg-35964394-52a5-409c-9f12-bfa15d6078fe.jpg?v=1775909473363",
            "price" => " 10.987.340"
        ),
        "sp2" => array (
            "name" => "Áo Dài Tứ Thân",
            "image" => "https://images2.thanhnien.vn/528068263637045248/2025/12/4/edit-ao-dai-nhieu-lop-oyster-4-17648225769501170437666.jpeg",
            "price" => " 12.987.340"
        ),
        "sp3" => array (
            "name" => "Áo Dài Cách Tân",
            "image" => "https://cdn.hstatic.net/products/200000182297/ad024022582663450401p1699dt_q024122782663450401p799dt.jpg__13__8692d10873b64fc7ac7d9599c0709e02_1024x1024.png",
            "price" => " 15.987.340"
        ),
         "sp4" => array (
            "name" => "Áo Dài thêu Hoa",
            "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSk2_hd57g_JiFQtFPY7KCngkZtc-Wk8x_uOkV7tQOHx_x8f0GejuaswOw&s=10",
            "price" => " 11.987.340"
         ),
            "sp5" => array (
            "name" => "Áo Dài Lamia",
            "image" => "https://aodainhaann.com/wp-content/uploads/2025/05/IMG_7920.jpeg",
            "price" => " 11.987.340"
         ),
              "sp6" => array (
            "name" => "Áo Dài DINGLE",
            "image" => "https://cdn.hstatic.net/products/200000182297/f_5537dfb3191243288d2a3094d558d8aa_1024x1024.jpg",
            "price" => " 11.987.340"
         ),
              "sp7" => array (
            "name" => "Áo Dài Xanh biếc ",
            "image" => "https://cdn.hstatic.net/products/200001084062/fb9f4b2d-5b57-4817-b677-a6cf21c8985b_15c20f9c2f9f4804911ccb8a37f6d4cb_master.jpg",
            "price" => " 11.987.340"
         ),
              "sp8" => array (
            "name" => "Áo Dài Hồng Sen",
            "image" => "https://cdn.hstatic.net/products/200000182297/ad023622582663560601p1699dt_q023822782663530401p799dt.jpg__3__1e6c45f11eb94da8bd44e7ab57d3725c_1024x1024.png",
            "price" => " 11.987.340"
         ),
    );
    ?>

    <h1>Danh sách áo dài</h1>
    <div class="cart-header">
        <button class="cart-toggle" id="cartToggle" type="button" aria-expanded="false" aria-controls="cartPanel">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"></path>
            </svg>
            Giỏ hàng <span class="cart-count" id="cartCount">0</span>
        </button>
    </div>
    <section class="cart-panel" id="cartPanel" hidden>
        <h2>Giỏ hàng của bạn</h2>
        <p id="emptyCart">Chưa có sản phẩm nào.</p>
        <ul id="cartItems"></ul>
        <p><strong>Tổng cộng: <span id="cartTotal">0</span> VNĐ</strong></p>
    </section>
    <p class="cart-message" id="cartMessage" aria-live="polite"></p>

    <div class="products">
        <?php foreach ($Sanpham as $id => $sp) { ?>
            <article class="product">
                <img
                    src="<?= htmlspecialchars($sp["image"], ENT_QUOTES, "UTF-8") ?>"
                    alt="<?= htmlspecialchars($sp["name"], ENT_QUOTES, "UTF-8") ?>"
                >
                <h2><?= htmlspecialchars($sp["name"], ENT_QUOTES, "UTF-8") ?></h2>
                <p>Giá: <?= htmlspecialchars(trim($sp["price"]), ENT_QUOTES, "UTF-8") ?> VNĐ</p>
                <button
                    class="add-to-cart"
                    type="button"
                    data-product-id="<?= htmlspecialchars($id, ENT_QUOTES, "UTF-8") ?>"
                    data-product-name="<?= htmlspecialchars($sp["name"], ENT_QUOTES, "UTF-8") ?>"
                    data-product-price="<?= (int) preg_replace('/\D/', '', $sp["price"]) ?>"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"></path>
                    </svg>
                    Thêm vào giỏ
                </button>
            </article>
        <?php } ?>
    </div>
    <script>
        const cartKey = "aoDaiCart";
        const cartCount = document.getElementById("cartCount");
        const cartItems = document.getElementById("cartItems");
        const cartTotal = document.getElementById("cartTotal");
        const emptyCart = document.getElementById("emptyCart");
        const cartMessage = document.getElementById("cartMessage");
        const cartPanel = document.getElementById("cartPanel");
        const cartToggle = document.getElementById("cartToggle");
        let cart = {};

        try {
            const savedCart = localStorage.getItem(cartKey);
            cart = savedCart ? JSON.parse(savedCart) : {};
        } catch (error) {
            cartMessage.textContent = "Không đọc được giỏ hàng đã lưu trong trình duyệt.";
            console.error(error);
        }

        function renderCart() {
            cartItems.replaceChildren();
            let itemCount = 0;
            let total = 0;

            Object.values(cart).forEach(item => {
                itemCount += item.quantity;
                total += item.price * item.quantity;

                const row = document.createElement("li");
                row.textContent = `${item.name} — ${item.quantity} x ${item.price.toLocaleString("vi-VN")} VNĐ`;
                cartItems.appendChild(row);
            });

            cartCount.textContent = itemCount;
            cartTotal.textContent = total.toLocaleString("vi-VN");
            emptyCart.hidden = itemCount > 0;
        }

        function saveCart() {
            try {
                localStorage.setItem(cartKey, JSON.stringify(cart));
            } catch (error) {
                cartMessage.textContent = "Không thể lưu giỏ hàng trên trình duyệt này.";
                console.error(error);
            }
        }

        document.querySelectorAll(".add-to-cart").forEach(button => {
            button.addEventListener("click", () => {
                const id = button.dataset.productId;
                if (!cart[id]) {
                    cart[id] = {
                        name: button.dataset.productName,
                        price: Number(button.dataset.productPrice),
                        quantity: 0
                    };
                }
                cart[id].quantity += 1;
                saveCart();
                renderCart();
                cartMessage.textContent = `Đã thêm ${cart[id].name} vào giỏ hàng.`;
            });
        });

        cartToggle.addEventListener("click", () => {
            cartPanel.hidden = !cartPanel.hidden;
            cartToggle.setAttribute("aria-expanded", String(!cartPanel.hidden));
        });

        renderCart();
    </script>
</body>
</html>
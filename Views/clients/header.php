<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4/dist/css/splide.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4/dist/js/splide.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <style>
        .cart-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            backdrop-filter: blur(2px);
            display: none;
            z-index: 90;
        }


        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -520px;
            width: 420px;
            height: 100vh;
            background: #fff;
            box-shadow: -4px 0 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: 0.35s ease;
            overflow-y: auto;
            z-index: 100;
            font-family: Arial, sans-serif;
        }

        .cart-sidebar.open {
            right: 0;
        }

        .cart-close {
            font-size: 24px;
            cursor: pointer;
            float: right;
        }


        .cart-item {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item img {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 8px;
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-info h4 {
            font-size: 15px;
            margin-bottom: 4px;
        }

        .cart-item-info p {
            font-size: 14px;
            color: #666;
        }


        .cart-item-remove {
            cursor: pointer;
            font-size: 18px;
            color: #999;
            transition: 0.2s;
        }

        .cart-item-remove:hover {
            color: #333;
        }

        .cart-total {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 2px solid #eee;
        }

        .cart-total p {
            display: flex;
            justify-content: space-between;
            margin: 6px 0;
        }

        .cart-total p span:last-child {
            font-weight: bold;
            color: #d47d0c;
        }

        .cart-buttons button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            margin-top: 10px;
            cursor: pointer;
            font-size: 15px;
        }

        .view-cart-btn {
            background: #f2f2f2;
        }

        .checkout-btn {
            background: #d47d0c;
            color: #fff;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 15px;
            background: #ffd400;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
            font-family: 'Arial', sans-serif;
            height: 60px;
        }

        header .logo img {
            width: 100px;
            transition: transform 0.3s ease;
        }

        header .logo img:hover {
            transform: scale(1.05);
        }

        header nav ul {
            display: flex;
            list-style: none;
            gap: 15px;
            margin: 0;
            padding: 0;
            font-size: 14px;
        }

        header nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 4px 8px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        header nav ul li a:hover {
            background: #d47d0c;
            color: #fff;
        }

        header .search-bar {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        header .search-bar input[type="text"] {
            padding: 7px 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            outline: none;
            width: 300px;
            font-size: 13px;
            transition: border 0.3s ease;
        }

        header .search-bar input[type="text"]:focus {
            border-color: #d47d0c;
        }

        header .search-bar button {
            padding: 7px 25px;
            background: #d47d0c;
            border: none;
            color: #fff;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            transition: background 0.3s ease;
        }

        header .search-bar button:hover {
            background: #b35f00;
        }

        header ul.auth {
            display: flex;
            align-items: center;
            list-style: none;
            gap: 10px;
            margin: 0;
            padding: 0;
            font-size: 13px;
        }

        header ul.auth li a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 4px 8px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        header ul.auth li a:hover {
            background: #d47d0c;
            color: #fff;
        }

        header ul.auth li.account .account-menu {
            top: 32px;
            padding: 6px 10px;
        }

        header ul.auth li.account .account-menu a {
            padding: 4px 10px;
        }

        #cart-toggle {
            font-size: 16px;
        }

        #cart-count {
            font-size: 11px;
            top: -6px;
            right: -8px;
            padding: 2px 5px;
        }

        .user-icon {
            position: relative;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .user-icon .icon-btn {
            width: 30px;
            height: 30px;
            cursor: pointer;
        }

        .user-icon .dropdown-menu {
            position: absolute;
            top: 38px;
            right: 0;
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            padding: 8px 0;
            width: 140px;
            display: none;
            z-index: 888;
        }

        .user-icon:hover .dropdown-menu,
        .user-icon.active .dropdown-menu {
            display: block;
        }

        .dropdown-menu a {
            display: block;
            padding: 8px 12px;
            font-size: 14px;
            color: #333;
            text-decoration: none;
        }

        .dropdown-menu a:hover {
            background: #ffd400;
        }

        .fa-solid,
        .fas {
            width: 28px;
            font-size: 18px;
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">
            <a href="?c="><img src="images/unnamed-removebg-preview.png" alt="" width="100px"></a>
        </div>
        <nav>
            <ul>
                <li><a href="?c=">Trang chủ</a></li>
                <li><a href="?act=khuyenmai">Khuyến mãi</a></li>
                <li><a href="?c=danh-sach">Điện thoại</a></li>
                <li><a href="">Phụ kiện </a></li>
                <li><a href="">Trả góp</a></li>
                <li><a href="">Bảo hành</a></li>
                <li><a href="">Liên hệ</a></li>
            </ul>
        </nav>
        <div class="search-bar">
            <form method="get" action="?c=tim-kiem" style="display:flex;gap:6px;align-items:center;">
                <input type="hidden" name="c" value="tim-kiem">
                <input type="text" name="q" placeholder="Tìm điện thoại, phụ kiện..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" />
                <button type="submit">Tìm</button>
            </form>
        </div>
        <ul class="auth">
            <?php if (!isset($_SESSION['user'])): ?>
                <li class="user-icon">
                    <i class="fas fa-user" class="icon-btn" style="font-size:20px;"></i>
                    <div class="dropdown-menu">
                        <a href="?c=login">Đăng nhập</a>
                        <a href="?c=register">Đăng ký</a>
                    </div>
                </li>
            <?php else: ?>
                <li class="user-icon">
                    <img src="images/unnamed.png" class="icon-btn" style="border-radius:50%;">
                    <span class="username"><?= htmlspecialchars($_SESSION['user']['username']) ?></span>
                    <div class="dropdown-menu">
                        <a href="?c=logout">Đăng xuất</a>
                    </div>
                </li>
            <?php endif; ?>

            <li>
                <a href="javascript:void(0)" id="cart-toggle">🛒
                    <span id="cart-count" style="background:#d47d0c;color:#fff;padding:2px 6px;border-radius:20px;font-size:12px;margin-left:6px;">0</span>
                </a>
            </li>
        </ul>

        <div class="cart-overlay" onclick="closeCart()"></div>
        <div class="cart-sidebar">

            <span class="cart-close" onclick="closeCart()">✕</span>

            <h2>Giỏ hàng</h2>

            <div id="cart-contents">
                <p>Đang tải...</p>
            </div>

            <div class="cart-total">
                <p>
                    <span>Tổng</span>
                    <span id="cart-total">0 đ</span>
                </p>
            </div>
            <div class="cart-buttons">
                <a href="?c=gio-hang" class="view-cart-btn">Xem giỏ hàng</a>
                <a href="?c=thanhtoan" class="checkout-btn">Thanh toán</a>
            </div>
        </div>
    </header>
    <script>
        document.getElementById('cart-toggle').addEventListener('click', function() {
            openCart();
        });

        function openCart() {
            document.querySelector(".cart-overlay").style.display = "block";
            document.querySelector(".cart-sidebar").classList.add("open");
            fetchCartSummary();
        }

        function closeCart() {
            document.querySelector(".cart-overlay").style.display = "none";
            document.querySelector(".cart-sidebar").classList.remove("open");
        }

        function moneyFormat(n) {
            return new Intl.NumberFormat('vi-VN').format(n) + ' đ';
        }

        const BASE_URL = '<?= BASE_URL ?>';

        function renderCart(items) {
            const container = document.getElementById('cart-contents');
            if (!items || items.length === 0) {
                container.innerHTML = '<p>Giỏ hàng trống.</p>';
                document.getElementById('cart-total').textContent = '0 đ';
                document.getElementById('cart-count').textContent = '0';
                return;
            }
            let html = '';
            items.forEach(item => {
                let img = item['image'] || '';
                let imageSrc = img.startsWith('http') || img.startsWith('/') ? img : (BASE_URL + img);
                html += `
                <div class="cart-item" data-id="${item['id']}">
                    <img src="${imageSrc}" alt="">
                    <div class="cart-item-info">
                        <h4>${item['name']}</h4>
                        <p>${moneyFormat(item['price'])}</p>
                        <div style="margin-top:8px;">
                            <button type="button" onclick="changeQty(${item['id']}, ${item['quantily']} - 1)">-</button>
                            <input style="width:50px;text-align:center;" type="number" id="qty-${item['id']}" value="${item['quantily']}" min="1">
                            <button type="button" onclick="changeQty(${item['id']}, ${item['quantily']} + 1)">+</button>
                        </div>
                    </div>
                    <span class="cart-item-remove" onclick="removeItem(${item['id']})">×</span>
                </div>
                `;
            });
            container.innerHTML = html;
        }

        async function fetchCartSummary() {
            try {
                const res = await fetch('?c=cart-ajax-summary');
                const data = await res.json();
                if (data.ok) {
                    renderCart(data.items);
                    document.getElementById('cart-total').textContent = moneyFormat(data.total);
                    document.getElementById('cart-count').textContent = data.count || 0;
                }
            } catch (e) {
                console.error(e);
            }
        }

        async function removeItem(id) {
            try {
                const res = await fetch('?c=cart-ajax-remove&id=' + id);
                const data = await res.json();
                if (data.ok) {
                    renderCart(data.items);
                    document.getElementById('cart-total').textContent = moneyFormat(data.total);
                    document.getElementById('cart-count').textContent = data.count || 0;
                }
            } catch (e) {
                console.error(e);
            }
        }

        let qtyTimeouts = {};

        function changeQty(id, newQty) {
            if (newQty < 1) return;
            document.getElementById('qty-' + id).value = newQty;
            clearTimeout(qtyTimeouts[id]);
            qtyTimeouts[id] = setTimeout(async () => {
                try {
                    const form = new FormData();
                    form.append('id', id);
                    form.append('quantily', newQty);
                    const res = await fetch('?c=cart-ajax-update', {
                        method: 'POST',
                        body: form
                    });
                    const data = await res.json();
                    if (data.ok) {
                        renderCart(data.items);
                        document.getElementById('cart-total').textContent = moneyFormat(data.total);
                        document.getElementById('cart-count').textContent = data.count || 0;
                    }
                } catch (e) {
                    console.error(e);
                }
            }, 300);
        }
        document.addEventListener('DOMContentLoaded', function() {
            fetchCartSummary();
        });
    </script>
    <script>
        document.querySelectorAll('.user-icon').forEach(icon => {
            icon.addEventListener('click', function(e) {
                this.classList.toggle('active');
                e.stopPropagation();
            });
        });

        document.addEventListener('click', function() {
            document.querySelectorAll('.user-icon').forEach(i => i.classList.remove('active'));
        });
    </script>
<?php include_once "header.php" ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


<style>
    .double-banner-slider {
        margin: 20px auto;
        max-width: 1180px;
        padding: 0 15px;
    }

    .double-banner-slider .swiper-slide {
        text-align: center;
    }

    .double-banner-slider img {
        width: 100%;
        height: auto;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        transition: transform 0.4s;
    }

    .double-banner-slider img:hover {
        transform: scale(1.02);
    }

    .double-banner-slider .swiper-button-next,
    .double-banner-slider .swiper-button-prev {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .double-banner-slider .swiper-button-next:after,
    .double-banner-slider .swiper-button-prev:after {
        font-size: 24px;
        color: #333;
        font-weight: bold;
    }

    .home-banner-slider {
        max-width: 1300px;
        margin: 20px auto;
        padding: 0 15px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        position: relative;
    }

    .home-banner-slider img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 16px;
        transition: transform 0.4s;
    }

    .home-banner-slider:hover img {
        transform: scale(1.02);
    }

    .home-banner-slider .swiper-button-next,
    .home-banner-slider .swiper-button-prev {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .home-banner-slider .swiper-button-next:after,
    .home-banner-slider .swiper-button-prev:after {
        font-size: 24px;
        color: #333;
        font-weight: bold;
    }

    .homepage-banner-slider-full {
        width: 100vw;
        height: 500px;
        overflow: hidden;
        position: relative;
    }

    .homepage-banner-slider-full .swiper-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
        display: block;
        transition: transform 0.5s;
    }

    .homepage-banner-slider-full:hover img {
        transform: scale(1.02);
    }

    .homepage-next-full,
    .homepage-prev-full {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.7);
        border-radius: 50%;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .homepage-next-full:after,
    .homepage-prev-full:after {
        font-size: 24px;
        color: #333;
        font-weight: bold;
    }

    .homepage-pagination-full {
        bottom: 15px !important;
    }

    .price-old {
        text-decoration: line-through;
        color: #d4d3d3ff;
        font-size: 15px;
    }

    .event-section {
        background: linear-gradient(180deg, #ee2a24 0%, #c10d00 100%);
        padding: 30px 0 50px;
        margin: 20px 0;
        position: relative;
        overflow: hidden;
    }

    .event-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('https://cdn.tgdd.vn/2024/12/banner/noel-bg-pattern.png') repeat;
        opacity: 0.12;
        pointer-events: none;
    }

    .social-block,
    .search-trend-block {
        max-width: 1140px;
        margin: 40px auto;
        padding: 20px;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .social-block h3,
    .search-trend-block h3 {
        font-size: 20px;
        margin: 0 0 15px;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .social-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .social-item {
        text-align: center;
        padding: 15px;
        border-radius: 16px;
        background: #f8f9fa;
        transition: all 0.3s;
    }

    .social-item:hover {
        background: #e3f2fd;
        transform: translateY(-5px);
    }

    .social-item img {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin-bottom: 10px;
    }

    .social-item p {
        margin: 8px 0 0;
        font-size: 14px;
        color: #555;
    }

    .search-trend-block ul {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .search-trend-block li {
        background: #f5f5f5;
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 14px;
        color: #333;
    }

    .search-trend-block li:hover {
        background: #d47d0c;
        color: white;
    }

    .tgdd-social-section {
        margin: 40px 0;
        padding: 0 15px;
    }

    .tgdd-social-block {
        max-width: 1100px;
        margin: 0 auto;
        background: #fff;
        border-radius: 20px;
        padding: 24px 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 2px solid #ffffffff;
        position: relative;
        overflow: hidden;
    }


    .tgdd-social-block h3 {
        font-size: 24px;
        font-weight: bold;
        color: #333;
        margin: 0 0 20px 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .tgdd-social-block h3::before {
        content: "";
        display: block;
        width: 36px;
        height: 36px;
        background: url('https://cdn.tgdd.vn/2024/12/crop/icon-laurel-36x36.png') no-repeat center;
        background-size: contain;
        flex-shrink: 0;
    }

    .tgdd-social-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }


    .tgdd-social-item {
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease;
    }

    .tgdd-social-item:hover {
        transform: translateY(-6px);
    }

    .tgdd-social-item img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        margin-bottom: 12px;
    }

    .why-item i {
        font-size: 50px;
        color: #ffd400;
        margin-bottom: 15px;
    }

    .tgdd-social-item p {
        font-size: 15px;
        line-height: 1.45;
        color: #333;
        margin: 0 0 10px 0;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex-grow: 1;
    }

    .tgdd-social-item a {
        color: #ffd400;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        align-self: flex-start;
    }

    .tgdd-social-item a:hover {
        text-decoration: underline;
    }

    .tgdd-social-more {
        text-align: center;
        margin-top: 25px;
    }

    .tgdd-social-more a {
        color: #ffd400;
        font-weight: bold;
        text-decoration: none;
        font-size: 16px;
    }

    .tgdd-social-more a:hover {
        text-decoration: underline;
    }

    @media (max-width: 1024px) {
        .tgdd-social-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .tgdd-social-grid {
            grid-template-columns: 1fr;
        }

        .tgdd-social-block h3 {
            font-size: 20px;
        }
    }

    .tgdd-social-item1 img {
        width: 100%;
        height: 467px;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgb(0 0 0 / 10%);
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }

    .tgdd-social-item1 img:hover {
        transform: scale(1.02);
    }

    .product-item img:hover {
        transition: all 0.3s ease;
        transform: scale(1.05);
    }

    /* ===== WHY CHOOSE TECHZ ===== */
    .why-choose {
        max-width: 1200px;
        margin: 60px auto 20px;
        text-align: center;
    }

    .why-choose h2 {
        font-size: 28px;
        color: #3060ff;
        margin-bottom: 40px;
        font-weight: 700;
    }

    .why-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        padding: 0 20px;
    }

    .why-item {
        text-align: center;
        padding: 15px;
        transition: 0.3s;
    }

    .why-item:hover {
        transform: translateY(-5px);
    }

    .why-item img {
        width: 60px;
        margin-bottom: 10px;
    }

    .why-item h4 {
        font-size: 16px;
        font-weight: bold;
        color: #444;
        margin-bottom: 5px;
    }

    .why-item p {
        font-size: 13px;
        color: #777;
    }

    /* ===== PRODUCT HOT SECTION TITLE ===== */
    .hot-title {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        color: #3060ff;
        margin: 80px 0 30px;
    }

    .hot-slider {
        position: relative;
        width: 100%;
        max-width: 1200px;
        margin: 20px auto 60px;
        overflow: hidden;
    }

    .hot-track {
        display: flex;
        gap: 20px;
        transition: transform 0.5s ease;
    }

    .hot-item {
        min-width: 250px;
        background: #fff;
        padding: 15px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .hot-item img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-radius: 10px;
    }

    /* Nút điều hướng */
    .nav-btn {
        position: absolute;
        top: 40%;
        transform: translateY(-50%);
        background: #ffffffaa;
        border: none;
        font-size: 26px;
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 50%;
        z-index: 10;
        transition: 0.2s;
    }

    .nav-btn:hover {
        background: #ffffffee;
    }

    .prev {
        left: 10px;
    }

    .next {
        right: 10px;
    }

    /* BADGE NEW / HOT / SALE TRÊN ĐẦU SẢN PHẨM */
    .product-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #ff3b30;
        color: #fff;
        padding: 5px 10px;
        font-size: 13px;
        font-weight: bold;
        border-radius: 6px;
        z-index: 10;
    }

    .product-badge.new {
        background: #ffd400;
        /* xanh lá */
    }

    .product-badge.hot {
        background: #ff9900;
        /* cam */
    }

    .product-badge.sale {
        background: #d400ff;
        /* tím */
    }

    /* Cho khung sản phẩm có position để hiển thị badge */
    .hot-item,
    .product-item {
        position: relative;
    }

    .title-animate {
        font-size: 32px;
        font-weight: bold;
        color: #ffffffff;
        display: inline-block;
        overflow: hidden;
        white-space: nowrap;
        width: 0;
        animation: reveal 4s ease-in-out infinite;
    }

    @keyframes reveal {
        0% {
            width: 0;
        }

        50% {
            width: 100%;
        }

        100% {
            width: 0;
        }
    }

    .product-list-area h2 {
        font-size: 28px;
        color: #3060ff;
        margin-bottom: 40px;
        font-weight: 700;
    }

    .how h2 {
        font-size: 28px;
        background: linear-gradient(90deg, #FFD400, #b97309ff, #a53925ff);
        -webkit-background-clip: text;
        color: transparent;
        margin-bottom: 40px;
        font-weight: 700;
    }

    .container h2 {
        font-size: 28px;
        background: linear-gradient(90deg, #FFD400, #b97309ff, #a53925ff);
        -webkit-background-clip: text;
        color: transparent;
        margin-bottom: 40px;
        font-weight: 700;
    }

    .tgdd-social-block h2 {
        font-size: 28px;
        background: linear-gradient(90deg, #FFD400, #b97309ff, #a53925ff);
        -webkit-background-clip: text;
        color: transparent;
        margin-bottom: 40px;
        font-weight: 700;
    }


    .hot-item h3,
    .product-item h3 {
        font-family: "Poppins", "Roboto", sans-serif;
        font-size: 16px;
        font-weight: 600;
        color: #222;
        margin: 10px 0;
        line-height: 1.4;
        transition: color 0.2s ease;
    }

    .hot-item h3:hover,
    .product-item h3:hover {
        background: linear-gradient(90deg, #FFD400, #b97309ff, #a53925ff);
        -webkit-background-clip: text;
        color: transparent;
    }

    .price-sale {
        font-family: "Poppins", sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #e60000;
    }

    .price-old {
        font-family: "Poppins", sans-serif;
        font-size: 14px;
        color: #999;
        text-decoration: line-through;
        margin-left: 6px;
    }

    .price-normal {
        font-family: "Poppins", sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #d10808ff;
    }

    .installment,
    .rating {
        font-family: "Poppins", sans-serif;
        font-size: 13px;
    }

    .title-animate {
        font-family: "Poppins", sans-serif;
        font-weight: 800;
        font-size: 32px;
        background: linear-gradient(90deg, #FFD400, #b97309, #a53925);
        -webkit-background-clip: text;
        color: transparent;
    }
</style>
<div class="homepage-banner-slider-full swiper" id="homepageBannerFull">
    <div class="swiper-wrapper">
        <div class="swiper-slide">
            <a href="#"><img src="images/z7313935219541_d6be3d07685b7fc1e87349fbbcab4290.jpg" alt="Banner 1"></a>
        </div>
        <div class="swiper-slide">
            <a href="#"><img src="images/z7313935220928_f76189727d23bc900b8d5235f56b1467.jpg" alt="Banner 2"></a>
        </div>
        <div class="swiper-slide">
            <a href="#"><img src="images/z7313935221486_dd95512f8521e05a5c7b1dbeb1a00262.jpg" alt="Banner 3"></a>
        </div>
        <div class="swiper-slide">
            <a href="#"><img src="images/banner4.png" alt="Banner 3"></a>
        </div>
    </div>
    <div class="swiper-button-next homepage-next-full"></div>
    <div class="swiper-button-prev homepage-prev-full"></div>
    <div class="swiper-pagination homepage-pagination-full"></div>
</div>

<section class="category-section">
    <div class="why-choose">

        <div class="why-grid">

            <div class="why-item">
                <i class="fas fa-shipping-fast"></i>
                <h4>Giao hàng siêu tốc</h4>
                <p>Miễn phí nội thành Hà Nội & TP.HCM trong 2 giờ</p>
            </div>

            <div class="why-item">
                <i class="fas fa-shield-alt"></i>
                <h4>Bảo hành chính hãng</h4>
                <p>Đầy đủ giấy tờ, 1 đổi 1 trong 30 ngày</p>
            </div>

            <div class="why-item">
                <i class="fas fa-credit-card"></i>
                <h4>Trả góp 0%</h4>
                <p>Hỗ trợ tất cả ngân hàng & ví điện tử</p>
            </div>

            <div class="why-item">
                <i class="fas fa-gift"></i>
                <h4>Quà tặng hấp dẫn</h4>
                <p>Tặng sạc nhanh, ốp lưng, kính cường lực</p>
            </div>

        </div>
    </div>
    <div class="how" style="text-align: center;">
        <h2 class="title-animate">Sản phẩm nổi bật</h2>
        <div class="hot-slider">
            <button class="nav-btn prev">&#10094;</button>
            <button class="nav-btn next">&#10095;</button>

            <div class="hot-track">
                <?php foreach ($products as $product): ?>
                    <div class="hot-item">

                        <a href="?c=product&a=detail&id=<?= $product['id'] ?>">
                            <img src="<?= BASE_URL . ($product['image'] ?? 'images/tải xuống.jpg') ?>"
                                alt="<?= htmlspecialchars($product['name'] ?? 'Product') ?>" style="width: 190px;">
                        </a>

                        <a href="<?= BASE_URL . "?c=chi-tiet&id=" . ($product['id'] ?? '') ?>" style="text-decoration: none;">
                            <h3 style="list-style: none; color: #000; font-size: 16px; text-decoration: none;"><?= htmlspecialchars($product['name'] ?? '') ?></h3>
                        </a>

                        <div class="price">
                            <?php if (!empty($product['price_sale']) && $product['price_sale'] > 0): ?>
                                <span class="price-sale">
                                    <?= number_format($product['price_sale'], 0, ',', '.') ?>đ
                                </span>
                                <span class="price-old">
                                    <?= number_format($product['price'], 0, ',', '.') ?>đ
                                </span>
                            <?php else: ?>
                                <span class="price-normal">
                                    <?= number_format($product['price'], 0, ',', '.') ?>đ
                                </span>
                            <?php endif; ?>
                        </div>
                        <form method="post" action="?c=cart-add&id=<?= $product['id'] ?>" style="display:inline;">
                            <input type="hidden" name="quantily" value="1">
                            <button type="submit" class="buy-btn">MUA NGAY</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="product-list-area" style="text-align: center;">
            <h2 class="title-animate">Sản Phấm Mới</h2>
            <div class="product-list-panel">
                <?php if (!empty($products) && is_array($products)): ?>
                    <div class="product-grid">
                        <?php foreach ($products as $product): ?>
                            <div class="product-item">
                                <span class="product-badge new">NEW</span>
                                <img src="<?= BASE_URL . ($product['image'] ?? 'images/tải xuống.jpg') ?>"
                                    alt="<?= htmlspecialchars($product['name'] ?? 'Product') ?>">
                                <div class="info">
                                    <a href="<?= BASE_URL . "?c=chi-tiet&id=" . ($product['id'] ?? '') ?>" style="text-decoration: none;">
                                        <h3 style="list-style: none; color: #000; font-size: 16px; text-decoration: none;"><?= htmlspecialchars($product['name'] ?? '') ?></h3>
                                    </a>
                                    <div class="price">
                                        <?php if (!empty($product['price_sale']) && $product['price_sale'] > 0): ?>
                                            <span class="price-sale">
                                                <?= number_format($product['price_sale'], 0, ',', '.') ?>đ
                                            </span>
                                            <span class="price-old">
                                                <?= number_format($product['price'], 0, ',', '.') ?>đ
                                            </span>
                                        <?php else: ?>
                                            <span class="price-normal">
                                                <?= number_format($product['price'], 0, ',', '.') ?>đ
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="installment">Trả góp 0% • Giảm 2.000.000₫</div> <br>
                                    <div class="rating">★4.9• Đã bán 1k</div>
                                    <form method="post" action="?c=cart-add&id=<?= $product['id'] ?>" style="display:inline;">
                                        <input type="hidden" name="quantily" value="1">
                                        <button type="submit" class="buy-btn">MUA NGAY</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <br>
    <br>
    <div class="double-banner-slider swiper" id="doubleBanner">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <a href="#">
                    <img src="images/slider1.png" alt="Sạc dự phòng Xiaomi chỉ từ 400.000đ">
                </a>
            </div>
            <div class="swiper-slide1">
                <a href="#">
                    <img src="images/slider3.png" alt="Sạc dự phòng Anker giảm đến 50%">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#">
                    <img src="images/slider1.png" alt="Sạc dự phòng Xiaomi chỉ từ 400.000đ">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#">
                    <img src="images/slider3.png" alt="Sạc dự phòng Anker giảm đến 50%">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#">
                    <img src="images/slider1.png" alt="Sạc dự phòng Xiaomi chỉ từ 400.000đ">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#">
                    <img src="images/slider3.png" alt="Sạc dự phòng Anker giảm đến 50%">
                </a>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
    <div class="container">
        <div class="product-list-area" style="text-align: center;">
            <h2 class="title-animate">Sản Phẩm nhiều lượt bán</h2>
            <div class="product-list-panel">
                <?php if (!empty($products) && is_array($products)): ?>
                    <div class="product-grid">
                        <?php foreach ($products as $product): ?>
                            <div class="product-item">
                                <span class="product-badge new">HÓT</span>
                                <img src="<?= BASE_URL . ($product['image'] ?? 'images/tải xuống.jpg') ?>"
                                    alt="<?= htmlspecialchars($product['name'] ?? 'Product') ?>">
                                <div class="info">
                                    <a href="<?= BASE_URL . "?c=chi-tiet&id=" . ($product['id'] ?? '') ?>" style="text-decoration: none;">
                                        <h3 style="list-style: none; color: #000; font-size: 16px; text-decoration: none;"><?= htmlspecialchars($product['name'] ?? '') ?></h3>
                                    </a>
                                    <div class="price">
                                        <?php if (!empty($product['price_sale']) && $product['price_sale'] > 0): ?>
                                            <span class="price-sale">
                                                <?= number_format($product['price_sale'], 0, ',', '.') ?>đ
                                            </span>
                                            <span class="price-old">
                                                <?= number_format($product['price'], 0, ',', '.') ?>đ
                                            </span>
                                        <?php else: ?>
                                            <span class="price-normal">
                                                <?= number_format($product['price'], 0, ',', '.') ?>đ
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="installment">Trả góp 0% • Giảm 2.000.000₫</div> <br>
                                    <div class="rating">★4.9• Đã bán 1k</div>
                                    <form method="post" action="?c=cart-add&id=<?= $product['id'] ?>" style="display:inline;">
                                        <input type="hidden" name="quantily" value="1">
                                        <button type="submit" class="buy-btn">MUA NGAY</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="tgdd-social-section">
        <div class="tgdd-social-block">
            <div class="tgdd-social-grid">
                <div class="tgdd-social-item1">
                    <img src="images/Screenshot 2025-12-05 204900.png" alt="YouTube Music Recap 2025">

                </div>

                <div class="tgdd-social-item1">
                    <img src="images/Screenshot 2025-12-05 204915.png" alt="Cách nhặt trang Word">

                </div>

                <div class="tgdd-social-item1">
                    <img src="images/Screenshot 2025-12-05 204931.png" alt="OnePlus Ace 5">

                </div>

                <div class="tgdd-social-item1">
                    <img src="images/Screenshot 2025-12-05 204956.png" alt="Xác định vị trí điện thoại">

                </div>
            </div>
        </div>
    </div>
    <div class="tgdd-social-section">
        <div class="tgdd-social-block" style="text-align: center;">
            <h2 class="title-animate">Mạng xã hội</h2>

            <div class="tgdd-social-grid">
                <div class="tgdd-social-item">
                    <img src="images/Screenshot 2025-12-05 203203.png" alt="YouTube Music Recap 2025">
                    <p>Hướng dẫn cách xem YouTube Music Recap 2025, xem lại một năm của bạn với âm nhạc</p>
                </div>

                <div class="tgdd-social-item">
                    <img src="images/video-cach-chen-clip-art-trong-word-2010-2016-2019-365-don-6-800x451.jpg" alt="Cách nhặt trang Word">
                    <p>4 cách nhặt trang trong Word nhanh chóng cho mọi phiên bản</p>
                </div>

                <div class="tgdd-social-item">
                    <img src="images/Screenshot 2025-12-05 203233.png" alt="OnePlus Ace 5">
                    <p>OnePlus Ace 5/5 Pro ra mắt: Snapdragon 8 Gen 3 đầu tiên, pin 8.300mAh và sạc nhanh 100W</p>
                </div>

                <div class="tgdd-social-item">
                    <img src="images/cach-xac-dinh-vi-tri-hien-tai-cua-toi-tren-ban-do-thumbnail.jpg" alt="Xác định vị trí điện thoại">
                    <p>4 cách xác định vị trí hiện tại của tôi trên bản đồ điện thoại, laptop</p>
                </div>
            </div>
            <div class="tgdd-social-more">
                <a href="#">Xem thêm →</a>
            </div>
        </div>
    </div>
    <div class="search-trend-block">
        <div class="container" style="max-width:1240px; margin:0 auto; padding:0 15px;" style="text-align: center;">
            <h2 class="title-animate">Mọi người cùng tìm kiếm</h2>
            <ul>
                <li>iPhone 16 series</li>
                <li>điện thoại</li>
                <li>oppo reno12</li>
                <li>laptop</li>
                <li>tai nghe bluetooth</li>
                <li>samsung galaxy s24</li>
                <li>xiaomi 14</li>
                <li>máy lạnh</li>
                <li>đồng hồ thông minh</li>
                <li>tai nghe</li>
                <li>ipad</li>
                <li>macbook</li>
                <li>iphone 15</li>
                <li>oppo</li>
                <li>vivo</li>
                <li>realme</li>
                <li>loa bluetooth</li>
                <li>tai nghe gaming</li>
                <li>apple watch</li>
                <li>airpods</li>
            </ul>
        </div>
    </div>
</section>
<?php include_once "footer.php" ?>
<script>
    new Swiper('#homepageBannerFull', {
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false
        },
        pagination: {
            el: '.homepage-pagination-full',
            clickable: true
        },
        navigation: {
            nextEl: '.homepage-next-full',
            prevEl: '.homepage-prev-full'
        }
    });

    new Swiper('.small-banners-slider', {
        loop: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false
        },
        slidesPerView: 1,
        spaceBetween: 20,
        navigation: {
            nextEl: '.small-banners-slider .swiper-button-next',
            prevEl: '.small-banners-slider .swiper-button-prev',
        },
        breakpoints: {
            640: {
                slidesPerView: 2
            },
            768: {
                slidesPerView: 3
            },
            1024: {
                slidesPerView: 4
            }
        }
    });
</script>
<script>
    const doubleBanner = new Swiper('#doubleBanner', {
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        speed: 800,
        slidesPerView: 1,
        spaceBetween: 20,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            },
            1024: {
                slidesPerView: 2,
                spaceBetween: 40,
            }
        }
    });
</script>
<script>
    const homepageBannerFull = new Swiper('#homepageBannerFull', {
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        speed: 800,
        slidesPerView: 1,
        spaceBetween: 0,
        pagination: {
            el: '.homepage-pagination-full',
            clickable: true,
        },
        navigation: {
            nextEl: '.homepage-next-full',
            prevEl: '.homepage-prev-full',
        }
    });
</script>
<script>
    const track = document.querySelector(".hot-track");
    const nextBtn = document.querySelector(".next");
    const prevBtn = document.querySelector(".prev");

    let position = 0;
    const itemWidth = 300; // rộng 280 + gap 20

    nextBtn.onclick = () => {
        track.style.transition = "0.5s";
        track.style.transform = `translateX(-${itemWidth}px)`;

        setTimeout(() => {
            track.appendChild(track.children[0]);
            track.style.transition = "none";
            track.style.transform = "translateX(0)";
        }, 500);
    };

    prevBtn.onclick = () => {
        track.style.transition = "none";
        track.insertBefore(track.lastElementChild, track.firstElementChild);
        track.style.transform = `translateX(-${itemWidth}px)`;

        setTimeout(() => {
            track.style.transition = "0.5s";
            track.style.transform = "translateX(0)";
        }, 20);
    };
</script>
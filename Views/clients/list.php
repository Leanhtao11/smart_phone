<?php include_once "header.php" ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    aside {
        width: 260px;
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #eee;
        font-family: Arial, sans-serif;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
    }

    aside h3 {
        font-size: 20px;
        margin-bottom: 15px;
        font-weight: bold;
        color: #333;
        border-bottom: 2px solid #ffd400;
        padding-bottom: 8px;
    }

    .filter-group {
        margin-bottom: 18px;
    }

    .filter-group h4 {
        font-size: 15px;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }

    .filter-group select,
    .filter-group input[type="number"],
    .filter-group input[type="text"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        outline: none;
        transition: 0.2s;
        background: #fafafa;
    }

    .filter-group select:focus,
    .filter-group input:focus {
        border-color: #ffd400;
        background: #fff;
    }

    .filter-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .filter-group button {
        width: 100%;
        padding: 12px;
        background: #ffd400;
        border: none;
        border-radius: 12px 0px 12px 0px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.25s;
    }

    .filter-group button:hover {
        background: #e6c300;
    }

    .filter-group a {
        display: inline-block;
        margin-top: 10px;
        font-size: 14px;
        color: #007bff;
        text-decoration: none;
    }

    .filter-group a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        aside {
            width: 100%;
            margin-bottom: 20px;
        }
    }

    .price-old {
        text-decoration: line-through;
        color: #d4d3d3ff;
        font-size: 15px;
    }

    aside {
        width: 270px;
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #eee;
        font-family: Arial, sans-serif;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
    }

    aside h3 {
        font-size: 20px;
        margin-bottom: 15px;
        font-weight: bold;
        color: #333;
        border-bottom: 2px solid #ffd400;
        padding-bottom: 8px;
    }

    .filter-group {
        margin-bottom: 20px;
    }

    .filter-group h4 {
        font-size: 15px;
        margin-bottom: 10px;
        font-weight: bold;
        color: #333;
    }

    .filter-options {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .filter-options label {
        padding: 7px 10px;
        background: #f5f5f5;
        border: 1px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        user-select: none;
    }

    .filter-options input {
        display: none;
    }

    .filter-options input:checked+label {
        background: #ffe066;
        border-color: #ffcd00;
        font-weight: bold;
    }

    .price-slider {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .price-slider input {
        width: 48%;
        padding: 8px;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    .btn-filter {
        width: 100%;
        padding: 12px;
        background: #ffd400;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-filter:hover {
        background: #e6c300;
    }

    .reset-link {
        margin-top: 10px;
        display: block;
        text-align: center;
        color: #007bff;
        font-size: 14px;
    }

    .category-bar {
        display: block;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        border: 1px solid #eee;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .category-bar h3 {
        font-size: 20px;
        margin-bottom: 10px;
        color: #333;
        font-weight: bold;
        border-left: 5px solid #ffd400;
        padding-left: 10px;
    }

    .category-bar ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .category-bar ul li a {
        padding: 8px 14px;
        background: #f6f6f6;
        border-radius: 8px;
        text-decoration: none;
        color: #333;
        font-size: 14px;
        border: 1px solid #ddd;
        transition: 0.25s;
    }

    .category-bar ul li a:hover {
        background: #ffe066;
        border-color: #ffcd00;
    }

    /* KHUNG SẢN PHẨM */
    .product-item {
        background: #fff;
        border-radius: 14px;
        padding: 15px;
        border: 1px solid #eee;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        transition: 0.25s;
        text-align: center;
    }

    .product-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    }

    /* ẢNH SẢN PHẨM */
    .product-item img {
        width: 100%;
        height: 210px;
        object-fit: contain;
        margin-bottom: 10px;
    }

    /* TÊN SẢN PHẨM */
    .product-item .info h3 {
        font-size: 18px;
        font-weight: 600;
        color: #222;
        line-height: 1.3;
        height: 48px;
        overflow: hidden;
        transition: 0.25s;
    }

    .product-item:hover .info h3 {
        color: #ffbe00;
        /* vàng đậm */
    }

    /* GIÁ SẢN PHẨM */
    .price {
        margin: 8px 0;
        display: flex;
        justify-content: center;
        gap: 8px;
        align-items: center;
    }

    .price-sale {
        color: #e60000;
        font-size: 20px;
        font-weight: bold;
    }

    .price-normal {
        color: #e60000;
        font-size: 20px;
        font-weight: 700;
    }

    .price-old {
        text-decoration: line-through;
        color: #999;
        font-size: 14px;
    }

    /* Trả góp */
    .installment {
        font-size: 13px;
        color: #007bff;
        margin-bottom: 6px;
    }

    /* Rating */
    .rating {
        font-size: 14px;
        color: #ffb400;
        margin-bottom: 10px;
    }

    /* Nút mua */
    .buy-btn {
        background: linear-gradient(45deg, #ffd200, #ffb300);
        border: none;
        padding: 10px 18px;
        border-radius: 12px 0px 12px 0px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.25s;
        font-size: 14px;
    }

    .buy-btn:hover {
        background: linear-gradient(45deg, #ffcc00, #ffaa00);
        transform: scale(1.05);
    }

    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin: 40px 0;
        font-family: Arial, sans-serif;
    }

    .pagination a {
        display: flex;
        justify-content: center;
        align-items: center;
        text-decoration: none;
        border: 1px solid #ddd;
        background: #fff;
        color: #444;
        font-size: 14px;
        border-radius: 6px;
        transition: 0.2s;
    }

    .page-btn {
        width: 34px;
        height: 34px;
    }

    .page-number {
        width: 34px;
        height: 34px;
    }

    .page-last {
        padding: 0 14px;
        height: 34px;
        display: flex;
        align-items: center;
    }

    .pagination a:hover {
        background: #f2f2f2;
    }

    .pagination .active {
        background: #000;
        color: #fff;
        border-color: #000;
    }
</style>
<div class="breadcrumb">
    <div class="container" style="max-width:1200px;margin:0 auto;padding:0 20px;">
        <a href="?c=" style="list-style: none; color: #000;">Trang chủ</a> →
        <a href="?c=danh-sach" style="list-style: none; color: #000;">Điện thoại</a> →
        <a href="" style="list-style: none; color: #000;"><?php echo htmlspecialchars($product['name'] ?? ''); ?></a>
    </div>
</div>

<div class="main-content">
    <aside>
        <h3>Bộ lọc</h3>
        <form method="get" action="?c=danh-sach">
            <!-- Hãng -->
            <div class="filter-group">
                <h4>Hãng</h4>
                <div class="filter-options">
                    <?php
                    $brands = ["Samsung", "iPhone", "OPPO", "Xiaomi", "Vivo", "Realme", "Honor", "Nokia", "Masstel", "Tecno"];
                    foreach ($brands as $b):
                        $slug = strtolower($b);
                    ?>
                        <input type="checkbox" id="brand_<?= $slug ?>" name="brand[]" value="<?= $b ?>"
                            <?= (isset($_GET['brand']) && in_array($b, $_GET['brand'])) ? "checked" : "" ?>>
                        <label for="brand_<?= $slug ?>"><?= $b ?></label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Giá -->
            <div class="filter-group">
                <h4>Giá</h4>
                <div class="filter-options">
                    <?php
                    $priceRanges = [
                        "0-2000000" => "Dưới 2 triệu",
                        "2000000-4000000" => "2 - 4 triệu",
                        "4000000-7000000" => "4 - 7 triệu",
                        "7000000-13000000" => "7 - 13 triệu",
                        "13000000-20000000" => "13 - 20 triệu",
                        "20000000-999999999" => "Trên 20 triệu"
                    ];
                    foreach ($priceRanges as $key => $label):
                    ?>
                        <input type="radio" id="price_<?= $key ?>" name="price" value="<?= $key ?>"
                            <?= (isset($_GET['price']) && $_GET['price'] == $key) ? "checked" : "" ?>>
                        <label for="price_<?= $key ?>"><?= $label ?></label>
                    <?php endforeach; ?>
                </div>

                <!-- Giá Min Max -->
                <div class="price-slider">
                    <input type="number" name="price_min" placeholder="Min" value="<?= $_GET['price_min'] ?? "" ?>">
                    <input type="number" name="price_max" placeholder="Max" value="<?= $_GET['price_max'] ?? "" ?>">
                </div>
            </div>

            <!-- Bộ nhớ ROM -->
            <div class="filter-group">
                <h4>Bộ nhớ (ROM)</h4>
                <div class="filter-options">
                    <?php
                    $rom = ["64 GB", "128 GB", "256 GB", "512 GB", "1 TB"];
                    foreach ($rom as $r):
                    ?>
                        <input type="checkbox" id="rom_<?= $r ?>" name="rom[]" value="<?= $r ?>"
                            <?= (isset($_GET['rom']) && in_array($r, $_GET['rom'])) ? "checked" : "" ?>>
                        <label for="rom_<?= $r ?>"><?= $r ?></label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Nút lọc -->
            <button class="btn-filter">Áp dụng</button>
            <a class="reset-link" href="?c=danh-sach">Đặt lại</a>

        </form>
    </aside>

    <div class="product-list-area">
        <div class="top-bar">
            <?php if (!empty($_GET['q'])): ?>
                <strong>Kết quả tìm kiếm cho "<?= htmlspecialchars($_GET['q']) ?>" (<?= count($products) ?> sản phẩm)</strong>
            <?php else: ?>
                <strong>Điện thoại (<?= count($products) ?> sản phẩm)</strong>
            <?php endif; ?>
            <div class="sort">
                <select>
                    <option>Mới nhất</option>
                    <option>Giá thấp đến cao</option>
                    <option>Giá cao đến thấp</option>
                    <option>Bán chạy</option>
                    <option>Điện thoại</option>
                </select>
            </div>
        </div>
        <div class="category-bar" style="text-align: left;">
            <h3>Danh mục sản phẩm</h3>
            <ul>
                <?php foreach ($categories as $cate): ?>
                    <li>
                        <a href="?c=danh-sach&id=<?= $cate['id'] ?>">
                            <?= htmlspecialchars($cate['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-item">
                    <img src="<?= BASE_URL . $product['image'] ?>" alt="">
                    <div class="info">
                        <a href="<?= BASE_URL . "?c=chi-tiet&id=" . $product['id'] ?>" style="text-decoration: none;">
                            <h3 style="list-style: none; color: #000; font-size: 16px; text-decoration: none;"><?= $product['name'] ?></h3>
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
                        <div class="installment">Trả góp 0% • Giảm 2.000.000₫</div>
                        <div class="rating">★★★★★ (125)</div>
                        <button class="buy-btn" data-id="<?= $product['id'] ?>">Thêm vào giỏ</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<div class="product-grid">
    <!-- sản phẩm -->
</div>

<!-- Phân trang -->
<div class="pagination">
    <a href="#" class="page-btn">«</a>
    <a href="#" class="page-number active">1</a>
    <a href="#" class="page-number">2</a>
    <a href="#" class="page-number">3</a>
    <a href="#" class="page-number">4</a>
    <a href="#" class="page-number">5</a>
    <a href="#" class="page-btn">»</a>
    <a href="#" class="page-last">Trang cuối</a>
</div>

<?php include_once "footer.php" ?>
<script>
    (function() {
        const buttons = document.querySelectorAll('.buy-btn[data-id]');
        buttons.forEach(btn => {
            btn.addEventListener('click', async function() {
                const id = this.getAttribute('data-id');
                try {
                    const form = new FormData();
                    form.append('id', id);
                    form.append('quantily', 1);
                    const res = await fetch('?c=cart-ajax-add', {
                        method: 'POST',
                        body: form
                    });
                    const data = await res.json();
                    if (data.need_login) {
                        window.location.href = '?c=login';
                        return;
                    }
                    if (data.ok) {
                        if (typeof fetchCartSummary === 'function') fetchCartSummary();
                        alert('Đã thêm sản phẩm vào giỏ hàng');
                    }
                } catch (e) {
                    console.error(e);
                }
            });
        });
    })();
</script>
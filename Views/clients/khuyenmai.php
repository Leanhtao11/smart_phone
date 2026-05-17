<?php
session_start();
include_once "header.php";
?>

<!-- Trang khuyến mãi - màu vàng cực chất -->
<style>
    :root {
        --yellow: #ffd400;
    }

    .sale-banner {
        background: linear-gradient(135deg, #ffd400, #ffed4e);
        padding: 80px 20px;
        text-align: center;
        margin-top: 80px;
        box-shadow: 0 10px 30px rgba(255, 212, 0, 0.4);
    }

    .sale-banner h1 {
        font-size: 4.5rem;
        font-weight: 900;
        color: #000;
        margin: 0;
    }

    .countdown {
        background: #000;
        color: #fff;
        padding: 70px 20px;
        text-align: center;
    }

    .timer {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
        margin-top: 30px;
    }

    .time-block {
        background: var(--yellow);
        color: #000;
        padding: 30px 20px;
        border-radius: 20px;
        min-width: 140px;
        font-weight: 900;
        box-shadow: 0 15px 35px rgba(255, 212, 0, 0.6);
    }

    .time-block span {
        font-size: 4.5rem;
        display: block;
    }

    .time-block small {
        font-size: 1.3rem;
        letter-spacing: 3px;
    }
</style>

<div class="sale-banner">
    <h1>SIÊU SALE CUỐI NĂM</h1>
    <p style="font-size:2rem; font-weight:700; color:#000; margin:15px 0 0;">
        Giảm tới <strong>70%</strong> + Quà tặng khủng toàn quốc
    </p>
</div>

<section class="countdown">
    <h2 style="font-size:3rem; color:#ffd400;">THỜI GIAN CÒN LẠI</h2>
    <div class="timer" id="countdown">
        <div class="time-block"><span id="days">00</span><small>Ngày</small></div>
        <div class="time-block"><span id="hours">00</span><small>Giờ</small></div>
        <div class="time-block"><span id="minutes">00</span><small>Phút</small></div>
        <div class="time-block"><span id="seconds">00</span><small>Giây</small></div>
    </div>
</section>

<!-- Phần ưu đãi, nút mua ngay... (giữ nguyên như trước) -->
<div style="padding:100px 20px; background:#fff; text-align:center;">
    <h2 style="font-size:3.5rem; margin-bottom:60px;">ƯU ĐÃI CỰC SỐC</h2>
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:40px; max-width:1200px; margin:0 auto;">
        <div style="border:5px solid #ffd400; border-radius:25px; padding:50px 20px; background:#fff;">
            <h3 style="font-size:2rem;">GIẢM TỚI 70%</h3>
            <p>Toàn bộ điện thoại, laptop hot</p>
        </div>
        <div style="border:5px solid #ffd400; border-radius:25px; padding:50px 20px; background:#fff;">
            <h3 style="font-size:2rem;">FREE SHIP TOÀN QUỐC</h3>
            <p>Đơn từ 300k</p>
        </div>
        <div style="border:5px solid #ffd400; border-radius:25px; padding:50px 20px; background:#fff;">
            <h3 style="font-size:2rem;">QUÀ TẶNG 5 TRIỆU</h3>
            <p>Tai nghe, sạc, phiếu mua sắm...</p>
        </div>
    </div>
    <a href="?c=danh-sach" style="display:inline-block; background:#000; color:#ffd400; padding:25px 80px; border-radius:50px; font-size:1.8rem; margin-top:60px; text-decoration:none; border:5px solid #ffd400;">
        MUA NGAY KẺO HẾT
    </a>
</div>

<script>
    const endDate = new Date('2025-12-25 23:59:59').getTime();
    setInterval(() => {
        let distance = endDate - new Date().getTime();
        if (distance < 0) {
            document.getElementById("countdown").innerHTML = "<h3 style='color:#ffd400;'>HẾT KHUYẾN MÃI!</h3>";
            return;
        }
        let days = Math.floor(distance / 86400000);
        let hours = Math.floor((distance % 86400000) / 3600000);
        let minutes = Math.floor((distance % 3600000) / 60000);
        let seconds = Math.floor((distance % 60000) / 1000);
        document.getElementById("days").innerText = days.toString().padStart(2, "0");
        document.getElementById("hours").innerText = hours.toString().padStart(2, "0");
        document.getElementById("minutes").innerText = minutes.toString().padStart(2, "0");
        document.getElementById("seconds").innerText = seconds.toString().padStart(2, "0");
    }, 1000);
</script>

<?php include_once "footer.php"; ?>
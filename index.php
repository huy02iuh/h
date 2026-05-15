<?php
header("Content-Type: text/html; charset=UTF-8");
session_start();
include("clskhachhang.php");
$p = new khachhang();

// Xử lý thêm vào giỏ hàng
if (isset($_GET['addtocart'])) {
    $idsp = (int)$_GET['addtocart'];
    if (isset($_SESSION['giohang'][$idsp])) {
        $_SESSION['giohang'][$idsp] += 1;
    } else {
        $_SESSION['giohang'][$idsp] = 1;
    }
    header("Location: index.php"); 
    exit();
}
$is_logged_in = isset($_SESSION['user_id']);
?>
<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<title>Cửa hàng điện thoại</title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
    #container { width: 1100px; margin: auto; border: 1px solid #000; }
    
    /* 1. Banner Xanh Dương */
    #banner { background: blue; color: white; height: 100px; padding: 20px; border-bottom: 1px solid #000; position: relative; }
    #banner h1 { margin: 0; }
    .user-info { position: absolute; right: 20px; top: 20px; color: white; }

    /* Bố cục 3 cột chính */
    #main { display: flex; min-height: 450px; }
    
    /* 2. Menu trái Xanh Cyan */
    #left-menu { width: 200px; background: cyan; padding: 15px; border-right: 1px dashed #000; }
    #left-menu a { text-decoration: none; color: black; display: block; margin-bottom: 15px; font-weight: bold; }
    #left-menu a:hover { text-decoration: underline; }

    /* 3. Nội dung giữa Trắng (Sản phẩm) */
    #content-center { flex: 2; background: white; padding: 20px; border-right: 1px dashed #000; }
    
    /* 4. Cột phải Trắng (Hãng sản xuất) */
    #right-sidebar { width: 180px; background: #fff; padding: 15px; }

    /* Grid sản phẩm */
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; }
    .product-item { border: 1px dashed #ccc; padding: 10px; text-align: center; background: #fff; }
    .product-item img { max-width: 120px; height: auto; }
    .price { color: red; font-weight: bold; margin: 5px 0; }
    .btn-add { background: #4CAF50; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 13px; }

    /* 5. Vùng thống kê màu Đỏ */
    .red-zone { background: #ff6666; padding: 15px; border-top: 1px dashed #000; border-bottom: 1px dashed #000; color: white; font-weight: bold; text-align: left; }

    /* 6. Footer màu Vàng */
    #footer { background: yellow; color: black; padding: 20px; height: 80px; border-top: 1px solid #000; }
</style>
</head>

<body>
<div id="container">
    <div id="banner">
        <h1>Your banner</h1>
        <div class="user-info">
            <?php if ($is_logged_in): ?>
                Chào Admin! | <a href="logout.php" style="color:white">Thoát</a>
            <?php else: ?>
                <a href="login.php" style="color:white">Đăng nhập</a>
            <?php endif; ?>
        </div>
    </div>

    <div id="main">
        <div id="left-menu">
            <h3 style="text-decoration: underline; margin-top: 0;">MENU</h3>
            <a href="giohang.php">Giỏ hàng (<?php echo isset($_SESSION['giohang']) ? array_sum($_SESSION['giohang']) : 0; ?>)</a>
            <a href="themsp.php">Thêm sản phẩm</a>
            <a href="quanlydonhang.php">Quản lý đơn hàng</a>
        </div>

        <div id="content-center">
            <h2 style="margin-top: 0;">Sản phẩm mới nhất</h2>
            <div class="product-grid">
                <?php
                $idcty = isset($_GET['idcty']) ? (int)$_GET['idcty'] : 0;
                $link = mysqli_connect("localhost", "root", "", "testdb");
                mysqli_set_charset($link, "utf8mb4");
                $sql = $idcty > 0 ? "SELECT * FROM sanpham WHERE idcty = $idcty" : "SELECT * FROM sanpham";
                $result = mysqli_query($link, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='product-item'>
                            <div style='font-size:14px; font-weight:bold; height:35px;'>{$row['tensp']}</div>
                            <img src='images/{$row['hinh']}' alt='phone'>
                            <div class='price'>" . number_format($row['gia'], 0, ',', '.') . " VNĐ</div>
                            <a href='index.php?addtocart={$row['idsp']}' class='btn-add'>Thêm vào giỏ</a>
                          </div>";
                }
                mysqli_close($link);
                ?>
            </div>
        </div>

        <div id="right-sidebar">
            <h3 style="border-bottom: 1px solid #000; padding-bottom: 5px; margin-top: 0;">Hãng sản xuất</h3>
            <div style="line-height: 2.0;">
                <?php $p->xemdscongty(); ?>
            </div>
        </div>
    </div>

    <div id="footer">
        <h1>Your footer</h1>
    </div>
</div>
</body>
</html>
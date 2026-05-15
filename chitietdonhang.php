<?php
header("Content-Type: text/html; charset=UTF-8");
session_start();
include("clskhachhang.php");
$p = new khachhang();

// Lấy ID đơn hàng từ URL
$iddh = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($iddh <= 0) {
    header("Location: quanlydonhang.php");
    exit();
}

// Kết nối database
$link = mysqli_connect("localhost", "root", "", "testdb");
mysqli_set_charset($link, "utf8mb4");

// Truy vấn thông tin chi tiết các sản phẩm trong đơn hàng
$sql = "SELECT sp.tensp, sp.hinh, sp.gia, ct.soluong 
        FROM chitietdonhang ct 
        JOIN sanpham sp ON ct.idsp = sp.idsp 
        WHERE ct.id_donhang = $iddh";
$result = mysqli_query($link, $sql);
?>
<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<title>Chi tiết đơn hàng #<?php echo $iddh; ?></title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
    #container { width: 1000px; margin: auto; border: 1px solid #000; }
    #banner { background: blue; color: white; height: 100px; padding: 20px; }
    #main { display: flex; min-height: 400px; }
    #left { width: 200px; background: cyan; padding: 15px; border-right: 1px dashed #000; }
    #right { flex: 1; background: white; padding: 20px; }
    
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    table, th, td { border: 1px solid #000; }
    th { background: #eee; padding: 10px; }
    td { padding: 10px; text-align: center; }
    .total-row { font-weight: bold; background: #f9f9f9; }
    #footer { background: yellow; padding: 20px; border-top: 1px solid #000; }
</style>
</head>
<body>
<div id="container">
    <div id="banner">
        <h1>CHI TIẾT ĐƠN HÀNG #<?php echo $iddh; ?></h1>
    </div>

    <div id="main">
        <div id="left">
            <a href="index.php" style="text-decoration:none; color:black; font-weight:bold;">← Về trang chủ</a><br><br>
            <a href="quanlydonhang.php" style="text-decoration:none; color:black; font-weight:bold;">← Về danh sách đơn</a>
        </div>

        <div id="right">
            <h2>Sản phẩm trong đơn hàng</h2>
            <table>
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
                <?php 
                $tong_cong = 0;
                if (mysqli_num_rows($result) > 0): 
                    while ($row = mysqli_fetch_assoc($result)): 
                        $thanh_tien = $row['gia'] * $row['soluong'];
                        $tong_cong += $thanh_tien;
                ?>
                <tr>
                    <td><img src="images/<?php echo $row['hinh']; ?>" width="50"></td>
                    <td><?php echo $row['tensp']; ?></td>
                    <td><?php echo number_format($row['gia'], 0, ',', '.'); ?> đ</td>
                    <td><?php echo $row['soluong']; ?></td>
                    <td style="color:red; font-weight:bold;"><?php echo number_format($thanh_tien, 0, ',', '.'); ?> đ</td>
                </tr>
                <?php 
                    endwhile; 
                endif; 
                ?>
                <tr class="total-row">
                    <td colspan="4" style="text-align:right; padding-right:20px;">TỔNG CỘNG:</td>
                    <td style="color:red; font-size:18px;"><?php echo number_format($tong_cong, 0, ',', '.'); ?> VNĐ</td>
                </tr>
            </table>
        </div>
    </div>

    <div id="footer">
        <h1>Your footer</h1>
    </div>
</div>
</body>
</html>
<?php mysqli_close($link); ?>
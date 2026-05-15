<?php
header("Content-Type: text/html; charset=UTF-8");
session_start();
include("clskhachhang.php");
$p = new khachhang();

// Kết nối cơ sở dữ liệu
$link = mysqli_connect("localhost", "root", "", "testdb");
mysqli_set_charset($link, "utf8mb4");

// Truy vấn toàn bộ đơn hàng kèm theo tính tổng tiền từ bảng chi tiết
$sql = "SELECT dh.*, SUM(ct.soluong * sp.gia) as tong_tien 
        FROM donhang dh 
        LEFT JOIN chitietdonhang ct ON dh.id_donhang = ct.id_donhang 
        LEFT JOIN sanpham sp ON ct.idsp = sp.idsp 
        GROUP BY dh.id_donhang 
        ORDER BY dh.id_donhang DESC";
$result = mysqli_query($link, $sql);
?>
<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<title>Hệ thống Quản lý Đơn hàng</title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
    #container { width: 1100px; margin: auto; border: 1px solid #000; }
    
    /* 1. Banner Xanh Dương */
    #banner { background: blue; color: white; height: 100px; padding: 20px; border-bottom: 1px solid #000; }
    #banner a { color: yellow; text-decoration: none; font-weight: bold; }

    #main { display: flex; min-height: 500px; }
    
    /* 2. Menu trái Xanh Cyan */
    #left { width: 200px; background: cyan; padding: 15px; border-right: 1px dashed #000; }
    #left a { text-decoration: none; color: black; display: block; margin-bottom: 15px; font-weight: bold; }

    /* 3. Nội dung giữa Trắng */
    #content-center { flex: 1; background: white; padding: 20px; border-right: 1px dashed #000; }
    
    /* 4. Sidebar phải */
    #right-sidebar { width: 150px; background: #fff; padding: 15px; }

    /* Table định dạng */
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    table, th, td { border: 1px solid #000; }
    th { background-color: #eee; padding: 10px; }
    td { padding: 8px; text-align: center; }
    .price { color: red; font-weight: bold; }

    /* Footer Vàng */
    #footer { background: yellow; color: black; padding: 20px; height: 60px; border-top: 1px solid #000; }
</style>
</head>

<body>
<div id="container">
    <div id="banner">
        <h1>QUẢN TRỊ VIÊN - ĐƠN HÀNG</h1>
        <a href="index.php">← Quay về trang chủ cửa hàng</a>
    </div>

    <div id="main">
        <div id="left">
            <h3 style="text-decoration: underline;">QUẢN LÝ</h3>
            <a href="themsp.php">Quản lý sản phẩm</a>
            <a href="quanlydonhang.php">Quản lý đơn hàng</a>
        </div>

        <div id="content-center">
            <h2>Danh sách tất cả đơn hàng</h2>
            
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Khách Hàng</th>
                            <th>SĐT</th>
                            <th>Ngày Đặt</th>
                            <th>Tổng Tiền</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>#<?php echo $row['id_donhang']; ?></td>
                                <td><?php echo $row['tennguoinhan']; ?></td>
                                <td><?php echo $row['sdt']; ?></td>
                                <td><?php echo $row['ngaydat']; ?></td>
                                <td class="price"><?php echo number_format($row['tong_tien'], 0, ',', '.'); ?> VNĐ</td>
                                <td>
                                    <a href="chitietdonhang.php?id=<?php echo $row['id_donhang']; ?>" style="color: blue;">Chi tiết</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Hiện chưa có đơn hàng nào được đặt.</p>
            <?php endif; ?>
        </div>

        <div id="right-sidebar">
            <p style="font-size: 12px; color: gray;">Ghi chú: Admin có quyền xem và xử lý đơn hàng.</p>
        </div>
    </div>

    <div id="footer">
        <h1>Your footer</h1>
    </div>
</div>
</body>
</html>
<?php mysqli_close($link); ?>
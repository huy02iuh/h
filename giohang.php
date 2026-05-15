<?php
header ("Content-Type: text/html; charset=UTF-8");
?>
<?php
session_start();
$link = mysqli_connect("localhost", "root", "", "testdb");
mysqli_set_charset($link, "utf8");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
    <link rel="stylesheet" type="text/css" href="css/clsgh.css">
</head>
<body>

<?php
echo "<h2>Giỏ hàng của bạn</h2>";

if (!isset($_SESSION['giohang']) || count($_SESSION['giohang']) == 0) {
    echo "<p class='empty-cart'>Giỏ hàng trống.</p>";
	echo "<a  href='index.php'><h2>Trở về trang chủ</h2></a>";
} else {
    echo "<table>";
    echo "<tr><th>Sản phẩm</th><th>Số lượng</th><th>Giá</th><th>Tổng</th><th>Hành động</th></tr>";

    $tongtien = 0;
    foreach ($_SESSION['giohang'] as $idsp => $soluong) {
        $result = mysqli_query($link, "SELECT * FROM sanpham WHERE idsp = $idsp");
        $row = mysqli_fetch_assoc($result);

        if ($row) {
            $thanhtien = $row['gia'] * $soluong;
            $tongtien += $thanhtien;

            echo "<tr>
                    <td>{$row['tensp']}</td>
                    <td>$soluong</td>
                    <td>{$row['gia']} VND</td>
                    <td>$thanhtien VND</td>
                    <td><a href='xoagiohang.php?idsp=$idsp'>Xóa</a></td>
                  </tr>";
        }
    }

    echo "</table>";
    echo "<h3>Tổng tiền: $tongtien VND</h3>";
    echo "<a class='checkout' href='thanhtoan.php'>Thanh toán</a>";
}
mysqli_close($link);
?>

</body>
</html>

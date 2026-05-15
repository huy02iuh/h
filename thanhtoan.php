<?php
header("Content-Type: text/html; charset=UTF-8");
?>
<?php
header("Content-Type: text/html; charset=UTF-8");
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$link = mysqli_connect("localhost", "root", "", "testdb");
mysqli_set_charset($link, "utf8");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tennguoinhan = $_POST['tennguoinhan'];
    $sdt = $_POST['sdt'];
    $diachi = $_POST['diachi'];
    $phuongthucthanhtoan = $_POST['phuongthucthanhtoan'];

    // Thêm đơn hàng
    $sql = "INSERT INTO donhang (id_user, tennguoinhan, sdt, diachi, phuongthucthanhtoan) 
            VALUES (" . $_SESSION['user_id'] . ", '$tennguoinhan', '$sdt', '$diachi', '$phuongthucthanhtoan')";
			echo $sql;
    mysqli_query($link, $sql);

    $iddonhang = mysqli_insert_id($link);

    foreach ($_SESSION['giohang'] as $idsp => $soluong) {
        $sql = "INSERT INTO chitietdonhang (id_donhang, idsp, soluong) VALUES ($iddonhang, $idsp, $soluong)";
        mysqli_query($link, $sql);
    }

    unset($_SESSION['giohang']);
    header("Location: thongbao.php?id=$iddonhang");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán</title>
    <link rel="stylesheet" type="text/css" href="css/clsstt.css">
</head>
<body>

<div class="container">
    <h2>Thông tin thanh toán</h2>
    <form method="POST">
        <label for="tennguoinhan">Tên người nhận:</label>
        <input type="text" id="tennguoinhan" name="tennguoinhan" required placeholder="Nhập tên người nhận">

        <label for="sdt">Số điện thoại:</label>
        <input type="text" id="sdt" name="sdt" required placeholder="Nhập số điện thoại">

        <label for="diachi">Địa chỉ nhận hàng:</label>
        <input type="text" id="diachi" name="diachi" required placeholder="Nhập địa chỉ giao hàng">

        <label for="phuongthucthanhtoan">Phương thức thanh toán:</label>
        <select name="phuongthucthanhtoan" id="phuongthucthanhtoan">
            <option value="COD">Thanh toán khi nhận hàng (COD)</option>
            <option value="BankTransfer">Chuyển khoản ngân hàng</option>
        </select>

        <button type="submit">Thanh toán ngay</button>
    </form>

    <div class="back-to-home">
        <a href="index.php">Trở về trang chủ</a>
    </div>
</div>

</body>
</html>

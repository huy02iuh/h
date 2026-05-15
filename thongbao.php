<?php
header("Content-Type: text/html; charset=UTF-8");
?>
<?php
session_start();
$link = mysqli_connect("localhost", "root", "", "testdb");
mysqli_set_charset($link, "utf8");

if (isset($_GET['id'])) {
    $iddonhang = $_GET['id'];

    // Lấy thông tin đơn hàng từ bảng donhang
    $sql = "SELECT * FROM donhang WHERE id_donhang = $iddonhang";
    $result = mysqli_query($link, $sql);

    if ($result) {
        $donhang = mysqli_fetch_assoc($result);
    } else {
        die("Lỗi truy vấn SQL: " . mysqli_error($link));
    }

    // Lấy thông tin chi tiết đơn hàng từ bảng chitietdonhang
    $sql_sp = "SELECT * FROM chitietdonhang WHERE id_donhang = $iddonhang";
    $result_sp = mysqli_query($link, $sql_sp);

    if (!$result_sp) {
        die("Lỗi truy vấn chi tiết đơn hàng: " . mysqli_error($link));
    }

    // Khởi tạo mảng chứa sản phẩm mua
    $sanpham_mua = array();
    while ($row = mysqli_fetch_assoc($result_sp)) {
        array_push($sanpham_mua, $row);
    }

    // Tính tổng tiền
    $tong_tien = 0;
    foreach ($sanpham_mua as $sp) {
        $idsp = $sp['idsp'];
        $sql_gia = "SELECT gia FROM sanpham WHERE idsp = $idsp";
        $result_gia = mysqli_query($link, $sql_gia);
        $row_gia = mysqli_fetch_assoc($result_gia);
        $gia_sp = $row_gia['gia'];
        $tong_tien += $gia_sp * $sp['soluong'];
    }
} else {
    die("Không tìm thấy ID đơn hàng.");
}

mysqli_close($link);

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt hàng thành công</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #4CAF50;
            margin-bottom: 20px;
        }

        .info {
            margin-bottom: 20px;
        }

        .info b {
            color: #333;
        }

        .info p {
            margin: 5px 0;
            font-size: 16px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
            color: #4CAF50;
            margin-top: 20px;
        }

        .back-to-home {
            display: block;
            text-align: center;
            margin-top: 30px;
            font-size: 18px;
            color: #4CAF50;
        }

        .back-to-home a {
            text-decoration: none;
            color: #4CAF50;
            font-weight: bold;
        }

        .back-to-home a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Cảm ơn bạn đã đặt hàng!</h2>
    <p>Đơn hàng của bạn đã được xử lý thành công. Dưới đây là thông tin đơn hàng của bạn:</p>

    <div class="info">
        <b>Thông tin khách hàng:</b>
        <p>Tên người nhận: <?php echo $donhang['tennguoinhan']; ?></p>
        <p>Số điện thoại: <?php echo $donhang['sdt']; ?></p>
        <p>Địa chỉ giao hàng: <?php echo $donhang['diachi']; ?></p>
        <p>Phương thức thanh toán: <?php echo $donhang['phuongthucthanhtoan']; ?></p>
    </div>

    <div class="back-to-home">
        <a href="index.php">Trở về trang chủ</a>
    </div>
</div>

</body>
</html>
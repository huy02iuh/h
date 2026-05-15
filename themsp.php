<?php
header ("Content-Type: text/html; charset=UTF-8");
?>
<?php
include("clskhachhang.php");
$p = new khachhang();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tensp = $_POST["tensp"];
    $gia = $_POST["gia"];
    $idcty = $_POST["idcty"];
    $hinh = $_FILES["hinh"]["name"];
    $tmp = $_FILES["hinh"]["tmp_name"];
    
    // Kiểm tra xem có file hình ảnh hay không
    if ($hinh) {
        // Di chuyển ảnh vào thư mục 'images'
        move_uploaded_file($tmp, "images/" . $hinh);
        // Thêm sản phẩm vào cơ sở dữ liệu
        $p->themsanpham($tensp, $gia, $hinh, $idcty);
    } else {
        echo "Vui lòng chọn hình ảnh!";
    }
}

// Xóa sản phẩm khi nhấn nút Xóa
if (isset($_GET['delete'])) {
    $p->xoasanpham((int)$_GET['delete']);
}
?>

<h2>Thêm sản phẩm mới</h2>
<form method="post" enctype="multipart/form-data">
    Tên sản phẩm: <input type="text" name="tensp" required><br>
    Giá: <input type="text" name="gia" required><br>
    Hình: <input type="file" name="hinh" required><br>
    Công ty:
    <select name="idcty">
        <?php $p->showCongtyOptions(); ?>
    </select><br><br>
    <input type="submit" value="Thêm sản phẩm">
</form>
<div class="back-to-home">
        <a href="index.php">Trở về trang chủ</a>
    </div>
<hr>

<h3>Danh sách sản phẩm</h3>
<?php $p->danhsachsanpham(); ?>

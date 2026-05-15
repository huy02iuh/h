<?php
include("clskhachhang.php");
$p = new khachhang();

// Lấy ID sản phẩm cần sửa từ URL
$idsp = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sanpham = $p->laychitietsanpham($idsp);

if (!$sanpham) {
    echo "Sản phẩm không tồn tại!";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tensp = $_POST["tensp"];
    $gia = $_POST["gia"];
    $idcty = $_POST["idcty"];
    $hinh = $_FILES["hinh"]["name"];
    $tmp = $_FILES["hinh"]["tmp_name"];
    
    if ($hinh) {
        move_uploaded_file($tmp, "images/" . $hinh);
    }
    
    $p->suasanpham($idsp, $tensp, $gia, $hinh, $idcty);
    header("Location: themsp.php"); // Quay lại trang danh sách sau khi sửa
}
?>

<h2>Sửa sản phẩm</h2>
<form method="post" enctype="multipart/form-data">
    Tên sản phẩm: <input type="text" name="tensp" value="<?php echo $sanpham['tensp']; ?>" required><br>
    Giá: <input type="text" name="gia" value="<?php echo $sanpham['gia']; ?>" required><br>
    Hình hiện tại: <br>
    <img src="images/<?php echo $sanpham['hinh']; ?>" width="100"><br>
    Chọn hình mới (để trống nếu không đổi): <input type="file" name="hinh"><br>
    Công ty:
    <select name="idcty">
        <?php 
            // Kết nối tạm để lấy danh sách công ty và so sánh ID
            $link = mysqli_connect("localhost", "root", "", "testdb");
            $res = mysqli_query($link, "SELECT * FROM congty");
            while($row_cty = mysqli_fetch_assoc($res)) {
                // Kiểm tra nếu idcty của sản phẩm trùng với idcty trong list thì thêm attribute 'selected'
                $selected = ($row_cty['idcty'] == $sanpham['idcty']) ? "selected" : "";
                echo "<option value='{$row_cty['idcty']}' $selected>{$row_cty['tencty']}</option>";
            }
            mysqli_close($link);
        ?>
	</select>
    <input type="submit" value="Cập nhật sản phẩm">
</form>
<a href="themsp.php">Hủy bỏ</a>
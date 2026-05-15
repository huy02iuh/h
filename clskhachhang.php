<?php
header ("Content-Type: text/html; charset=UTF-8");
?>
<?php
class khachhang {
    private function connect() {
    $conn = mysqli_connect("localhost", "root", "", "testdb");
    mysqli_set_charset($conn, "utf8"); // <- Dòng này là quan trọng nhất!
    return $conn;
}

    public function xemdscongty() {
        $link = $this->connect();
        $result = mysqli_query($link, "SELECT * FROM congty");
        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['idcty'];
            $ten = $row['tencty'];
            echo "<a href='index.php?idcty=$id'>$ten</a><br>";
        }
        mysqli_close($link);
    }

    public function showCongtyOptions() {
        $link = $this->connect();
        $result = mysqli_query($link, "SELECT * FROM congty");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='{$row['idcty']}'>{$row['tencty']}</option>";
        }
        mysqli_close($link);
    }

    public function themsanpham($tensp, $gia, $hinh, $idcty) {
        $link = $this->connect();
        $sql = "INSERT INTO sanpham (tensp, gia, hinh, idcty) VALUES ('$tensp', '$gia', '$hinh', $idcty)";
        mysqli_query($link, $sql);
        mysqli_close($link);
    }

    public function xemdssanpham($idcty = 0) {
        $link = $this->connect();
        $sql = $idcty > 0 ? "SELECT * FROM sanpham WHERE idcty = $idcty" : "SELECT * FROM sanpham";
        $result = mysqli_query($link, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div id='sanpham'>
                    <div id='sanpham_ten'>{$row['tensp']}</div>
                    <div id='sanpham_hinh'><img src='images/{$row['hinh']}' width='150'></div>
                    <div id='sanpham_gia'>Giá {$row['gia']}</div>
                  </div>";
        }
        mysqli_close($link);
    }

	public function danhsachsanpham() {
		$link = $this->connect();
		$result = mysqli_query($link, "SELECT * FROM sanpham ORDER BY idsp DESC");
		// Thêm cột Sửa vào tiêu đề
		echo "<table border='1'><tr><th>Tên</th><th>Giá</th><th>Hình</th><th>Sửa</th><th>Xóa</th></tr>";
		while ($row = mysqli_fetch_assoc($result)) {
			echo "<tr>
					<td>{$row['tensp']}</td>
					<td>{$row['gia']}</td>
					<td><img src='images/{$row['hinh']}' width='50'></td>
					<td><a href='suasp.php?id={$row['idsp']}'>Sửa</a></td>
					<td><a href='themsp.php?delete={$row['idsp']}' onclick=\"return confirm('Xóa thật hả?')\">Xóa</a></td>
				  </tr>";
		}
		echo "</table>";
		mysqli_close($link);
	}

    public function xoasanpham($idsp) {
        $link = $this->connect();
        mysqli_query($link, "DELETE FROM sanpham WHERE idsp = $idsp");
        mysqli_close($link);
    }
	 public function thongkemuahang(){
	$link = $this->connect();
    $sql = "SELECT congty.tencty, COUNT(sanpham.idsp) AS tongsp 
            FROM congty 
            LEFT JOIN sanpham ON congty.idcty = sanpham.idcty 
            GROUP BY congty.idcty";
    $result = mysqli_query($link, $sql);
	$labels = array();
	$data   = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $labels[] = $row['tencty'];
        $data[] = $row['tongsp'];
    }

    echo "<script>
            echo 'const labels =  . json_encode($labels) . ';';
            const data = " . json_encode($data) . ";
          </script>";

    mysqli_close($link);
	 }
	 // Thêm vào trong class khachhang
	public function laychitietsanpham($idsp) {
		$link = $this->connect();
		$sql = "SELECT * FROM sanpham WHERE idsp = $idsp LIMIT 1";
		$result = mysqli_query($link, $sql);
		$data = mysqli_fetch_assoc($result);
		mysqli_close($link);
		return $data;
	}
	
	public function suasanpham($idsp, $tensp, $gia, $hinh, $idcty) {
		$link = $this->connect();
		// Nếu có hình mới thì cập nhật cả hình, ngược lại giữ nguyên hình cũ
		if ($hinh != "") {
			$sql = "UPDATE sanpham SET tensp='$tensp', gia='$gia', hinh='$hinh', idcty=$idcty WHERE idsp=$idsp";
		} else {
			$sql = "UPDATE sanpham SET tensp='$tensp', gia='$gia', idcty=$idcty WHERE idsp=$idsp";
		}
		mysqli_query($link, $sql);
		mysqli_close($link);
	}
	// Thêm vào class khachhang trong clskhachhang.php
		public function lichsumuahang($id_user) {
			$link = $this->connect();
			// Truy vấn các đơn hàng của user, sắp xếp mới nhất lên đầu
			$sql = "SELECT * FROM donhang WHERE id_user = $id_user ORDER BY id_donhang DESC";
			$result = mysqli_query($link, $sql);
			
			if (mysqli_num_rows($result) > 0) {
				echo "<table border='1' width='100%' style='border-collapse: collapse; text-align: center;'>";
				echo "<tr style='background: #f2f2f2;'>
						<th>Mã Đơn</th>
						<th>Người nhận</th>
						<th>Ngày đặt</th>
						<th>Phương thức</th>
						<th>Chi tiết</th>
					  </tr>";
				while ($row = mysqli_fetch_assoc($result)) {
					echo "<tr>
							<td>#{$row['id_donhang']}</td>
							<td>{$row['tennguoinhan']}</td>
							<td>{$row['ngaydathang']}</td>
							<td>{$row['phuongthucthanhtoan']}</td>
							<td><a href='chitietdonhang.php?id={$row['id_donhang']}'>Xem</a></td>
						  </tr>";
				}
				echo "</table>";
			} else {
				echo "<p>Bạn chưa có đơn hàng nào.</p>";
			}
			mysqli_close($link);
		}

}
?>

<?php
session_start();
if (isset($_GET['idsp'])) {
    $idsp = $_GET['idsp'];
    unset($_SESSION['giohang'][$idsp]);
}
header('Location: giohang.php');
exit;
?>

<?php
require_once("../../model/database.php");
$db = DATABASE::connect();

if (!empty($_POST['id']) && isset($_POST['hoten'])) {
    $id    = $_POST['id'];
    $hoten = trim($_POST['hoten']);

    $sql = "UPDATE nguoidung SET hoten = ? WHERE id = ? AND loai = 3";
    $stmt = $db->prepare($sql);
    
    if ($stmt->execute([$hoten, $id])) {
        echo "OK";
    } else {
        echo "Lỗi database";
    }
} else {
    echo "Dữ liệu không hợp lệ";
}
?>
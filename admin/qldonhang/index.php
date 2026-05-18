<?php 
// 1. BẬT HIỂN THỊ LỖI (Để debug dễ hơn)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Kiểm tra Session
if(!isset($_SESSION)) session_start();
if(!isset($_SESSION["nguoidung"])) header("location:../index.php");

// 3. Nhúng Model (Kiểm tra kỹ đường dẫn)
// Đi ra 2 cấp: qldonhang -> admin -> b8 -> model
require("../../model/database.php");
require("../../model/donhang.php");

// 4. Lấy hành động
if(isset($_REQUEST["action"]))
    $action = $_REQUEST["action"];
else
    $action="xem";

$dh = new DONHANG();

// 5. Xử lý các action
switch($action){
    case "xem":
        // Lấy danh sách tất cả đơn hàng
        $donhang = $dh->laydanhsachdonhang();
        // Kiểm tra file view có tồn tại không
        if(file_exists("main.php")){
            include("main.php");
        } else {
            echo "Lỗi: Không tìm thấy file main.php trong thư mục admin/qldonhang/";
        }
        break;
        
    case "chitiet":
        // Xem chi tiết một đơn hàng
        if(isset($_GET["id"])){
            $ma_dh = $_GET["id"];
            $donhang = $dh->laydonhangtheoid($ma_dh);
            $chitiet = $dh->laychitietdonhang($ma_dh);
            include("detail.php");
        } else {
            echo "Lỗi: Không có ID đơn hàng!";
        }
        break;

    case "capnhat":
        // Cập nhật trạng thái đơn hàng
        if(isset($_POST["id"]) && isset($_POST["trangthai"])){
            $id = $_POST["id"];
            $trangthai = $_POST["trangthai"];
            $dh->capnhattrangthai($id, $trangthai);
            // Chuyển về trang chi tiết để xem kết quả
            header("location:index.php?action=chitiet&id=$id");
            exit();
        } else {
            echo "Lỗi: Thiếu thông tin để cập nhật!";
        }
        break;

    default:
        // Mặc định: hiển thị danh sách đơn hàng
        $donhang = $dh->laydanhsachdonhang();
        include("main.php");
        break;
}
?>
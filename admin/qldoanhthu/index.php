<?php 
if(!isset($_SESSION)) session_start();
if(!isset($_SESSION["nguoidung"]) || $_SESSION["nguoidung"]["loai"] != 1){
    header("location:../index.php");
    exit();
}

require("../../model/database.php");
require("../../model/donhang.php");
require("../../model/thongke.php"); // Require model thống kê mới

if(isset($_REQUEST["action"]))
    $action = $_REQUEST["action"];
else
    $action="thongke";

$tk = new THONGKE();

switch($action){
    case "thongke":
        // Lấy năm hiện tại hoặc năm được chọn
        $nam = isset($_GET["nam"]) ? $_GET["nam"] : date("Y");
        
        // Lấy dữ liệu thống kê theo tháng
        $doanhthu_thang = $tk->doanhthutheothang($nam);
        
        include("main.php");
        break;
        
    default:
        include("main.php");
        break;
}
?>
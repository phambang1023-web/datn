<?php 
if (session_status() == PHP_SESSION_NONE) {
 session_start();
}
if(!isset($_SESSION["nguoidung"])){
    header("location:../index.php");
}

require("../../model/database.php");
require("../../model/danhmuc.php");
require("../../model/mathang.php");

// Xét xem có thao tác nào được chọn
if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action="xem";
}

$dm = new DANHMUC();
$mh = new MATHANG();

switch($action){
    case "xem":
        $mathang = $mh->laymathang();
		include("main.php");
        break;
	case "them":
		$danhmuc = $dm->laydanhmuc();
		include("addform.php");
        break;
	case "xulythem":	
		// xử lý file upload
		$hinhanh = "images/products/" . basename($_FILES["filehinhanh"]["name"]); // đường dẫn ảnh lưu trong db
		$duongdan = "../../" . $hinhanh; // nơi lưu file upload (đường dẫn tính theo vị trí hiện hành)
		move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], $duongdan);
		// xử lý thêm		
        $mathanghh = new MATHANG();
		$mathanghh->settenmathang($_POST["txttenmathang"]);
		$mathanghh->setmota($_POST["txtmota"]);
		$mathanghh->setgiagoc(max(0, (float)$_POST["txtgianhap"]));
		$mathanghh->setgiaban(max(0, (float)$_POST["txtgiaban"]));
		$mathanghh->setsoluongton(max(0, (int)$_POST["txtsoluong"]));
		$mathanghh->setdanhmuc_id($_POST["optdanhmuc"]);
        $mathanghh->sethinhanh($hinhanh);
		$mh->themmathang($mathanghh);
		$mathang = $mh->laymathang();
		include("main.php");
        break;
	case "xoa":
		if(isset($_GET["id"])){
            $mathanghh = new MATHANG();        
            $mathanghh->setid($_GET["id"]);
			$mh->xoamathang($mathanghh);
        }
		$mathang = $mh->laymathang();
		include("main.php");
		break;	
    case "chitiet":
        if(isset($_GET["id"])){ 
            $m = $mh->laymathangtheoid($_GET["id"]);            
            include("detail.php");
        }
        else{
            $mathang = $mh->laymathang();        
            include("main.php");            
        }
        break;
    case "sua":
        if(isset($_GET["id"])){ 
            $m = $mh->laymathangtheoid($_GET["id"]);
            $danhmuc = $dm->laydanhmuc(); 
            include("updateform.php");
        }
        else{
            $mathang = $mh->laymathang();        
            include("main.php");            
        }
        break;
    case "xulysua":
    $mathanghh = new MATHANG();
    $mathanghh->setid($_POST["txtid"]);
    $mathanghh->setdanhmuc_id($_POST["optdanhmuc"]);
    $mathanghh->settenmathang($_POST["txttenhang"]);
    $mathanghh->setmota($_POST["txtmota"]);
    $mathanghh->setgiagoc(max(0, (float)$_POST["txtgiagoc"]));
    $mathanghh->setgiaban(max(0, (float)$_POST["txtgiaban"]));
    $mathanghh->setsoluongton(max(0, (int)$_POST["txtsoluongton"]));
    $mathanghh->setluotxem($_POST["txtluotxem"]);
    $mathanghh->setluotmua($_POST["txtluotmua"]);
    $mathanghh->sethinhanh($_POST["txthinhcu"]);

    if (isset($_FILES["filehinhanh"]) && $_FILES["filehinhanh"]["name"] != "") {
        $hinhanh = "images/products/" . basename($_FILES["filehinhanh"]["name"]);
        $mathanghh->sethinhanh($hinhanh);
        move_uploaded_file(
            $_FILES["filehinhanh"]["tmp_name"],
            "../../" . $hinhanh
        );
    }

    $mh->suamathang($mathanghh);


    
        // hiển thị ds mặt hàng
        $mathang = $mh->laymathang();    
        include("main.php");
        break;

    default:
        break;
}
?>

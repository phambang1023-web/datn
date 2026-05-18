<?php 
// 1. BẮT ĐẦU SESSION (Rất quan trọng cho giỏ hàng)


// 2. SỬA ĐƯỜNG DẪN MODEL (vì file này ở gốc)
require("model/database.php");
require("model/danhmuc.php");
require("model/mathang.php");
require("model/giohang.php");
require_once __DIR__ . "/../model/nguoidung.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$dm = new DANHMUC();
$danhmuc = $dm->laydanhmuc();
$mh = new MATHANG();
$mathangxemnhieu = $mh->laymathangxemnhieu();

$action = isset($_REQUEST["action"]) ? $_REQUEST["action"] : "null";

switch($action){
    case "null": 	
    	$mathang = $mh->laymathang();
        include("public/main.php"); // Sửa đường dẫn view
        break;
    case "group": 
        if(isset($_REQUEST["id"])){
            $madm = $_REQUEST["id"];
            $dmuc = $dm->laydanhmuctheoid($madm);
            $mathang = $mh->laymathangtheodanhmuc($madm);
            include("public/group.php"); // Sửa đường dẫn view
        }
        break;
    case "detail": 
        if(isset($_GET["id"])){
            $mahang = $_GET["id"];
            $mh->tangluotxem($mahang);
            $mhct = $mh->laymathangtheoid($mahang);
            $madm = $mhct["danhmuc_id"];
            $mathang = $mh->laymathangtheodanhmuc($madm);
            include("public/detail.php"); // Sửa đường dẫn view
        }
        break;
    case "chovaogio":
        if(isset($_REQUEST["id"])) $id = $_REQUEST["id"];
        $soluong = isset($_REQUEST["soluong"]) ? $_REQUEST["soluong"] : 1;

        if(isset($_SESSION["giohang"][$id])){
            $soluong_moi = $soluong + $_SESSION["giohang"][$id];
            themhangvaogio($id, $soluong_moi);
        } else {
            themhangvaogio($id, $soluong);
        }
        $giohang = laygiohang();
        include("public/cart.php"); // Sửa đường dẫn view
        break;

    // 3. THÊM CASE "cart" BỊ THIẾU
    case "cart": 
        $giohang = laygiohang();
        include("public/cart.php"); // Sửa đường dẫn view
        break;   

    case "capnhatgio":
        if(isset($_REQUEST["mh"])){
            $m_array = $_REQUEST["mh"]; 
            foreach ($m_array as $id => $soluong)  {
                if($soluong > 0)
                    capnhatsolong($id, $soluong);
                else
                    xoamotmathang($id);
            }
        }     
            // Nếu chưa đăng nhập, chuyển tới trang login và giữ lại action để trả về
            if(!isset($_SESSION["nguoidung"])){
                header("Location: admin/ktnguoidung/login.php?return=hoso");
                exit();
            }
            include("public/profile.php");
        include("public/cart.php"); // Sửa đường dẫn view
        break;

    case "xoagiohang":
        xoagiohang();
        $giohang = laygiohang();
        include("public/cart.php"); // Sửa đường dẫn view
        break;
    
    case "hoso": 
    // Kiểm tra session trực tiếp
        if(!isset($_SESSION["nguoidung"])){
            // Nếu chưa đăng nhập, chuyển hướng về trang login đúng đường dẫn
            header("Location: admin/ktnguoidung/login.php");
            exit();
        } else {
            // Nếu đã đăng nhập, hiển thị profile
            // Mẹo: Nên include thêm top và bottom để có menu và chân trang
            include("public/inc/top.php"); 
            include("public/profile.php");
            include("public/inc/bottom.php"); // Nếu bạn có file này
        }
        break;

    case "xlhoso":
        if(!isset($_SESSION["nguoidung"])){
            header("Location: admin/ktnguoidung/login.php");
            exit();
        }

        $nd = new NGUOIDUNG(); // Khởi tạo đúng biến $nd để dùng bên dưới
        
        // Lấy thông tin từ form
        $id = $_POST["txtid"];
        $email = $_POST["txtemail"];
        $hoten = $_POST["txthoten"];
        $sodt = $_POST["txtdienthoai"];
        $hinh = $_POST["txthinhanh"];

        // Xử lý upload ảnh mới nếu có
        if($_FILES["fhinh"]["name"] != ""){
            $hinhanh = $_FILES["fhinh"];
            $filename = $hinhanh["name"];
            // Đường dẫn lưu ảnh (Lưu ý: kiểm tra kỹ đường dẫn này tính từ index.php)
            $duongdan = "images/users/" . $filename; 
            move_uploaded_file($hinhanh["tmp_name"], $duongdan);
            $hinh = $filename; // Cập nhật tên ảnh mới
        }

        // Set dữ liệu cho đối tượng (Sửa lại tên biến cho khớp với model NGUOIDUNG của bạn)
        $nd->setid($id);
        $nd->setemail($email); // Thường email không cho sửa, nhưng nếu set để query thì ok
        $nd->sethoten($hoten);
        $nd->setsodienthoai($sodt);
        $nd->sethinhanh($hinh);

        // Gọi hàm cập nhật
        $nd->capnhatnguoidung($nd);

        // Cập nhật lại SESSION để hiển thị thông tin mới ngay lập tức
        $_SESSION["nguoidung"] = $nd->laythongtinnguoidung($email);

        // Load lại trang hồ sơ
        include("public/inc/top.php");
        include("public/profile.php");
        include("public/inc/bottom.php");
        break;


    
    default:
        $mathang = $mh->laymathang();
        include("public/main.php"); // Sửa đường dẫn view
        break;
}
?>

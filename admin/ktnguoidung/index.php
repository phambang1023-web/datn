<?php
// Bắt đầu session
if (session_status() == PHP_SESSION_NONE) {
 session_start();
}

// Tải model
require_once("../../model/database.php");
require_once("../../model/nguoidung.php");
$nd = new NGUOIDUNG();

// Lấy action
if(isset($_REQUEST["action"]))
    $action = $_REQUEST["action"];
else
    $action="main";

// Khởi tạo
$isLogin = isset($_SESSION["nguoidung"]);
$tb = ""; // Biến chứa thông báo lỗi

switch($action){
    case "main": // Trang dashboard admin
        if(!$isLogin){ // Nếu chưa đăng nhập, bắt login
            include("login.php");
        }
        else if($_SESSION["nguoidung"]["loai"] == 3){ // Nếu là khách hàng, đá ra
             header("Location: ../../"); // Về trang chủ public
             exit();
        }
        else{ // Nếu là admin/NV, cho vào
            include("main.php");
        }
        break;
        
    case "xldangnhap": // Xử lý đăng nhập
        $email = $_POST["txtemail"];
        $matkhau = $_POST["txtmatkhau"];
        if($nd->kiemtranguoidunghople($email, $matkhau)){
            $ketqua = $nd->laythongtinnguoidung($email);
            $_SESSION["nguoidung"] = $ketqua; // Giữ session "nguoidung"
            
            // ===== SỬA: THÊM PHÂN QUYỀN =====
            if($ketqua["loai"] == 1 || $ketqua["loai"] == 2) {
                // Nếu là Admin (1) hoặc Nhân viên (2) -> Cho vào trang main admin
                include("main.php");
            } else {
                // Nếu là Khách hàng (3) -> Chuyển về trang public (gốc)
                header("Location: ../../"); 
                exit();
            }
            // ================================

        }
        else{
            // Gán thông báo lỗi để login.php hiển thị
            $tb = "Đăng nhập không thành công! Sai email, mật khẩu hoặc tài khoản bị khóa.";
            include("login.php");
        }
        break;
        
    case "dangxuat": // Đăng xuất
        unset($_SESSION["nguoidung"]);
        header("Location: ../../"); // Về trang chủ public
        exit();
        break;
        
    case "hoso": // Xem hồ sơ
        if(!$isLogin)
            include("login.php");
        else
            include("profile.php");
        break;
        
    case "xlhoso": // Xử lý hồ sơ
        if(!$isLogin){
            include("login.php");
            break;
        }
            
        // Lấy thông tin
		$nguoidung = new NGUOIDUNG();
		$nguoidung->setid($_POST["txtid"]);
		$nguoidung->setemail($_POST["txtemail"]);
		$nguoidung->sethoten($_POST["txthoten"]);
		$nguoidung->setsodienthoai($_POST["txtdienthoai"]);
		$nguoidung->sethinhanh($_POST["txthinhanh"]); // ảnh cũ
		
		// Xử lý ảnh
		if($_FILES["fhinh"]["name"]!=""){
			$hinh = $_FILES["fhinh"];
			// Đường dẫn (tính từ file index.php này)
			$duongdan = "../../images/users/" . $hinh["name"]; 
			move_uploaded_file($hinh["tmp_name"], $duongdan);
			$nguoidung->sethinhanh($hinh["name"]);
		}
		
		// Cập nhật CSDL
		$nd->capnhatnguoidung($nguoidung);
		
		// Cập nhật lại session
		$_SESSION["nguoidung"] = $nd->laythongtinnguoidung($_POST["txtemail"]);
		
		// Tải lại trang profile
		include("profile.php");
        break;
        
    case "matkhau": // Form đổi mật khẩu
        if(!$isLogin)
            include("login.php");
        else
            include("changepass.php");
        break;
        
    case "doimatkhau": // Xử lý đổi mật khẩu
        if(!$isLogin){
            include("login.php");
            break;
        }
        
		$nguoidung = new NGUOIDUNG();
		$nguoidung->setemail($_POST["txtemail"]);
		$nguoidung->setmatkhau($_POST["txtmatkhaumoi"]);
		$nd->doimatkhau($nguoidung);
		
		// Tải lại trang đổi mật khẩu (có thể thêm $tb="Đổi thành công")
		include("changepass.php");
        break;

    case "xldangky": // Hiển thị trang đăng ký
        include("register.php");
        break;

    case "xlxldangky": // Xử lý đăng ký
        $email = $_POST["txtemail"];
        $matkhau = $_POST["txtmatkhau"];
        $matkhau2 = $_POST["txtmatkhau2"];
        $hoten = $_POST["txthoten"];
        $sodienthoai = $_POST["txtsodienthoai"];

        // Kiểm tra mật khẩu trùng khớp
        if($matkhau != $matkhau2){
            $tb = "Mật khẩu không trùng khớp!";
            include("register.php");
            break;
        }

        // Kiểm tra email đã tồn tại
        if($nd->kiemtraemail($email)){
            $tb = "Email này đã được sử dụng! Vui lòng chọn email khác.";
            include("register.php");
            break;
        }

        // Tạo user mới với loại = 3 (khách hàng/người dùng)
        $nguoidung = new NGUOIDUNG();
        $nguoidung->setemail($email);
        $nguoidung->setmatkhau($matkhau);
        $nguoidung->sethoten($hoten);
        $nguoidung->setsodienthoai($sodienthoai);
        $nguoidung->setloai(3); // Loại 3 = Khách hàng/Người dùng

        $id = $nd->themnguoidung($nguoidung);
        if($id){
            $thanhcong = true;
            include("register.php");
        } else {
            $tb = "Đăng ký không thành công! Vui lòng thử lại.";
            include("register.php");
        }
        break;
        
    default:
        break;
}
?>
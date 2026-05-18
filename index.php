<?php
// ==================== KHỞI ĐỘNG SESSION ====================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==================== NẠP CÁC MODEL ====================
require_once "model/database.php";
require_once "model/danhmuc.php";
require_once "model/mathang.php";
require_once "model/giohang.php";
require_once "model/donhang.php";
require_once "model/nguoidung.php";
require_once "model/khuyenmai.php";

// ==================== KHỞI TẠO ĐỐI TƯỢNG CHUNG ====================
$dm = new DANHMUC();
$mh = new MATHANG();

$danhmuc          = $dm->laydanhmuc();           // Menu
$mathangxemnhieu  = $mh->laymathangxemnhieu();   // Sidebar "Xem nhiều"

// ==================== XÁC ĐỊNH ACTION ====================
$action = $_REQUEST['action'] ?? 'null';

// ==================== ĐIỀU KHIỂN CHÍNH ====================
switch ($action) {

    // Trang chủ
    case 'null':
    case 'default':
        $mathang = $mh->laymathang();
        include "public/main.php";
        break;

    // Danh mục sản phẩm
    case 'group':
        $madm = $_REQUEST['id'] ?? null;
        if ($madm && $dmuc = $dm->laydanhmuctheoid($madm)) {
            $tendm   = $dmuc['tendanhmuc'];
            $mathang = $mh->laymathangtheodanhmuc($madm);
            include "public/group.php";
        } else {
            $mathang = $mh->laymathang();
            include "public/main.php";
        }
        break;

    // Chi tiết sản phẩm
    case 'detail':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $mh->tangluotxem($id);
            $mhct    = $mh->laymathangtheoid($id);
            $mathang = $mh->laymathangtheodanhmuc($mhct['danhmuc_id']);
            include "public/detail.php";
        }
        break;

    // ==================== GIỎ HÀNG ====================
    case 'chovaogio':
        $id      = $_REQUEST['id'] ?? 0;
        $soluong = $_REQUEST['soluong'] ?? 1;
        $soluong = max(1, (int)$soluong);

        if (!themhangvaogio($id, $soluong)) {
            $_SESSION['loi_giohang'] = "Sản phẩm đã hết hàng hoặc không tồn tại.";
        }
        $giohang = laygiohang();
        include "public/cart.php";
        break;

    case 'cart':
    case 'capnhatgio':
        if ($action === 'capnhatgio' && isset($_REQUEST['mh'])) {
            foreach ($_REQUEST['mh'] as $id => $sl) {
                $sl = (int)$sl;
                if ($sl > 0) capnhatsoluong($id, $sl);
                else xoamotmathang($id);
            }
        }
        $loiTonKho = kiemtragiohangtontai();
        if (!empty($loiTonKho)) {
            $_SESSION['loi_giohang'] = implode("<br>", $loiTonKho);
        }
        $giohang = laygiohang();
        include "public/cart.php";
        break;

    case 'xoamotmathang':
        if (isset($_REQUEST['id'])) xoamotmathang($_REQUEST['id']);
        $giohang = laygiohang();
        include "public/cart.php";
        break;

    case 'xoagiohang':
        xoagiohang();
        unset($_SESSION['khuyenmai']);
        $giohang = laygiohang();
        include "public/cart.php";
        break;

    case 'apdungkhuyenmai':
        $ma = $_POST['makhuyenmai'] ?? '';
        $kmModel = new KHUYENMAI();
        $km = $kmModel->laytheoma($ma);
        $tong = tinhtiengiohang();
        $tiengiam = $kmModel->tinhgiamgia($km, $tong);
        $lydoKhongHopLe = $kmModel->lydokhonghople($km, $tong);

        if ($tiengiam > 0) {
            $_SESSION['khuyenmai'] = array(
                'id' => $km['id'],
                'ma' => $km['ma'],
                'ten' => $km['ten'],
                'tiengiam' => $tiengiam
            );
            $_SESSION['thongbao_khuyenmai'] = "Đã áp dụng mã " . $km['ma'] . ".";
        } else {
            unset($_SESSION['khuyenmai']);
            $_SESSION['loi_khuyenmai'] = $lydoKhongHopLe ?: "Mã giảm giá không hợp lệ.";
        }
        header("Location: index.php?action=thanhtoan");
        exit;

    case 'xoakhuyenmai':
        unset($_SESSION['khuyenmai']);
        header("Location: index.php?action=thanhtoan");
        exit;

    // ==================== THANH TOÁN ====================
    case 'thanhtoan':
        if (!isset($_SESSION['nguoidung'])) {
            echo "<script>alert('Vui lòng đăng nhập!'); location='admin/ktnguoidung/login.php';</script>";
            exit;
        }
        if (isset($_REQUEST['mh'])) {
            foreach ($_REQUEST['mh'] as $id => $sl) {
                $sl = (int)$sl;
                if ($sl > 0) capnhatsoluong($id, $sl);
                else xoamotmathang($id);
            }
        }
        if (demhangtronggio() == 0) {
            echo "<script>alert('Giỏ hàng rỗng!'); location='index.php';</script>";
            exit;
        }
        $loiTonKho = kiemtragiohangtontai();
        if (!empty($loiTonKho)) {
            $_SESSION['loi_giohang'] = implode("<br>", $loiTonKho);
            header("Location: index.php?action=cart");
            exit;
        }
        $giohang = laygiohang();
        if (empty($giohang)) {
            $_SESSION['loi_giohang'] = "Giỏ hàng không còn sản phẩm hợp lệ.";
            header("Location: index.php?action=cart");
            exit;
        }
        $tongtruocgiam = tinhtiengiohang();
        $khuyenmai = $_SESSION['khuyenmai'] ?? null;
        $tiengiam = 0;
        if ($khuyenmai) {
            $kmModel = new KHUYENMAI();
            $km = $kmModel->laytheoid((int)$khuyenmai['id']);
            $tiengiam = $kmModel->tinhgiamgia($km, $tongtruocgiam);
            if ($tiengiam <= 0) {
                unset($_SESSION['khuyenmai']);
                $khuyenmai = null;
            } else {
                $_SESSION['khuyenmai']['tiengiam'] = $tiengiam;
                $khuyenmai = $_SESSION['khuyenmai'];
            }
        }
        $tongthanhtoan = max(0, $tongtruocgiam - $tiengiam);
        include "public/checkout.php";
        break;

    case 'xulythanhtoan':
        if (!isset($_SESSION['nguoidung']) || demhangtronggio() == 0) {
            header("Location: index.php");
            exit;
        }

        $nguoidung_id = $_SESSION['nguoidung']['id'];
        $tongtruocgiam = tinhtiengiohang();
        $khuyenmai = $_SESSION['khuyenmai'] ?? null;
        $tiengiam = 0;
        $khuyenmai_id = null;
        if ($khuyenmai) {
            $kmModel = new KHUYENMAI();
            $km = $kmModel->laytheoid((int)$khuyenmai['id']);
            $tiengiam = $kmModel->tinhgiamgia($km, $tongtruocgiam);
            if ($tiengiam > 0) {
                $khuyenmai_id = (int)$km['id'];
            }
        }
        $tongtien = max(0, $tongtruocgiam - $tiengiam);
        $ghichu       = $_POST['txtdiachi'] ?? '';
        $pttt         = $_POST['phuongthucthanhtoan'] ?? 1;

        $giohang = laygiohang();
        if (empty($giohang)) {
            $_SESSION['loi_giohang'] = "Giỏ hàng không còn sản phẩm hợp lệ.";
            header("Location: index.php?action=cart");
            exit;
        }
        try {
            $dh = new DONHANG();
            $donhang_id = $dh->dathangvatrukho($nguoidung_id, null, $tongtien, $ghichu, $pttt, $giohang, $khuyenmai_id, $tiengiam, $tongtruocgiam);
        } catch (Exception $e) {
            $_SESSION['loi_giohang'] = $e->getMessage();
            header("Location: index.php?action=cart");
            exit;
        }

        xoagiohang();
        unset($_SESSION['khuyenmai']);
        include "public/success.php";
        break;

    // ==================== QUẢN LÝ TÀI KHOẢN ====================
    case 'xemdonhang':
        if (!isset($_SESSION['nguoidung'])) {
            header("Location: index.php");
            exit;
        }
        $donhang = (new DONHANG())->laydonhangcuanguoidung($_SESSION['nguoidung']['id']);
        include "public/orders.php";
        break;

    case 'chitietdonhang':
        if(isset($_GET["id"])){
        $id = $_GET["id"];
        $dh = new DONHANG();
        
        // LẤY ĐÚNG TÊN BIẾN: $donhang_hientai và $chitiet
        $donhang_hientai = $dh->laydonhangtheoid($id);
        $chitiet = $dh->laychitietdonhang($id);

        // BẮT BUỘC PHẢI INCLUDE FILE VIEW Ở ĐÂY
        include("public/orderdetail.php");  // hoặc detail.php tùy bạn đặt tên
    } else {
        echo "<div class='alert alert-danger'>Không tìm thấy đơn hàng!</div>";
    }
    break;

    case 'hoso':
        if (!isset($_SESSION['nguoidung'])) {
            header("Location: admin/ktnguoidung/login.php");
            exit;
        }
        include "public/inc/top.php";
        include "public/profile.php";
        include "public/inc/bottom.php";
        break;

    case 'xlhoso':
        if (!isset($_SESSION['nguoidung'])) {
            header("Location: admin/ktnguoidung/login.php");
            exit;
        }

        $nd = new NGUOIDUNG();
        $id    = $_POST['txtid'];
        $email = $_POST['txtemail'];
        $hoten = $_POST['txthoten'];
        $sodt  = $_POST['txtdienthoai'];
        $hinh  = $_POST['txthinhanh'];

        // Upload ảnh mới nếu có
        if (isset($_FILES['fhinh']) && $_FILES['fhinh']['error'] === 0) {
            $filename = time() . "_" . $_FILES['fhinh']['name'];
            move_uploaded_file($_FILES['fhinh']['tmp_name'], "images/users/" . $filename);
            $hinh = $filename;
        }

        $nd->setid($id);
        $nd->setemail($email);
        $nd->sethoten($hoten);
        $nd->setsodienthoai($sodt);
        $nd->sethinhanh($hinh);
        $nd->capnhatnguoidung($nd);

        $_SESSION['nguoidung'] = $nd->laythongtinnguoidung($email);

        include "public/inc/top.php";
        include "public/profile.php";
        include "public/inc/bottom.php";
        break;

    // ==================== MẶC ĐỊNH ====================
    default:
        $mathang = $mh->laymathang();
        include "public/main.php";
        break;
}
?>

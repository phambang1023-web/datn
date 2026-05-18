<?php
// BẮT ĐẦU SESSION
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ĐƯỜNG DẪN TUYỆT ĐỐI → KHÔNG BAO GIỜ LỖI DÙ GỌI TỪ ĐÂU
require_once __DIR__ . "/../../model/database.php";
require_once __DIR__ . "/../../model/danhmuc.php";
require_once __DIR__ . "/../../model/mathang.php";
require_once __DIR__ . "/../../model/giohang.php";

$dm = new DANHMUC();
$danhmuc = $dm->laydanhmuc();

$mh = new MATHANG();
$mathangxemnhieu = $mh->laymathangxemnhieu();

$sl_giohang = function_exists('demhangtronggio') ? demhangtronggio() : 0;

// Xác định trang hiện tại để đánh dấu active
$current_page = basename($_SERVER['PHP_SELF']);
$avatar = !empty($_SESSION['nguoidung']['hinhanh']) ? $_SESSION['nguoidung']['hinhanh'] : 'default-avatar.png';
$userLoai = isset($_SESSION['nguoidung']['loai']) ? (int)$_SESSION['nguoidung']['loai'] : 3;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?php 
        echo ($current_page == 'gioithieu.php') ? 'Giới thiệu - ' : '';
        echo ($current_page == 'index.php' || $current_page == '') ? 'Trang chủ - ' : '';
        ?>
    </title>

    <!-- Bootstrap 5 + Icons + Font đẹp -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; }
        .navbar-brand { font-family: 'Nunito', sans-serif; font-weight: 700; font-size: 1.9rem; }
        .navbar { box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .nav-link { transition: all 0.3s; }
        .nav-link:hover { color: #fff !important; transform: translateY(-2px); }
        .badge-animate { animation: pulse 2s infinite; }
        @keyframes pulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.3); } }
        .dropdown-item:hover { background: #0d6efd; color: white !important; border-radius: 6px; }
    </style>
</head>
<body>

<!-- HEADER ĐẸP LUNG LINH -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
    <div class="container px-4 px-lg-5">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
    <img src="images/nikedas.png" alt="Logo" style="height:70px;">
</a>


        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo in_array($current_page, ['index.php','']) ? 'active fw-bold' : ''; ?>" 
                       href="index.php">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page=='gioithieu.php'?'active fw-bold':''; ?>" 
                       href="gioithieu.php">Giới thiệu</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Danh mục sản phẩm
                    </a>
                    <ul class="dropdown-menu shadow border-0">
                        <?php if (!empty($danhmuc)): ?>
                            <?php foreach ($danhmuc as $d): ?>
                                <li>
                                    <a class="dropdown-item" href="index.php?action=group&id=<?php echo $d['id']; ?>">
                                        <?php echo htmlspecialchars($d['tendanhmuc']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            <li><hr class="dropdown-divider"></li>
                            
                        <?php else: ?>
                            <li><a class="dropdown-item text-muted">Chưa có danh mục</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <!-- ĐĂNG NHẬP / TÀI KHOẢN -->
               <?php if (isset($_SESSION['nguoidung'])): ?>
    <div class="dropdown">
        <a class="btn btn-outline-light dropdown-toggle d-flex align-items-center gap-2 shadow-sm" 
           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <!-- ẢNH AVATAR TRÒN ĐẸP -->
            <img src="images/users/<?php echo htmlspecialchars($avatar); ?>" 
                 alt="<?php echo htmlspecialchars($_SESSION['nguoidung']['hoten']); ?>"
                 class="rounded-circle border border-2 border-white"
                 width="38" height="38" style="object-fit: cover;">
            <span class="d-none d-md-inline fw-medium">
                <?php echo htmlspecialchars($_SESSION['nguoidung']['hoten']); ?>
            </span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2">
            <?php if ($userLoai === 1 || $userLoai === 2): ?>
                <li><a class="dropdown-item fw-bold text-primary" href="admin/ktnguoidung/index.php?action=main">
                    <i class="bi bi-shield-lock me-2"></i>Trang quản trị
                </a></li>
                <li><hr class="dropdown-divider"></li>
            <?php endif; ?>
            <li><a class="dropdown-item" href="index.php?action=xemdonhang"><i class="bi bi-truck me-2"></i>Đơn hàng của tôi</a></li>
            <li><a class="dropdown-item" href="index.php?action=hoso"><i class="bi bi-person-circle me-2"></i>Hồ sơ của tôi</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="admin/ktnguoidung/index.php?action=dangxuat">
                <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
            </a></li>
        </ul>
    </div>
<?php else: ?>
    <a href="admin/ktnguoidung/login.php" class="btn btn-outline-light px-4">
        <i class="bi bi-person me-1"></i> Đăng nhập
    </a>
<?php endif; ?>

                <!-- GIỎ HÀNG -->
                <a href="index.php?action=cart" class="btn btn-warning position-relative">
                    <i class="bi bi-cart3 fs-5"></i>
                    <span class="d-none d-sm-inline ms-2">Giỏ hàng</span>
                    <?php if ($sl_giohang > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger badge-animate">
                            <?php echo $sl_giohang; ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Mở container chính -->
<section class="py-4">
    <div class="container px-4 px-lg-5">

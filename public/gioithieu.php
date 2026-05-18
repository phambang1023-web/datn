<?php
// Bắt đầu session + nạp các model cần thiết (giữ nguyên cấu trúc cũ)
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . "/../model/database.php";
require_once __DIR__ . "/../model/danhmuc.php";
require_once __DIR__ . "/../model/mathang.php";
require_once __DIR__ . "/../model/giohang.php";

$dm = new DANHMUC();
$danhmuc = $dm->laydanhmuc();
$mh = new MATHANG();
$mathangxemnhieu = $mh->laymathangxemnhieu();

// Đếm giỏ hàng để hiển thị badge
$sl_giohang = function_exists('demhangtronggio') ? demhangtronggio() : 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giới thiệu - ABC Shop | Văn phòng phẩm cao cấp</title>

    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; color: #333; }
        .navbar-brand { font-family: 'Nunito', sans-serif; font-weight: 700; font-size: 1.9rem; }
        .hero-section {
            background: linear-gradient(rgba(13, 110, 253, 0.85), rgba(13, 202, 240, 0.9)), 
                        url('images/banner-gioithieu.jpg') center/cover no-repeat;
            color: white;
            min-height: 80vh;
            display: flex;
            align-items: center;
        }
        .feature-icon {
            font-size: 3rem;
            color: #0d6efd;
        }
        .card-hover {
            transition: all 0.4s;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .card-hover:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .team-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 5px solid #0d6efd;
        }
        footer { background: #0d0d0d; color: #ddd; }
        .navbar { box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
       
    <!-- HEADER - Giống hệt index.php (đã làm đẹp rồi) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient" style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
        <div class="container px-4">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="bi bi-shop-window fs-2 me-2"></i> ABC Shop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="gioithieu.php">Giới thiệu</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Danh mục</a>
                        <ul class="dropdown-menu">
                            <?php foreach($danhmuc as $d): ?>
                                <li><a class="dropdown-item" href="index.php?action=group&id=<?php echo $d['id']; ?>">
                                    <?php echo htmlspecialchars($d['tendanhmuc']); ?>
                                </a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                </ul>
                <div class="d-flex gap-3 align-items-center">
                    <?php if(isset($_SESSION['nguoidung'])): ?>
                        <span class="text-white">Xin chào, <?php echo htmlspecialchars($_SESSION['nguoidung']['hoten']); ?>!</span>
                        <a href="admin/ktnguoidung/index.php?action=dangxuat" class="btn btn-outline-light btn-sm">Đăng xuất</a>
                    <?php else: ?>
                        <a href="admin/ktnguoidung/login.php" class="btn btn-outline-light btn-sm">Đăng nhập</a>
                    <?php endif; ?>
                    <a href="index.php?action=cart" class="btn btn-warning position-relative">
                        <i class="bi bi-cart3"></i> Giỏ hàng
                        <?php if($sl_giohang > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo $sl_giohang; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">Chào mừng đến với ABC Shop</h1>
            <p class="lead fs-3 mb-5">Nơi hội tụ những sản phẩm văn phòng phẩm chất lượng cao nhất!</p>
            <a href="index.php" class="btn btn-light btn-lg px-5 py-3 shadow">
                <i class="bi bi-bag-heart"></i> Mua sắm ngay
            </a>
        </div>
    </section>

    <!-- TẦM NHÌN & SỨ MỆNH -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row text-center g-5">
                <div class="col-md-4">
                    <div class="feature-icon mb-3">
                    </div>
                    <h3 class="fw-bold text-primary">Tầm nhìn</h3>
                    <p class="fs-5">Trở thành cửa hàng văn phòng phẩm trực tuyến được yêu thích nhất Việt Nam vào năm 2030.</p>
                </div>
                <div class="col-md-4">
                    <div class="feature-icon mb-3">
                    </div>
                    <h3 class="fw-bold text-success">Sứ mệnh</h3>
                    <p class="fs-5">Mang đến sản phẩm chất lượng cao, giá cả hợp lý và trải nghiệm mua sắm tuyệt vời nhất cho mọi khách hàng.</p>
                </div>
                <div class="col-md-4">
                    <div class="feature-icon mb-3">
                    </div>
                    <h3 class="fw-bold text-warning">Giá trị cốt lõi</h3>
                    <p class="fs-5">Chất lượng - Uy tín - Nhanh chóng - Thân thiện - Sáng tạo</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TẠI SAO CHỌN CHÚNG TÔI -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 display-5 fw-bold">Tại sao chọn ABC Shop?</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="text-center card-hover p-4 rounded-4 h-100 bg-light">
                        <i class="bi bi-shield-check text-success fs-1 mb-3"></i>
                        <h5>Sản phẩm chính hãng 100%</h5>
                        <p>Cam kết đền bù gấp 10 nếu phát hiện hàng giả</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center card-hover p-4 rounded-4 h-100 bg-light">
                        <i class="bi bi-truck text-primary fs-1 mb-3"></i>
                        <h5>Giao hàng siêu tốc</h5>
                        <p>Nội thành 2h - Toàn quốc 1-3 ngày</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center card-hover p-4 rounded-4 h-100 bg-light">
                        <i class="bi bi-arrow-counterclockwise text-warning fs-1 mb-3"></i>
                        <h5>Đổi trả dễ dàng</h5>
                        <p>Đổi trả trong 30 ngày, miễn phí vận chuyển</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center card-hover p-4 rounded-4 h-100 bg-light">
                        <i class="bi bi-headset text-danger fs-1 mb-3"></i>
                        <h5>Hỗ trợ 24/7</h5>
                        <p>Luôn sẵn sàng giải đáp mọi thắc mắc</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ĐỘI NGŨ -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 display-5 fw-bold">Đội ngũ của chúng tôi</h2>
            <div class="row justify-content-center g-5">
                <div class="col-md-3 text-center">
                    <img src="images/team1.jpg" alt="Founder" class="rounded-circle team-img mb-3 shadow">
                    <h5>Nguyễn Văn A</h5>
                    <p class="text-primary fw-bold">Founder & CEO</p>
                </div>
                <div class="col-md-3 text-center">
                    <img src="images/team2.jpg" alt="Designer" class="rounded-circle team-img mb-3 shadow">
                    <h5>Trần Thị B</h5>
                    <p class="text-success fw-bold">Creative Director</p>
                </div>
                <div class="col-md-3 text-center">
                    <img src="images/team3.jpg" alt="Support" class="rounded-circle team-img mb-3 shadow">
                    <h5>Lê Văn C</h5>
                    <p class="text-warning fw-bold">Customer Support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="py-5 text-white">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h4><i class="bi bi-shop-window"></i> ABC Shop</h4>
                    <p>Địa chỉ: 123 Đường ABC, Quận 1, TP.HCM</p>
                    <p>Hotline: 1900.1234</p>
                    <p>Email: support@abcshop.vn</p>
                </div>
                <div class="col-md-4">
                    <h5>Chính sách</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white">Chính sách bảo hành</a></li>
                        <li><a href="#" class="text-white">Chính sách đổi trả</a></li>
                        <li><a href="#" class="text-white">Chính sách giao hàng</a></li>
                    </ul>
                </div>
                <div class="col-md-4 text-center">
                    <h5>Theo dõi chúng tôi</h5>
                    <div class="fs-1">
                        <a href="#" class="text-white mx-2"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white mx-2"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white mx-2"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>
            </div>
            <hr>
            <p class="text-center mb-0">&copy;</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>

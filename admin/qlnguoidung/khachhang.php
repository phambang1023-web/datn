<?php include("../inc/top.php"); ?>
<?php
if (session_status() == PHP_SESSION_NONE) session_start();
if (!isset($_SESSION["nguoidung"]) || $_SESSION["nguoidung"]["loai"] != 1) {
    header("Location: ../../dangnhap.php");
    exit();
}
require_once("../../model/database.php");
$db = DATABASE::connect();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý khách hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background-color: #f5f7fa; }
        .card { border: none; border-radius: 15px; overflow: hidden; }
        .table thead { background-color: #0d6efd; color: white; }
        .table tr:hover { background-color: #f0f4ff !important; }
        .edit-mode { background-color: #fff8c5 !important; }
        .badge-active { background-color: #28a745; }
        .badge-locked { background-color: #6c757d; }
    </style>
</head>
<body>

<div class="container-fluid py-4">
    <h2 class="mb-4 text-primary fw-bold">
        <i class="bi bi-people-fill"></i> Quản lý khách hàng
    </h2>

    <div class="card shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Email</th>
                            <th>Họ tên</th>
                            
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center" width="140">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $db->query("SELECT id, email, hoten, trangthai FROM nguoidung WHERE loai = 3 ORDER BY id DESC");
                        while ($kh = $stmt->fetch(PDO::FETCH_ASSOC)):
                        ?>
                        <tr data-id="<?= $kh['id'] ?>">
                            <td class="ps-4 fw-medium email"><?= htmlspecialchars($kh['email']) ?></td>
                            <td class="hoten fw-medium"><?= htmlspecialchars($kh['hoten']) ?></td>
                           
                            <td class="text-center">
                                <span class="badge <?= $kh['trangthai'] == 1 ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= $kh['trangthai'] == 1 ? 'Kích hoạt' : 'Bị khóa' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary btn-edit">
                                    <i class="bi bi-pencil-square"></i> Sửa tên
                                </button>

                                <div class="btn-group d-none">
                                    <button class="btn btn-sm btn-success btn-save">
                                        <i class="bi bi-check-lg"></i> Lưu
                                    </button>
                                    <button class="btn btn-sm btn-secondary btn-cancel">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-center mt-4 text-muted small">
        Tổng cộng: <?= $db->query("SELECT COUNT(*) FROM nguoidung WHERE loai = 3")->fetchColumn() ?> khách hàng
    </div>
</div>

<script>
// SỬA HỌ TÊN NGAY TRÊN BẢNG
document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', function () {
        const row = this.closest('tr');
        row.classList.add('edit-mode');

        const currentName = row.querySelector('.hoten').textContent.trim();

        // Thay tên bằng input
        row.querySelector('.hoten').innerHTML = `
            <input type="text" class="form-control form-control-sm" value="${currentName}" style="min-width:180px;">`;

        // Ẩn nút Sửa, hiện Lưu/Hủy
        this.classList.add('d-none');
        this.nextElementSibling.classList.remove('d-none');
    });
});

// LƯU THAY ĐỔI
document.querySelectorAll('.btn-save').forEach(btn => {
    btn.addEventListener('click', function () {
        const row = this.closest('tr');
        const id = row.dataset.id;
        const newName = row.querySelector('.hoten input').value.trim();

        if (newName === '') {
            alert('Tên không được để trống!');
            return;
        }

        fetch('update_khachhang.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id=${id}&hoten=${encodeURIComponent(newName)}`
        })
        .then(r => r.text())
        .then(result => {
            if (result.trim() === 'OK') {
                row.querySelector('.hoten').textContent = newName;
                row.classList.remove('edit-mode');
                row.querySelector('.btn-edit').classList.remove('d-none');
                this.parentElement.classList.add('d-none');
                alert('Cập nhật thành công!');
            } else {
                alert('Lỗi: ' + result);
            }
        });
    });
});

// HỦY
document.querySelectorAll('.btn-cancel').forEach(btn => {
    btn.addEventListener('click', () => location.reload());
});
</script>
<?php include("../inc/bottom.php"); ?>
</body>
</html>
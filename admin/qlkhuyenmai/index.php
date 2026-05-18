<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['nguoidung']) || ($_SESSION['nguoidung']['loai'] != 1 && $_SESSION['nguoidung']['loai'] != 2)) {
    header("Location: ../../index.php");
    exit;
}

require_once("../../model/database.php");
require_once("../../model/khuyenmai.php");

$kmModel = new KHUYENMAI();
$action = $_REQUEST['action'] ?? 'xem';

if ($action === 'xulythem' || $action === 'xulysua') {
    $data = array(
        'ma' => $_POST['ma'] ?? '',
        'ten' => $_POST['ten'] ?? '',
        'loai_giam' => $_POST['loai_giam'] ?? 'fixed',
        'giatri' => $_POST['giatri'] ?? 0,
        'giamtoida' => $_POST['giamtoida'] ?? 0,
        'donhangtoithieu' => $_POST['donhangtoithieu'] ?? 0,
        'soluong' => $_POST['soluong'] ?? 0,
        'ngaybatdau' => $_POST['ngaybatdau'] ?? null,
        'ngayketthuc' => $_POST['ngayketthuc'] ?? null,
        'trangthai' => $_POST['trangthai'] ?? 0
    );

    if ($action === 'xulythem') {
        $kmModel->them($data);
    } else {
        $kmModel->sua((int)$_POST['id'], $data);
    }
    header("Location: index.php");
    exit;
}

if ($action === 'xoa' && isset($_GET['id'])) {
    $kmModel->xoa((int)$_GET['id']);
    header("Location: index.php");
    exit;
}

$kmSua = ($action === 'sua' && isset($_GET['id'])) ? $kmModel->laytheoid((int)$_GET['id']) : null;
$dsKhuyenMai = $kmModel->laydanhsach();

include("../inc/top.php");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Chương trình khuyến mãi</h1>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0"><?php echo $kmSua ? 'Cập nhật mã giảm giá' : 'Thêm mã giảm giá'; ?></h5>
    </div>
    <div class="card-body">
        <form method="post" action="index.php" class="row g-3">
            <input type="hidden" name="action" value="<?php echo $kmSua ? 'xulysua' : 'xulythem'; ?>">
            <?php if ($kmSua): ?>
                <input type="hidden" name="id" value="<?php echo $kmSua['id']; ?>">
            <?php endif; ?>

            <div class="col-md-3">
                <label class="form-label">Mã</label>
                <input class="form-control text-uppercase" name="ma" value="<?php echo htmlspecialchars($kmSua['ma'] ?? ''); ?>" required>
            </div>
            <div class="col-md-5">
                <label class="form-label">Tên chương trình</label>
                <input class="form-control" name="ten" value="<?php echo htmlspecialchars($kmSua['ten'] ?? ''); ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Loại giảm</label>
                <select class="form-select" name="loai_giam">
                    <option value="fixed" <?php echo (($kmSua['loai_giam'] ?? '') === 'fixed') ? 'selected' : ''; ?>>Số tiền</option>
                    <option value="percent" <?php echo (($kmSua['loai_giam'] ?? '') === 'percent') ? 'selected' : ''; ?>>Phần trăm</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Giá trị</label>
                <input class="form-control" type="number" min="0" name="giatri" value="<?php echo $kmSua['giatri'] ?? 0; ?>" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Giảm tối đa</label>
                <input class="form-control" type="number" min="0" name="giamtoida" value="<?php echo $kmSua['giamtoida'] ?? 0; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Đơn tối thiểu</label>
                <input class="form-control" type="number" min="0" name="donhangtoithieu" value="<?php echo $kmSua['donhangtoithieu'] ?? 0; ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Số lượng</label>
                <input class="form-control" type="number" min="0" name="soluong" value="<?php echo $kmSua['soluong'] ?? 0; ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Bắt đầu</label>
                <input class="form-control" type="date" name="ngaybatdau" value="<?php echo $kmSua['ngaybatdau'] ?? ''; ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Kết thúc</label>
                <input class="form-control" type="date" name="ngayketthuc" value="<?php echo $kmSua['ngayketthuc'] ?? ''; ?>">
            </div>

            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="trangthai" id="trangthai" <?php echo (!$kmSua || (int)$kmSua['trangthai'] === 1) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="trangthai">Đang kích hoạt</label>
                </div>
            </div>

            <div class="col-12">
                <button class="btn btn-primary" type="submit"><?php echo $kmSua ? 'Lưu thay đổi' : 'Thêm mã'; ?></button>
                <?php if ($kmSua): ?>
                    <a class="btn btn-secondary" href="index.php">Hủy</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Danh sách mã giảm giá</h5>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Mã</th>
                    <th>Chương trình</th>
                    <th>Giảm</th>
                    <th>Điều kiện</th>
                    <th>Đã dùng</th>
                    <th>Thời gian</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dsKhuyenMai as $km): ?>
                    <tr>
                        <td><span class="badge bg-primary"><?php echo htmlspecialchars($km['ma']); ?></span></td>
                        <td><?php echo htmlspecialchars($km['ten']); ?></td>
                        <td>
                            <?php echo $km['loai_giam'] === 'percent' ? number_format($km['giatri']) . '%' : number_format($km['giatri']) . 'đ'; ?>
                            <?php if ((float)$km['giamtoida'] > 0): ?>
                                <div class="small text-muted">Tối đa <?php echo number_format($km['giamtoida']); ?>đ</div>
                            <?php endif; ?>
                        </td>
                        <td>Đơn từ <?php echo number_format($km['donhangtoithieu']); ?>đ</td>
                        <td><?php echo (int)$km['dadung']; ?> / <?php echo ((int)$km['soluong'] > 0) ? (int)$km['soluong'] : 'Không giới hạn'; ?></td>
                        <td><?php echo $km['ngaybatdau'] ?: '-'; ?> đến <?php echo $km['ngayketthuc'] ?: '-'; ?></td>
                        <td><?php echo (int)$km['trangthai'] === 1 ? '<span class="badge bg-success">Bật</span>' : '<span class="badge bg-secondary">Tắt</span>'; ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-warning" href="index.php?action=sua&id=<?php echo $km['id']; ?>">Sửa</a>
                            <a class="btn btn-sm btn-danger" href="index.php?action=xoa&id=<?php echo $km['id']; ?>" onclick="return confirm('Xóa mã này?')">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>

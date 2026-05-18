<?php
class KHUYENMAI {
    public function laydanhsach() {
        $db = DATABASE::connect();
        $cmd = $db->prepare("SELECT * FROM khuyenmai ORDER BY id DESC");
        $cmd->execute();
        return $cmd->fetchAll();
    }

    public function laytheoid($id) {
        $db = DATABASE::connect();
        $cmd = $db->prepare("SELECT * FROM khuyenmai WHERE id = :id");
        $cmd->bindValue(':id', $id, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetch();
    }

    public function laytheoma($ma) {
        $db = DATABASE::connect();
        $cmd = $db->prepare("SELECT * FROM khuyenmai WHERE ma = :ma");
        $cmd->bindValue(':ma', strtoupper(trim($ma)));
        $cmd->execute();
        return $cmd->fetch();
    }

    public function them($data) {
        $db = DATABASE::connect();
        $sql = "INSERT INTO khuyenmai(ma, ten, loai_giam, giatri, giamtoida, donhangtoithieu, soluong, dadung, ngaybatdau, ngayketthuc, trangthai)
                VALUES(:ma, :ten, :loai_giam, :giatri, :giamtoida, :donhangtoithieu, :soluong, 0, :ngaybatdau, :ngayketthuc, :trangthai)";
        $cmd = $db->prepare($sql);
        $this->bindData($cmd, $data);
        return $cmd->execute();
    }

    public function sua($id, $data) {
        $db = DATABASE::connect();
        $sql = "UPDATE khuyenmai SET ma=:ma, ten=:ten, loai_giam=:loai_giam, giatri=:giatri,
                    giamtoida=:giamtoida, donhangtoithieu=:donhangtoithieu, soluong=:soluong,
                    ngaybatdau=:ngaybatdau, ngayketthuc=:ngayketthuc, trangthai=:trangthai
                WHERE id=:id";
        $cmd = $db->prepare($sql);
        $this->bindData($cmd, $data);
        $cmd->bindValue(':id', $id, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function xoa($id) {
        $db = DATABASE::connect();
        $cmd = $db->prepare("DELETE FROM khuyenmai WHERE id = :id");
        $cmd->bindValue(':id', $id, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function tinhgiamgia($km, $tong) {
        if (!$this->hople($km, $tong)) {
            return 0;
        }

        if ($km['loai_giam'] === 'percent') {
            $giam = $tong * ((float)$km['giatri'] / 100);
            if ((float)$km['giamtoida'] > 0) {
                $giam = min($giam, (float)$km['giamtoida']);
            }
            return min($tong, round($giam));
        }

        return min($tong, (float)$km['giatri']);
    }

    public function hople($km, $tong) {
        return $this->lydokhonghople($km, $tong) === null;
    }

    public function lydokhonghople($km, $tong) {
        if (!$km || (int)$km['trangthai'] !== 1) {
            return 'Mã không tồn tại hoặc chưa kích hoạt.';
        }
        if ((float)$tong < (float)$km['donhangtoithieu']) {
            return 'Đơn hàng chưa đạt giá trị tối thiểu ' . number_format((float)$km['donhangtoithieu']) . 'đ.';
        }
        if ((int)$km['soluong'] > 0 && (int)$km['dadung'] >= (int)$km['soluong']) {
            return 'Mã đã hết số lượt sử dụng.';
        }

        $today = date('Y-m-d');
        $ngayBatDau = !empty($km['ngaybatdau']) ? substr((string)$km['ngaybatdau'], 0, 10) : null;
        $ngayKetThuc = !empty($km['ngayketthuc']) ? substr((string)$km['ngayketthuc'], 0, 10) : null;
        if ($ngayBatDau && $today < $ngayBatDau) {
            return 'Mã sẽ có hiệu lực từ ngày ' . $ngayBatDau . '.';
        }
        if ($ngayKetThuc && $today > $ngayKetThuc) {
            return 'Mã đã hết hạn từ ngày ' . $ngayKetThuc . '.';
        }
        return null;
    }

    private function bindData($cmd, $data) {
        $cmd->bindValue(':ma', strtoupper(trim($data['ma'])));
        $cmd->bindValue(':ten', trim($data['ten']));
        $cmd->bindValue(':loai_giam', $data['loai_giam']);
        $cmd->bindValue(':giatri', max(0, (float)$data['giatri']));
        $cmd->bindValue(':giamtoida', max(0, (float)$data['giamtoida']));
        $cmd->bindValue(':donhangtoithieu', max(0, (float)$data['donhangtoithieu']));
        $cmd->bindValue(':soluong', max(0, (int)$data['soluong']), PDO::PARAM_INT);
        $cmd->bindValue(':ngaybatdau', $data['ngaybatdau'] ?: null);
        $cmd->bindValue(':ngayketthuc', $data['ngayketthuc'] ?: null);
        $cmd->bindValue(':trangthai', isset($data['trangthai']) ? 1 : 0, PDO::PARAM_INT);
    }
}
?>

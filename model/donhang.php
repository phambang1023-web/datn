<?php
class DONHANG {
    public function dathangvatrukho($nguoidung_id, $diachi_id, $tongtien, $ghichu, $phuongthucthanhtoan, $giohang, $khuyenmai_id = null, $tiengiam = 0, $tongtruocgiam = 0) {
        $db = DATABASE::connect();
        try {
            $db->beginTransaction();

            if ($khuyenmai_id) {
                $cmdKhoaKm = $db->prepare("SELECT id, soluong, dadung, trangthai FROM khuyenmai WHERE id = :id FOR UPDATE");
                $cmdKhoaKm->bindValue(':id', $khuyenmai_id, PDO::PARAM_INT);
                $cmdKhoaKm->execute();
                $km = $cmdKhoaKm->fetch();
                $cmdKhoaKm->closeCursor();
                if (!$km || (int)$km['trangthai'] !== 1 || ((int)$km['soluong'] > 0 && (int)$km['dadung'] >= (int)$km['soluong'])) {
                    throw new Exception("Ma khuyen mai khong con kha dung.");
                }
            }

            $sqlDonHang = "INSERT INTO donhang(nguoidung_id, diachi_id, tongtien, tongtruocgiam, tiengiam, khuyenmai_id, ghichu, ngay, trangthai, phuongthucthanhtoan) 
                    VALUES(:nguoidung_id, :diachi_id, :tongtien, :tongtruocgiam, :tiengiam, :khuyenmai_id, :ghichu, NOW(), 1, :phuongthucthanhtoan)";
            $cmdDonHang = $db->prepare($sqlDonHang);
            $cmdDonHang->bindValue(':nguoidung_id', $nguoidung_id);
            $cmdDonHang->bindValue(':diachi_id', $diachi_id);
            $cmdDonHang->bindValue(':tongtien', $tongtien);
            $cmdDonHang->bindValue(':tongtruocgiam', $tongtruocgiam);
            $cmdDonHang->bindValue(':tiengiam', $tiengiam);
            $cmdDonHang->bindValue(':khuyenmai_id', $khuyenmai_id);
            $cmdDonHang->bindValue(':ghichu', $ghichu);
            $cmdDonHang->bindValue(':phuongthucthanhtoan', $phuongthucthanhtoan);
            $cmdDonHang->execute();
            $donhang_id = $db->lastInsertId();

            $cmdKhoaKho = $db->prepare("SELECT id, tenmathang, soluongton FROM mathang WHERE id = :id FOR UPDATE");
            $cmdChiTiet = $db->prepare("INSERT INTO donhangct(donhang_id, mathang_id, dongia, soluong, thanhtien) 
                    VALUES(:donhang_id, :mathang_id, :dongia, :soluong, :thanhtien)");
            $cmdTruKho = $db->prepare("UPDATE mathang 
                    SET soluongton = soluongton - :soluong 
                    WHERE id = :id AND soluongton >= :soluong");

            foreach ($giohang as $id_sp => $sp) {
                $soluong = (int)$sp['soluong'];
                if ($soluong <= 0) {
                    throw new Exception("So luong san pham khong hop le.");
                }

                $cmdKhoaKho->bindValue(':id', $id_sp, PDO::PARAM_INT);
                $cmdKhoaKho->execute();
                $mathang = $cmdKhoaKho->fetch();
                $cmdKhoaKho->closeCursor();

                if (!$mathang) {
                    throw new Exception("San pham khong ton tai.");
                }
                if ((int)$mathang['soluongton'] < $soluong) {
                    throw new Exception($mathang['tenmathang'] . " chi con " . $mathang['soluongton'] . " san pham.");
                }

                $cmdChiTiet->bindValue(':donhang_id', $donhang_id);
                $cmdChiTiet->bindValue(':mathang_id', $id_sp);
                $cmdChiTiet->bindValue(':dongia', $sp['giaban']);
                $cmdChiTiet->bindValue(':soluong', $soluong);
                $cmdChiTiet->bindValue(':thanhtien', $sp['giaban'] * $soluong);
                $cmdChiTiet->execute();

                $cmdTruKho->bindValue(':soluong', $soluong, PDO::PARAM_INT);
                $cmdTruKho->bindValue(':id', $id_sp, PDO::PARAM_INT);
                $cmdTruKho->execute();
                if ($cmdTruKho->rowCount() !== 1) {
                    throw new Exception($mathang['tenmathang'] . " khong du ton kho.");
                }
            }

            if ($khuyenmai_id) {
                $cmdDungKm = $db->prepare("UPDATE khuyenmai SET dadung = dadung + 1 WHERE id = :id");
                $cmdDungKm->bindValue(':id', $khuyenmai_id, PDO::PARAM_INT);
                $cmdDungKm->execute();
            }

            $db->commit();
            return $donhang_id;
        } catch(Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }
    
    // Thêm đơn hàng mới (Có thêm phuongthucthanhtoan)
    public function themdonhang($nguoidung_id, $diachi_id, $tongtien, $ghichu, $phuongthucthanhtoan = 1) {
        $db = DATABASE::connect();
        try {
            $sql = "INSERT INTO donhang(nguoidung_id, diachi_id, tongtien, ghichu, ngay, trangthai, phuongthucthanhtoan) 
                    VALUES(:nguoidung_id, :diachi_id, :tongtien, :ghichu, NOW(), 1, :phuongthucthanhtoan)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':nguoidung_id', $nguoidung_id);
            $cmd->bindValue(':diachi_id', $diachi_id);
            $cmd->bindValue(':tongtien', $tongtien);
            $cmd->bindValue(':ghichu', $ghichu);
            $cmd->bindValue(':phuongthucthanhtoan', $phuongthucthanhtoan);
            $cmd->execute();
            return $db->lastInsertId();
        } catch(PDOException $e) {
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    // Thêm chi tiết đơn hàng
    public function themchitietdonhang($donhang_id, $mathang_id, $dongia, $soluong, $thanhtien) {
        $db = DATABASE::connect();
        try {
            $sql = "INSERT INTO donhangct(donhang_id, mathang_id, dongia, soluong, thanhtien) 
                    VALUES(:donhang_id, :mathang_id, :dongia, :soluong, :thanhtien)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':donhang_id', $donhang_id);
            $cmd->bindValue(':mathang_id', $mathang_id);
            $cmd->bindValue(':dongia', $dongia);
            $cmd->bindValue(':soluong', $soluong);
            $cmd->bindValue(':thanhtien', $thanhtien);
            $cmd->execute();
        } catch(PDOException $e) {
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    // Lấy tất cả đơn hàng
    public function laydanhsachdonhang(){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT d.*, n.hoten 
                    FROM donhang d 
                    LEFT JOIN nguoidung n ON d.nguoidung_id = n.id 
                    ORDER BY d.id DESC";
            $cmd = $db->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    // Lấy thông tin một đơn hàng theo ID
    public function laydonhangtheoid($id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT d.*, n.hoten, n.email, n.sodienthoai, km.ma AS makhuyenmai, km.ten AS tenkhuyenmai
                    FROM donhang d 
                    JOIN nguoidung n ON d.nguoidung_id = n.id 
                    LEFT JOIN khuyenmai km ON d.khuyenmai_id = km.id
                    WHERE d.id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            return $cmd->fetch();
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
    
    // Lấy chi tiết sản phẩm trong đơn hàng
    public function laychitietdonhang($donhang_id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT ct.*, m.tenmathang, m.hinhanh 
                    FROM donhangct ct 
                    JOIN mathang m ON ct.mathang_id = m.id 
                    WHERE ct.donhang_id = :donhang_id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":donhang_id", $donhang_id);
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    // Cập nhật trạng thái đơn hàng
       // Cập nhật trạng thái đơn hàng + TỰ ĐỘNG TĂNG LƯỢT MUA KHI ĐÃ GIAO
    public function capnhattrangthai($id, $trangthai){
        $db = DATABASE::connect();
        try{
            // 1. Cập nhật trạng thái đơn hàng trước
            $sql = "UPDATE donhang SET trangthai = :trangthai WHERE id = :id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":id", $id);
            $cmd->bindValue(":trangthai", $trangthai);
            $cmd->execute();

            // 2. Nếu trạng thái là "Đã giao" (giá trị 3) → tăng lượt mua cho từng sản phẩm
            if($trangthai == 3){
                $sql_ct = "SELECT mathang_id, soluong FROM donhangct WHERE donhang_id = :donhang_id";
                $cmd_ct = $db->prepare($sql_ct);
                $cmd_ct->bindValue(":donhang_id", $id);
                $cmd_ct->execute();
                $chitiet = $cmd_ct->fetchAll();

                foreach($chitiet as $ct){
                    $mathang_id = $ct['mathang_id'];
                    $soluong = $ct['soluong'];

                    // Cộng đúng số lượng đã bán vào cột luotmua
                    $sql_update = "UPDATE mathang SET luotmua = luotmua + :soluong WHERE id = :mathang_id";
                    $cmd_up = $db->prepare($sql_update);
                    $cmd_up->bindValue(":soluong", $soluong);
                    $cmd_up->bindValue(":mathang_id", $mathang_id);
                    $cmd_up->execute();
                }
            }

            return true;
        }
        catch(PDOException $e){
            echo "<p class='text-danger'>Lỗi cập nhật trạng thái: " . $e->getMessage() . "</p>";
            return false;
        }
    }

    // Lấy danh sách đơn hàng của một người dùng cụ thể
    public function laydonhangcuanguoidung($nguoidung_id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT * FROM donhang WHERE nguoidung_id = :nguoidung_id ORDER BY id DESC";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":nguoidung_id", $nguoidung_id);
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
    
    // Hàm hỗ trợ: Lấy text trạng thái
    public function laytexttrangthai($trangthai){
        switch($trangthai){
            case 1: return "Mới đặt";
            case 2: return "Đang xử lý";
            case 3: return "Đã giao";
            case 4: return "Đã hủy";
            default: return "Không xác định";
        }
    }

    // Hàm hỗ trợ: Lấy class badge cho trạng thái
    public function layclassbadge($trangthai){
        switch($trangthai){
            case 1: return "bg-secondary";
            case 2: return "bg-info";
            case 3: return "bg-success";
            case 4: return "bg-danger";
            default: return "bg-secondary";
        }
    }

    // Hàm hỗ trợ: Lấy text phương thức thanh toán
    public function laytextphuongthuc($phuongthuc){
        switch($phuongthuc){
            case 1: return "COD (Thanh toán khi nhận hàng)";
            case 2: return "Chuyển khoản ngân hàng";
            case 3: return "Ví điện tử (MoMo, ZaloPay...)";
            default: return "Chưa xác định";
        }
    }

    // Hàm hỗ trợ: Lấy icon phương thức thanh toán
    public function layiconphuongthuc($phuongthuc){
        switch($phuongthuc){
            case 1: return "bi-cash-coin";
            case 2: return "bi-bank";
            case 3: return "bi-wallet2";
            default: return "bi-question-circle";
        }
    }
}
?>

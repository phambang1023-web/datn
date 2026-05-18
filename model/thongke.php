<?php
class THONGKE {
    
    // Thống kê doanh thu theo ngày (trong tháng hiện tại hoặc tháng được chọn)
    public function doanhthutheongay($thang, $nam){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT DATE(ngay) as ngay, SUM(tongtien) as tongdoanhthu 
                    FROM donhang 
                    WHERE MONTH(ngay) = :thang AND YEAR(ngay) = :nam AND trangthai = 3 
                    GROUP BY DATE(ngay)";
            // Lưu ý: Chỉ tính các đơn hàng có trangthai = 3 (Đã giao hàng)
            
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":thang", $thang);
            $cmd->bindValue(":nam", $nam);
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            return null;
        }
    }

    // Thống kê tổng doanh thu theo tháng trong năm
    public function doanhthutheothang($nam){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT MONTH(ngay) as thang, SUM(tongtien) as tongdoanhthu 
                    FROM donhang 
                    WHERE YEAR(ngay) = :nam AND trangthai = 3 
                    GROUP BY MONTH(ngay)";
            
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":nam", $nam);
            $cmd->execute();
            return $cmd->fetchAll();
        }
        catch(PDOException $e){
            return null;
        }
    }
    
    // Đếm số lượng đơn hàng mới (chưa xử lý)
    public function demdonhangmoi(){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT COUNT(*) as soluong FROM donhang WHERE trangthai = 1";
            $cmd = $db->prepare($sql);
            $cmd->execute();
            $result = $cmd->fetch();
            return $result['soluong'];
        }
        catch(PDOException $e){
            return 0;
        }
    }
}
?>
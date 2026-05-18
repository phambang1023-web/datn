<?php
if (!isset($_SESSION['giohang'])) {
    $_SESSION['giohang'] = array();
}

function themhangvaogio($id, $soluong) {
    $mh_db = new MATHANG();
    $mh = $mh_db->laymathangtheoid($id);
    if (!$mh) {
        return false;
    }

    $soluong = max(1, (int)$soluong);
    $soluongton = max(0, (int)$mh['soluongton']);
    if ($soluongton <= 0) {
        return false;
    }

    $soluonghientai = isset($_SESSION['giohang'][$id]) ? (int)$_SESSION['giohang'][$id] : 0;
    $_SESSION['giohang'][$id] = min($soluonghientai + $soluong, $soluongton);
    return true;
}

function capnhatsoluong($id, $soluong) {
    if (!isset($_SESSION['giohang'][$id])) {
        return false;
    }

    $mh_db = new MATHANG();
    $mh = $mh_db->laymathangtheoid($id);
    if (!$mh || (int)$mh['soluongton'] <= 0) {
        unset($_SESSION['giohang'][$id]);
        return false;
    }

    $_SESSION['giohang'][$id] = min(max(1, (int)$soluong), (int)$mh['soluongton']);
    return true;
}

function xoamotmathang($id) {
    if (isset($_SESSION['giohang'][$id])) {
        unset($_SESSION['giohang'][$id]);
    }
}

function laygiohang() {
    $items = array();
    $mh_db = new MATHANG();

    foreach ($_SESSION['giohang'] as $id => $soluong) {
        $m = $mh_db->laymathangtheoid($id);
        if (!$m) {
            unset($_SESSION['giohang'][$id]);
            continue;
        }

        $soluongton = max(0, (int)$m['soluongton']);
        $soluonggio = min(max(1, (int)$soluong), $soluongton);
        if ($soluonggio <= 0) {
            unset($_SESSION['giohang'][$id]);
            continue;
        }

        $_SESSION['giohang'][$id] = $soluonggio;
        $dongia = $m['giaban'];

        $items[$id]['tenmathang'] = $m['tenmathang'];
        $items[$id]['hinhanh'] = $m['hinhanh'];
        $items[$id]['giaban'] = $dongia;
        $items[$id]['soluong'] = $soluonggio;
        $items[$id]['soluongton'] = $soluongton;
        $items[$id]['thanhtien'] = round($dongia * $soluonggio, 2);
    }

    return $items;
}

function kiemtragiohangtontai() {
    $loi = array();
    $giohang = laygiohang();

    foreach ($giohang as $item) {
        if ($item['soluongton'] <= 0) {
            $loi[] = $item['tenmathang'] . " da het hang";
        } elseif ($item['soluong'] > $item['soluongton']) {
            $loi[] = $item['tenmathang'] . " chi con " . $item['soluongton'] . " san pham";
        }
    }

    return $loi;
}

function demhangtronggio() {
    return count($_SESSION['giohang']);
}

function demsoluongtronggio() {
    $tongsl = 0;
    $giohang = laygiohang();
    foreach ($giohang as $item) {
        $tongsl += $item['soluong'];
    }
    return $tongsl;
}

function tinhtiengiohang() {
    $tong = 0;
    $giohang = laygiohang();
    foreach ($giohang as $mh) {
        $tong += $mh['giaban'] * $mh['soluong'];
    }
    return $tong;
}

function xoagiohang() {
    $_SESSION['giohang'] = array();
}

?>

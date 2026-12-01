<?php

// Khai báo hàm học lực có tham số
function hocLuc($diem)
{
    switch (true) {

        case ($diem >= 8):
            return "Học sinh giỏi";

        case ($diem >= 6.5):
            return "Học sinh khá";

        case ($diem >= 5):
            return "Học sinh trung bình";

        default:
            return "Học sinh yếu";
    }
}

// Lấy dữ liệu từ form
$hk1 = isset($_POST['hk1']) ? $_POST['hk1'] : "";
$hk2 = isset($_POST['hk2']) ? $_POST['hk2'] : "";

if (is_numeric($hk1) && is_numeric($hk2) && $hk1 >= 0 && $hk1 <= 10 && $hk2 >= 0 && $hk2 <= 10) {

    // Tính điểm trung bình cả năm (HK1 hệ số 3, HK2 hệ số 4)
    $dtb = ($hk1 * 3 + $hk2 * 4) / 7;

    $kq = array("dtb" => $dtb, "ketqua" => hocLuc($dtb));
} else {
    $kq = array("dtb" => "", "ketqua" => "Vui lòng nhập điểm hợp lệ (0 - 10)!");
}

// Trả kết quả về cho trang HTML
echo json_encode($kq);

?>
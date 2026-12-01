
<?php
$chieuDai = "";
$chieuRong = "";
$dienTich = "";
$xepLoai = "";

if (isset($_POST['tinh'])) {

    $chieuDai = $_POST['chieu_dai'];
    $chieuRong = $_POST['chieu_rong'];

    // Tinh dien tich
    $dienTich = $chieuDai * $chieuRong;

    // Xep loai bang switch case
    switch (true) {
        case ($dienTich >= 90):
            $xepLoai = "Xuất sắc";
            break;

        case ($dienTich >= 80):
            $xepLoai = "Giỏi";
            break;

        case ($dienTich >= 70):
            $xepLoai = "Khá";
            break;

        case ($dienTich >= 60):
            $xepLoai = "Trung bình";
            break;

        default:
            $xepLoai = "Yếu";
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Diện tích hình chữ nhật</title>
</head>
<body>

    <h2>DIỆN TÍCH HÌNH CHỮ NHẬT</h2>

    <form action="" method="POST">

        <label>Chiều dài:</label><br>
        <input type="number" step="any" name="chieu_dai"
        value="<?php echo $chieuDai; ?>" required>

        <br><br>

        <label>Chiều rộng:</label><br>
        <input type="number" step="any" name="chieu_rong"
        value="<?php echo $chieuRong; ?>" required>

        <br><br>

        <label>Diện tích:</label><br>
        <input type="text" value="<?php echo $dienTich; ?>" readonly>

        <br><br>

        <label>Xếp loại:</label><br>
        <input type="text" value="<?php echo $xepLoai; ?>" readonly>

        <br><br>

        <input type="submit" name="tinh" value="Tính">

    </form>

</body>
</html>

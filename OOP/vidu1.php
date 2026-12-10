<?php
class xe {
    public $mau;
    public $tocdo;
    function chay() {
        return "Xe chạy với".$this ->tocdo;
    }
}
$xe1 = new xe();
$xe1 -> mau = "Đỏ";
$xe1 -> tocdo = "60 km/h";
echo $xe1 -> chay();
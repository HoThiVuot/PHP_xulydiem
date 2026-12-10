
<?php
class Student {
    public $name;
    public $age;
    // Hàm khởi tạo
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
        echo "Đối tượng sinh viên '$this->name' đã được tạo thành công!<br>";
    }
    // Phương thức
    public function showInfo(): void {
        echo "Tên: " . $this->name . "<br>";
        echo "Tuổi: " . $this->age . "<br>";
    }
}

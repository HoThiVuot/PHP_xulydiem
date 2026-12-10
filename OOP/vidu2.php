<?php
class student
{
    public function __construct(
        public $id,
        public $name,
        public $age
    ) {
        if ($age < 0) {
            throw new InvalidArgumentException("age invalid");
        }
    }
}

$student = new student("sv01", "Lan", 20);
echo "Bạn này có mã sv là: " . $student->id . " và có tên là: " . $student->name . " và có tuổi là: " . $student->age;
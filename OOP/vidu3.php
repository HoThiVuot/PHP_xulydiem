<?php
class BankAccount {
    private float $balance = 0;
    // Phương thức nạp tiền
    public function deposit(float $amount): void {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Amount invalid');
        }
        // Cách 1
        // $this->balance += $amount;

        // Cách 2
        $this->balance = $this->balance + $amount;
    }
    // Phương thức lấy số dư
    public function getBalance(): float {
        return $this->balance;
    }
}
// Tạo đối tượng
$naptien = new BankAccount();
// Nạp 50.000
$naptien->deposit(50000);
// In số dư
echo "Số dư tài khoản: " . $naptien->getBalance() . " VNĐ";
?>
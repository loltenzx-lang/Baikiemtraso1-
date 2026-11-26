Câu 1: Kết quả đoạn mã Fibonacci là 5

Câu 2: b)20

Trắc nghiệm:

Câu 3: d
câu 4: a
câu 5: a

Thực hành:

câu 1:

<?php
/**
 * Kiểm tra số nguyên dương $n có phải số nguyên tố hay không.
 */
function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }
    // Chỉ cần kiểm tra đến căn bậc hai của n
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }
    return true;
}

echo "Các số nguyên tố từ 1 đến 100:<br>";

$primes = [];
for ($i = 1; $i <= 100; $i++) {
    if (isPrime($i)) {
        $primes[] = $i;
    }
}

echo implode(", ", $primes);
echo "<br>Tổng cộng: " . count($primes) . " số";
?>

kết quả:

Các số nguyên tố từ 1 đến 100:<br>2, 3, 5, 7, 11, 13, 17, 19, 23, 29, 31, 37, 41, 43, 47, 53, 59, 61, 67, 71, 73, 79, 83, 89, 97<br>Tổng cộng: 25 số

Câu 2:

- Tạo cơ sở dữ liệu và bảng :

CREATE DATABASE IF NOT EXISTS shop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE shop_db;

CREATE TABLE IF NOT EXISTS products (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(255)   NOT NULL,
    price    DECIMAL(15, 2) NOT NULL,
    quantity INT            NOT NULL DEFAULT 0
);

INSERT INTO products (name, price, quantity) VALUES
('Laptop Dell',     15000000, 5),
('Chuột Logitech',    300000, 20),
('Bàn phím cơ',       850000, 10),
('Màn hình LG 24"',  3200000, 7);

- Kết nối database :

<?php
$host = "localhost";
$db   = "shop_db";
$user = "root";
$pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Kết nối thất bại: " . $e->getMessage());
}
?>

- Hiển thị sản phẩm và tính tổng giá trị:

<?php
require_once "db.php";

/**
 * Tính tổng giá trị của tất cả sản phẩm (price * quantity).
 */
function calculateTotalValue(array $products): float
{
    $total = 0;
    foreach ($products as $p) {
        $total += $p["price"] * $p["quantity"];
    }
    return $total;
}

// Lấy toàn bộ sản phẩm
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <style>
        table { border-collapse: collapse; width: 70%; margin: 20px auto; }
        th, td { border: 1px solid #333; padding: 8px 12px; text-align: center; }
        th { background: #0d6efd; color: #fff; }
        h2, p { text-align: center; }
    </style>
</head>
<body>
    <h2>Danh sách sản phẩm</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Giá (VNĐ)</th>
            <th>Số lượng</th>
            <th>Thành tiền (VNĐ)</th>
        </tr>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= $p["id"] ?></td>
            <td><?= htmlspecialchars($p["name"]) ?></td>
            <td><?= number_format($p["price"], 0, ",", ".") ?></td>
            <td><?= $p["quantity"] ?></td>
            <td><?= number_format($p["price"] * $p["quantity"], 0, ",", ".") ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><strong>Tổng giá trị tất cả sản phẩm:
        <?= number_format(calculateTotalValue($products), 0, ",", ".") ?> VNĐ
    </strong></p>
</body>
</html>



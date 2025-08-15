<?php
// Số dòng trên mỗi trang
$rowsPerPage = 10;

// Trang hiện tại (mặc định là 1 nếu không có tham số)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page); // Đảm bảo trang không nhỏ hơn 1

// Tính vị trí bắt đầu
$start = ($page - 1) * $rowsPerPage;

// Tổng số dòng
$totalRows = 100;
$totalPages = ceil($totalRows / $rowsPerPage);

echo "<table border='1' style='border-collapse: collapse; width: 50%; margin: 20px auto;'>";
echo "<tr><th>STT</th><th>Tên sách</th><th>Nội dung</th></tr>";

// Hiển thị 10 dòng theo trang
for ($i = $start; $i < $start + $rowsPerPage && $i < $totalRows; $i++) {
    $rowNumber = $i + 1;
    echo "<tr>";
    echo "<td>$rowNumber</td>";
    echo "<td>Tensach$rowNumber</td>";
    echo "<td>Noidung$rowNumber</td>";
    echo "</tr>";
}

echo "</table>";

// Hiển thị nút phân trang
echo "<div style='text-align: center; margin: 20px;'>";
if ($page > 1) {
    echo "<a href='?page=" . ($page - 1) . "' style='padding: 10px; background: #a8c0ff; color: white; text-decoration: none; border-radius: 5px;'>Previous</a> ";
}
for ($i = 1; $i <= $totalPages; $i++) {
    $active = ($i == $page) ? "background: #ffcad4;" : "background: #b9e4c9;";
    echo "<a href='?page=$i' style='padding: 10px; $active color: white; text-decoration: none; border-radius: 5px; margin: 0 5px;'>$i</a> ";
}
if ($page < $totalPages) {
    echo "<a href='?page=" . ($page + 1) . "' style='padding: 10px; background: #a8c0ff; color: white; text-decoration: none; border-radius: 5px;'>Next</a>";
}
echo "</div>";
?>

<style>
body {
    font-family: Arial, sans-serif;
}
.home-link {
    text-align: center; /* Center the button */
    margin: 20px 0; /* Add some vertical spacing */
}
.home-link a {
    display: inline-block;
    background: #0b0000ff; /* Consider using a more readable color, e.g., #0000ff for blue */
    color: #fff;
    padding: 8px 16px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 16px;
}
</style>

<body>
<div class="home-link">
    <a href="tuan1.php">⬅️ Quay về trang chủ</a>
</div>
</body>
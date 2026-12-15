<?php
include 'config.php';

// 20 base product - hech firtat 400 banvatil
$base = [
    ['Hapus Amba', 450, 1, 'Amba'],
    ['Kaju', 400, 3, 'Kaju'],
    ['Kokam Syrup', 180, 3, 'Kokam'],
    ['Kolhapuri Jaggery', 120, 2, 'Gul'],
    ['Amba Poli', 99, 3, 'AmbaPoli'],
    ['Ratnagiri Cashew', 550, 3, 'Kaju'],
    ['Solkadhi Masala', 85, 2, 'Masala'],
    ['Kokam Agal', 150, 3, 'Kokam'],
    ['Mango Pulp', 250, 1, 'Amba'],
    ['Dried Kokam', 220, 3, 'Kokam'],
    ['Jackfruit Chips', 180, 1, 'Chips'],
    ['Banana Chips', 120, 2, 'Chips'],
    ['Kolhapuri Chappal', 599, 2, 'Chappal'],
    ['Malvani Masala', 200, 2, 'Masala'],
    ['Amba Pickle', 160, 1, 'Pickle'],
    ['Kaju Katli', 350, 3, 'Kaju'],
    ['Kokam Candy', 90, 3, 'Kokam'],
    ['Hapus Amba Juice', 130, 1, 'Amba'],
    ['Turmeric Powder', 140, 2, 'Halad'],
    ['Kokam Butter', 300, 3, 'Kokam'],
];

$count = 0;
for($i=1; $i<=400; $i++){
    $b = $base[($i-1) % 20]; // 20 product firtat
    $name = $b[0] . " - Pack " . $i;
    $price = $b[1] + ($i % 50); // kimmat thodi vegli
    $stock = 10 + ($i % 40);
    $cat = $b[2];
    $img = "https://via.placeholder.com/200?text=" . urlencode($b[3]);

    $conn->query("INSERT INTO products (category_id, name, price, stock, image) VALUES ($cat, '$name', $price, $stock, '$img')");
    $count++;
}
echo "<h2>Zala! $count Products Add Zale!</h2>";
echo "<a href='index.php'>Home var ja</a>";
?>
<?php
include 'config.php';

$products = [];

// 50 MASALE
$masale = ['Everest Chicken Masala','Everest Garam Masala','MDH Chana Masala','MDH Kitchen King','Catch Turmeric Powder','Catch Red Chilli','Tata Sampann Turmeric','Suhana Misal Masala','Suhana Kolhapuri Masala','Bedekar Goda Masala','K-Pra Malvani Masala','Ram Bandhu Misal Masala','Aachi Chicken Masala','Eastern Garam Masala','Priya Sambar Powder','MTR Rasam Powder','MTR Puliyogare','Everest Pav Bhaji Masala','Everest Chole Masala','MDH Pav Bhaji','MDH Rajmah Masala','MDH Shahi Paneer','Catch Jeera Powder','Catch Dhania Powder','Everest Tikhalal Chilli','Suhana Biryani Masala','Suhana Chicken Sukka','Bedekar Kala Masala','K-Pra Kanda Lasun','Ram Bandhu Goda Masala','Tata Sampann Chilli','Aachi Garam Masala','Eastern Chicken Masala','Priya Chicken 65','MTR Bisibele Bath','Everest Fish Curry','MDH Fish Curry','Catch Garam Masala','Suhana Mutton Masala','Bedekar Malvani','K-Pra Garam Masala','Ram Bandhu Kala Masala','Everest Shahi Paneer','MDH Dal Makhani','Catch Chatpata','Suhana Panipuri Masala','Priya Mutton Masala','MTR Sambar','Everest Tea Masala','MDH Meat Masala'];
foreach($masale as $n) $products[] = [$n, rand(45,250), 2];

// 20 COLGATE / TOOTHPASTE
$colgate = ['Colgate Total 200g','Colgate MaxFresh 150g','Colgate Strong Teeth 200g','Colgate Sensitive 100g','Colgate Charcoal 120g','Colgate Vedshakti 200g','Pepsodent Germi Check 200g','Pepsodent 2in1 150g','Closeup Ever Fresh 150g','Closeup Red Hot 150g','Dabur Red Paste 200g','Dabur Meswak 200g','Patanjali Dant Kanti 200g','Patanjali Dant Kanti Junior 100g','Sensodyne Repair 100g','Sensodyne Rapid 100g','Oral-B Pro Health 150g','Colgate Kids Bubble 80g','Colgate Cibaca 175g','Pepsodent Clove 200g'];
foreach($colgate as $n) $products[] = [$n, rand(55,180), 2];

// 20 LONACHE
$lonche = ['Priya Mango Pickle','Priya Lime Pickle','Bedekar Mango Pickle','Bedekar Lime Pickle','Mother Recipe Mango','Mother Recipe Mixed','Pravin Mango Pickle','Pravin Lime Pickle','Pravin Garlic Pickle','Tops Mango Pickle','Nilon Mango Pickle','Nilon Lime Pickle','Bedekar Chilli Pickle','Priya Garlic Pickle','Mother Recipe Chilli','Pravin Chilli Pickle','Bedekar Mixed Pickle','Priya Gongura Pickle','Mother Recipe Garlic','Tops Lime Pickle'];
foreach($lonche as $n) $products[] = [$n, rand(80,220), 2];

// 20 SHAMPOO
$shampoo = ['Head & Shoulders Smooth 650ml','Head & Shoulders Cool Menthol 650ml','Dove Intense Repair 650ml','Dove Hair Fall 650ml','Pantene Pro-V 650ml','Tresemme Keratin 650ml','Loreal Total Repair 650ml','Sunsilk Black Shine 650ml','Clinic Plus Strong 650ml','Nyle Naturals Amla 800ml','Himalaya Protein 400ml','Patanjali Kesh Kanti 650ml','Biotique Bio Kelp 400ml','Mamaearth Onion 400ml','Wow Apple Cider 300ml','Dove Dryness Care 650ml','Pantene Silky 650ml','Tresemme Smooth 650ml','Head & Shoulders Apple 650ml','Sunsilk Lusciously Thick 650ml'];
foreach($shampoo as $n) $products[] = [$n, rand(150,450), 2];

// 30 SABAN
$saban = ['Lux Rose 100g','Lux Jasmine 100g','Lux Sandal 100g','Lifebuoy Total 100g','Lifebuoy Lemon 100g','Dettol Original 100g','Dettol Cool 100g','Dove Cream Beauty 100g','Dove Pink 100g','Pears Pure 100g','Pears Oil Clear 100g','Santoor Sandal 100g','Santoor Orange 100g','Hamam Neem 100g','Mysore Sandal 100g','Mysore Sandal Gold 100g','Godrej No1 Rose 100g','Godrej No1 Sandal 100g','Medimix Ayurvedic 100g','Medimix Sandal 100g','Nivea Creme Soft 100g','Vivel Rose 100g','Fiama Gel Bar 100g','Fiama Peach 100g','Cinthol Original 100g','Cinthol Lime 100g','Chandrika Ayurvedic 100g','Patanjali Aloevera 75g','Savlon Moisture 100g','Dettol Skin Care 100g'];
foreach($saban as $n) $products[] = [$n, rand(30,90), 2];

// 20 OILS
$oils = ['Fortune Sunflower 1L','Fortune Soyabean 1L','Saffola Gold 1L','Saffola Active 1L','Gemini Sunflower 1L','Sundrop Heart 1L','Dhara Groundnut 1L','Dhara Mustard 1L','Parachute Coconut 500ml','Parachute Coconut 1L','Bajaj Almond Drops 500ml','Dabur Amla Hair Oil 500ml','Navratna Cool Oil 400ml','Fortune Rice Bran 1L','Saffola Total 1L','Gemini Groundnut 1L','Sundrop Lite 1L','Dhara Sunflower 1L','Nature Fresh Sunflower 1L','Emami Healthy 1L'];
foreach($oils as $n) $products[] = [$n, rand(130,350), 2];

// 50 BISCUITS
$biscuits = ['Parle-G 800g','Parle-G Gold 500g','Britannia Good Day Butter 600g','Britannia Good Day Cashew 600g','Britannia Good Day Choco 600g','Britannia Marie Gold 600g','Britannia Milk Bikis 500g','Britannia Bourbon 500g','Britannia 50-50 500g','Britannia NutriChoice 500g','Sunfeast Dark Fantasy 400g','Sunfeast Mom Magic 400g','Sunfeast Bounce 400g','Sunfeast Farmlite 400g','Oreo Original 400g','Oreo Chocolate 400g','Oreo Strawberry 400g','Hide & Seek 400g','Hide & Seek Choco Rolls 300g','Tiger Krunch Choco 400g','Tiger Krunch Elaichi 400g','Monaco Classic 400g','Krack Jack 400g','Little Hearts 300g','Jim Jam 400g','Treat Choco 400g','Treat Orange 400g','Milano Choco 400g','Bourbon Cream 400g','Choco Pie 400g','Digestive Original 400g','Digestive High Fibre 400g','Nice Biscuit 400g','Glucose-D 400g','Cream Cracker 400g','Marie Light 400g','Choco Chip Cookies 400g','Coconut Cookies 400g','Atta Cookies 400g','Rusk Toast 400g','Khari Biscuit 400g','Nankhatai 400g','Jeera Biscuit 400g','Butter Cookies 400g','Choco Fills 400g','Dark Fantasy Choco Fills 400g','Good Day Harmony 400g','Parle Monaco 400g','Parle Krack Jack 400g','Parle Hide & Seek 400g'];
foreach($biscuits as $n) $products[] = [$n, rand(20,120), 2];

// 10 CHAHA POWDER
$chaha = ['Tata Gold 500g','Tata Premium 500g','Brooke Bond Red Label 500g','Brooke Bond Taj Mahal 500g','Wagh Bakri 500g','Society Tea 500g','Lipton Yellow Label 500g','Pataka Chai 500g','Patanjali Divya Peya 500g','Assam Gold Leaf 500g'];
foreach($chaha as $n) $products[] = [$n, rand(180,450), 2];

// 30 CHIPS
$chips = ['Lays Classic Salted 150g','Lays Magic Masala 150g','Lays Spanish Tomato 150g','Lays American Cream 150g','Lays Sour Cream 150g','Kurkure Masala Munch 150g','Kurkure Green Chutney 150g','Kurkure Chilli Chatka 150g','Kurkure Puffcorn 150g','Doritos Nacho Cheese 150g','Doritos Sweet Chilli 150g','Cheetos Cheese Puffs 150g','Bingo Mad Angles 150g','Bingo Tedhe Medhe 150g','Bingo Original Style 150g','Balaji Wafers Salted 150g','Balaji Wafers Masala 150g','Haldiram Aloo Bhujia 150g','Haldiram Moong Dal 150g','Haldiram Mixture 150g','Uncle Chipps Plain 150g','Uncle Chipps Spicy 150g','Pringles Original 150g','Pringles Sour Cream 150g','Pringles BBQ 150g','Lays Wavy Classic 150g','Kurkure Solid Masti 150g','Doritos Tangy Tomato 150g','Bingo Yumitos 150g','Haldiram Corn Mixture 150g'];
foreach($chips as $n) $products[] = [$n, rand(30,90), 2];

// 20 CHUTNEY / SAUCE
$chutney = ['Kissan Tomato Ketchup 1kg','Maggi Tomato Ketchup 1kg','Maggi Hot & Sweet 1kg','Chings Schezwan Chutney 600g','Chings Red Chilli Sauce 600g','Chings Green Chilli Sauce 600g','Veeba Mayonnaise 500g','Veeba Peri Peri 500g','Hellmanns Mayonnaise 500g','Del Monte Tomato Ketchup 1kg','Del Monte BBQ Sauce 500g','Funfoods Mayonnaise 500g','Funfoods Schezwan 500g','Kissan Sweet & Spicy 1kg','Maggi Imli Sauce 500g','Chings Manchurian Sauce 600g','Veeba Garlic Mayo 500g','Kissan Fresh Tomato 1kg','Del Monte Pizza Sauce 500g','Maggi Chilli Garlic 500g'];
foreach($chutney as $n) $products[] = [$n, rand(60,180), 2];

// 20 CAKE
$cake = ['Britannia Fruit Cake 400g','Britannia Pineapple Cake 400g','Britannia Plum Cake 400g','Sunfeast Cakes 400g','Monginis Chocolate Truffle 500g','Monginis Black Forest 500g','Monginis Pineapple 500g','Monginis Butterscotch 500g','Bakingo Red Velvet 500g','Bakingo Choco Truffle 500g','Winni Chocolate Cake 500g','Ferns N Petals Black Forest 500g','Amul Chocolate Cake 400g','Britannia Gobbles Choco 400g','Britannia Gobbles Fruit 400g','Sunfeast Swiss Roll 400g','Monginis Vanilla Cake 500g','Monginis Strawberry Cake 500g','Bakingo Pineapple Cake 500g','Winni Butterscotch Cake 500g'];
foreach($cake as $n) $products[] = [$n, rand(120,550), 2];

// GHARAT LAGNARYA - SAKHAR, SALT, DAL, RICE
$ghar = ['Tata Salt 1kg','Tata Salt Lite 1kg','Aashirvaad Salt 1kg','Tata Sugar 5kg','Parry Sugar 5kg','Madhur Sugar 5kg','Aashirvaad Atta 5kg','Aashirvaad Atta 10kg','Fortune Basmati Rice 5kg','India Gate Basmati 5kg','Daawat Basmati 5kg','Tata Sampann Toor Dal 1kg','Tata Sampann Moong Dal 1kg','Tata Sampann Chana Dal 1kg','Tata Sampann Masoor Dal 1kg','Fortune Besan 1kg','Tata Sampann Besan 1kg','Aashirvaad Besan 1kg','Maggi Noodles 12 Pack','Yippee Noodles 12 Pack','Top Ramen Noodles 12 Pack','Chings Hakka Noodles 500g'];
foreach($ghar as $n) $products[] = [$n, rand(40,550), 2];

// 20 FACE WASH
$face = ['Himalaya Neem Face Wash 150ml','Himalaya Orange Face Wash 150ml','Clean & Clear Foaming 150ml','Clean & Clear Morning Energy 150ml','Garnier Men Turbo Bright 150ml','Garnier Vitamin C 150ml','Nivea Men Dark Spot 150ml','Nivea Soft Face Wash 150ml','Ponds Pure White 150ml','Ponds Oil Control 150ml','Lakme Blush & Glow 150ml','Lakme Absolute 150ml','Mamaearth Vitamin C 150ml','Mamaearth Charcoal 150ml','Wow Vitamin C 150ml','Wow Ubtan 150ml','Neutrogena Deep Clean 150ml','Cetaphil Gentle 150ml','Patanjali Saundarya 150ml','Biotique Papaya 150ml'];
foreach($face as $n) $products[] = [$n, rand(90,350), 2];

// 10 PAPAD
$papad = ['Lijjat Udad Papad 200g','Lijjat Moong Papad 200g','Lijjat Garlic Papad 200g','Lijjat Punjabi Papad 200g','Haldiram Moong Papad 200g','Haldiram Udad Papad 200g','Bikaji Udad Papad 200g','Bikaji Moong Papad 200g','Suhana Udad Papad 200g','Suhana Masala Papad 200g'];
foreach($papad as $n) $products[] = [$n, rand(40,90), 2];

// 10 CHAKLI
$chakli = ['Haldiram Chakli 200g','Haldiram Bhajani Chakli 200g','Bikaji Chakli 200g','Chitale Chakli 200g','Chitale Bhajani Chakli 200g','Bedekar Chakli 200g','Suhana Chakli 200g','K-Pra Chakli 200g','Prakash Chakli 200g','Sankalp Chakli 200g'];
foreach($chakli as $n) $products[] = [$n, rand(50,110), 2];

// 30 JUICES
$juice = ['Real Mango 1L','Real Orange 1L','Real Apple 1L','Real Mixed Fruit 1L','Real Guava 1L','Real Litchi 1L','Real Pomegranate 1L','Real Cranberry 1L','Tropicana Orange 1L','Tropicana Mango 1L','Tropicana Apple 1L','Tropicana Mixed 1L','Tropicana Guava 1L','Minute Maid Pulpy Orange 1L','Minute Maid Mango 1L','Minute Maid Apple 1L','Paper Boat Aam Panna 1L','Paper Boat Jaljeera 1L','Paper Boat Kokum 1L','Paper Boat Jamun 1L','Frooti Mango 1L','Frooti Apple 1L','Maaza Mango 1.2L','Maaza Orange 1.2L','Slice Mango 1.2L','Slice Orange 1.2L','B Natural Mango 1L','B Natural Orange 1L','B Natural Apple 1L','B Natural Guava 1L'];
foreach($juice as $n) $products[] = [$n, rand(70,140), 2];

// 20 CADBURY
$cadbury = ['Cadbury Dairy Milk 150g','Cadbury Dairy Milk Silk 150g','Cadbury Dairy Milk Silk Oreo 150g','Cadbury Dairy Milk Silk Bubbly 120g','Cadbury 5 Star 100g','Cadbury 5 Star 3D 100g','Cadbury Perk 100g','Cadbury Gems 100g','Cadbury Bournville 100g','Cadbury Celebrations 200g','Nestle KitKat 150g','Nestle KitKat Chunky 150g','Nestle Munch 150g','Nestle Milkybar 150g','Nestle Bar One 150g','Mars Snickers 150g','Mars Twix 150g','Mars Galaxy 150g','Lotte Choco Pie 200g','Amul Dark Chocolate 150g'];
foreach($cadbury as $n) $products[] = [$n, rand(40,220), 2];

// 40 COLDDRINK
$cold = ['Coca Cola 750ml','Coca Cola 1.25L','Coca Cola 2L','Coca Cola Zero 750ml','Pepsi 750ml','Pepsi 1.25L','Pepsi 2L','Pepsi Black 750ml','Sprite 750ml','Sprite 1.25L','Sprite 2L','Sprite Zero 750ml','Thums Up 750ml','Thums Up 1.25L','Thums Up 2L','Fanta Orange 750ml','Fanta Orange 1.25L','Fanta Mango 750ml','Mirinda Orange 750ml','Mirinda Lemon 750ml','7Up 750ml','7Up 1.25L','7Up Nimbooz 750ml','Mountain Dew 750ml','Mountain Dew 1.25L','Mountain Dew 2L','Limca 750ml','Limca 1.25L','Frooti 1L','Maaza 1.2L','Slice 1.2L','Appy Fizz 1L','Appy Fizz Apple 1L','Paper Boat Swing Mango 1L','Paper Boat Swing Orange 1L','Red Bull 250ml','Red Bull 350ml','Monster Energy 350ml','Sting Energy 250ml','Coca Cola Vanilla 750ml'];
foreach($cold as $n) $products[] = [$n, rand(40,110), 2];

// INSERT
foreach($products as $p){
    $name = $conn->real_escape_string($p[0]);
    $price = $p[1]; $stock = rand(15,80); $cat = $p[2];
    $img = "https://placehold.co/300x200/0a7a42/ffffff?text=" . urlencode(substr($p[0],0,15));
    $conn->query("INSERT INTO products (category_id, name, price, stock, image) VALUES ($cat, '$name', $price, $stock, '$img')");
}
echo "<h2>Zala! ".count($products)." Khare Products Add Zale!</h2><a href='index.php'>Home var ja</a>";
?>
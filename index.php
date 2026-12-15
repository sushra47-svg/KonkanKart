<?php include 'config.php'; ?>
<?php
$search = $_GET['q'] ?? '';
if($search != ''){
    $res = $conn->query("SELECT * FROM products WHERE name LIKE '%$search%'");
} else {
    $res = $conn->query("SELECT * FROM products");
}
?>
<!DOCTYPE html><html><head><title>KonkanKart</title>
<link rel="stylesheet" href="style.css"></head><body>
<header class="navbar"><div class="logo">Konkan<span>Kart</span></div>
<div>
<?php if(isset($_SESSION['user_name'])){ echo "Hi, ".$_SESSION['user_name']." | <a href='logout.php'>Logout</a>"; } else { echo "<a href='login.php'>Login</a> | <a href='register.php'>Register</a>"; } ?>
<a href="cart.php">Cart</a> <a href="admin.php">Admin</a>
</div></header>
<div class="container"><h2>Available Products</h2>
<form method="GET" style="margin:15px 0; display:flex; gap:10px;">
<input type="text" name="q" placeholder="Search Amba, Kaju, Kokam..." value="<?php echo $search; ?>" style="flex:1; padding:10px; border:1px solid #ddd; border-radius:5px;">
<button style="padding:10px 20px; background:#0a7a42; color:white; border:none; border-radius:5px;">Search</button>
</form>
<div class="grid">
<?php while($row = $res->fetch_assoc()){ ?>
<div class="card">
<a href="product.php?id=<?php echo $row['id']; ?>"><img src="<?php echo $row['image'] ? $row['image'] : 'https://via.placeholder.com/300x200?text=KonkanKart'; ?>" width="100%"></a>
<h4><a href="product.php?id=<?php echo $row['id']; ?>"><?php echo $row['name']; ?></a></h4>
<p>Rs. <?php echo $row['price']; ?> | Stock: <?php echo $row['stock']; ?></p>
<a href="cart.php?add=<?php echo $row['id']; ?>" class="btn">+ Add to Cart</a>
</div>
<?php } ?>
</div></div></body></html>
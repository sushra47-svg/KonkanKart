<?php include 'config.php';
$id = $_GET['id'] ?? 0;
$p = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
if(!$p){ echo "Product sapadla nahi!"; exit; }

// Review takaycha
if(isset($_POST['review'])){
    $name = $_SESSION['user_name'] ?? 'Customer';
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $conn->query("INSERT INTO reviews (product_id,user_name,rating,comment) VALUES ($id,'$name',$rating,'$comment')");
    header("Location: product.php?id=$id");
    exit;
}
?>
<h2><?php echo $p['name']; ?></h2>
<img src="<?php echo $p['image'] ? $p['image'] : 'https://via.placeholder.com/400x300?text=KonkanKart'; ?>" width="400">
<h3>Rs. <?php echo $p['price']; ?> | Stock: <?php echo $p['stock']; ?></h3>
<p><?php echo $p['description'] ?? 'Konkanatil khara, gharguti product. Fresh aani quality chi guarantee.'; ?></p>
<a href="cart.php?add=<?php echo $p['id']; ?>">+ Add to Cart</a>
<a href="index.php">Back</a>

<hr>
<h3>⭐ Reviews</h3>
<?php $r = $conn->query("SELECT * FROM reviews WHERE product_id=$id ORDER BY id DESC");
while($row = $r->fetch_assoc()){
    echo "<b>".$row['user_name']."</b> - ".str_repeat("⭐", $row['rating'])."<br>".$row['comment']."<hr>";
} ?>

<h4>Review Liha</h4>
<form method="POST">
<select name="rating"><option value="5">⭐⭐⭐⭐⭐</option><option value="4">⭐⭐⭐⭐</option><option value="3">⭐⭐⭐</option><option value="2">⭐⭐</option><option value="1">⭐</option></select><br><br>
<textarea name="comment" placeholder="Tumcha anubhav liha..." required></textarea><br><br>
<button name="review">Review Pathav</button>
</form>
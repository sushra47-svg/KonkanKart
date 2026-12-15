<?php
session_start();
include 'config.php';
if(!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1){ header("Location: login.php"); exit; }
if(isset($_POST['add'])){ $conn->query("INSERT INTO products (category_id,name,price,stock) VALUES (1,'{$_POST['name']}',{$_POST['price']},{$_POST['stock']})"); }

// Part 3 - Delivered karaycha
if(isset($_GET['delivered'])){
    $oid = $_GET['delivered'];
    $conn->query("UPDATE orders SET status='Delivered' WHERE id=$oid");
    header("Location: admin.php");
    exit;
}
?>
<h2>Admin Panel</h2>
<form method="POST"><input name="name" placeholder="Product Name" required><input name="price" placeholder="Price" required><input name="stock" placeholder="Stock" required><button name="add">Add Product</button></form>
<h3>Orders</h3>
<?php $o=$conn->query("SELECT * FROM orders ORDER BY id DESC"); while($r=$o->fetch_assoc()){
    $status = $r['status'] ?? 'Pending';
    echo "Order #".$r['id']." - Rs.".$r['total']." - ".$r['address']." - <b>".$status."</b>";
    if($status == 'Pending'){
        echo " <a href='admin.php?delivered=".$r['id']."' style='background:green;color:white;padding:4px 10px;text-decoration:none;border-radius:5px;'>Mark Delivered</a>";
    }
    echo "<br><br>";
} ?>
<a href="logout.php">Logout</a>
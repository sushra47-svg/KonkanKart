<?php // checkout.php - Transaction + Stock Check + WhatsApp + UPI
include 'config.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
if(isset($_POST['total'])){
    $conn->begin_transaction();
    try{
        $uid=$_SESSION['user_id']??0; $total=$_POST['total']; $addr=$_POST['address']; $phone=$_POST['phone']; $pay=$_POST['payment_method']??'COD';
        $conn->query("INSERT INTO orders (user_id,total,address,phone,payment_method) VALUES ($uid,$total,'$addr','$phone','$pay')");
        $oid=$conn->insert_id;
        $items_text = "";
        foreach($_SESSION['cart'] as $pid=>$qty){
            $p=$conn->query("SELECT * FROM products WHERE id=$pid")->fetch_assoc();
            if($p['stock'] < $qty) throw new Exception("Out of Stock: ".$p['name']);
            $conn->query("INSERT INTO order_items (order_id,product_id,qty,price) VALUES ($oid,$pid,$qty,{$p['price']})");
            $conn->query("UPDATE products SET stock=stock-$qty WHERE id=$pid");
            $items_text .= $p['name']." x ".$qty." = Rs.".($p['price']*$qty)."\n";
        }
        $conn->commit(); unset($_SESSION['cart']);

        // WhatsApp Part 3
        $cname = $_SESSION['user_name'] ?? 'Customer';
        $msg = "🛍️ *NEW ORDER - KonkanKart*\n\nOrder ID: #$oid\nName: $cname\nPhone: $phone\nAddress: $addr\nPayment: $pay\n\n$items_text\nTotal: Rs.$total";
        $wa = "https://wa.me/919511238625?text=".urlencode($msg);

        echo "<h2>Order Success! Order ID: $oid</h2>";
        echo "<p>Payment Method: <b>$pay</b></p>";
        if($pay == 'UPI'){ echo "<p>Pay on UPI: <b>8928646745s@oksbi</b> aani khalchya button ne screenshot pathav.</p>"; }
        echo "<br><a href='$wa' target='_blank' style='background:#25D366;color:white;padding:12px 20px;text-decoration:none;border-radius:8px;font-weight:bold;'>📲 Send Order on WhatsApp</a>";
        echo "<br><br><a href='index.php'>Continue Shopping</a>";
    } catch(Exception $e){ $conn->rollback(); echo "Failed: ".$e->getMessage(); }
}
?>
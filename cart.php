<?php // cart.php
include 'config.php';
if(isset($_GET['add'])){ $id=$_GET['add']; $_SESSION['cart'][$id]=($_SESSION['cart'][$id]??0)+1; header("Location: index.php"); }
if(isset($_GET['remove'])){ unset($_SESSION['cart'][$_GET['remove']]); }
?>
<h2>Your Cart</h2>
<?php $total=0; foreach(($_SESSION['cart']??[]) as $id=>$qty){ $p=$conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc(); $sub=$p['price']*$qty; $total+=$sub; echo $p['name']." x $qty = Rs.$sub <a href='cart.php?remove=$id'>Remove</a><br>"; } ?>
<h3>Total: Rs. <?php echo $total; ?></h3>
<form action="checkout.php" method="POST">
<input name="phone" placeholder="Mobile" required>
<textarea name="address" placeholder="Address" required></textarea>
<br><br>
<b>Payment Method:</b><br>
<label><input type="radio" name="payment_method" value="COD" checked onclick="document.getElementById('upiBox').style.display='none'"> Cash on Delivery</label><br>
<label><input type="radio" name="payment_method" value="UPI" onclick="document.getElementById('upiBox').style.display='block'"> UPI</label><br>
<div id="upiBox" style="display:none;background:#f0fff4;border:1px solid green;padding:10px;margin-top:10px;">
<b>Pay on this UPI ID:</b><br>
<h3 style="margin:5px 0;">8928646745s@oksbi</h3>
Pay karun zalyavar Place Order dab. Order nanatar WhatsApp var screenshot pathav.
</div>
<br>
<input type="hidden" name="total" value="<?php echo $total; ?>">
<button>Place Order</button></form>
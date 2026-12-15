<?php include 'config.php';
if(isset($_POST['register'])){
    $name=$_POST['name']; $email=$_POST['email'];
    $pass=password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (name,email,password) VALUES ('$name','$email','$pass')");
    header("Location: login.php");
}
?>
<form method="POST" class="box"><h2>Register</h2>
<input name="name" placeholder="Full Name" required>
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>
<button name="register">Register</button></form>
<link rel="stylesheet" href="style.css">
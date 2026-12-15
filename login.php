<?php include 'config.php';
if(isset($_POST['login'])){
    $email=$_POST['email']; $pass=$_POST['password'];
    if($email=="admin" && $pass=="admin123"){ $_SESSION['is_admin']=1; header("Location: admin.php"); exit; }
    $res=$conn->query("SELECT * FROM users WHERE email='$email'");
    $user=$res->fetch_assoc();
    if($user && password_verify($pass, $user['password'])){
        $_SESSION['user_id']=$user['id']; $_SESSION['user_name']=$user['name']; $_SESSION['is_admin']=$user['is_admin'];
        header("Location: index.php");
    } else { echo "Wrong Password!"; }
}
?>
<form method="POST" class="box"><h2>Login</h2>
<input name="email" placeholder="Email or admin" required>
<input name="password" type="password" placeholder="Password" required>
<button name="login">Login</button></form>
<link rel="stylesheet" href="style.css">
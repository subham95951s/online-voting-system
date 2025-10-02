<?php 
include('backend/db.php'); 
$msg=''; 
if($_SERVER['REQUEST_METHOD']=='POST'){
  $u=$_POST['username']; 
  $p=$_POST['password'];
  $sql="INSERT INTO users (username,password) VALUES ('$u','$p')";
  if(mysqli_query($conn,$sql)){
      $msg='✅ Registration successful!';
  } else {
      $msg='❌ Username exists!';
  }
}
?>
<?php include('navbar.php'); ?>
<h2 style="text-align:center;">Register</h2>
<form method="post" style="max-width:400px;margin:auto;">
  <input type="text" name="username" placeholder="Username" required><br><br>
  <input type="password" name="password" placeholder="Password" required><br><br>
  <button type="submit">Register</button>
</form>
<p style="text-align:center;color:red;"><?php echo $msg;?></p>

<?php 
include('backend/db.php'); 
session_start(); 
$msg='';

if(isset($_POST['admin_login'])){
    if($_POST['username']=='admin' && $_POST['password']=='admin123'){
        $_SESSION['admin']='yes';
    } else {$msg='❌ Wrong admin credentials';}
}

if(isset($_POST['reset']) && isset($_SESSION['admin'])){
    mysqli_query($conn,"UPDATE candidates SET votes=0"); 
    mysqli_query($conn,"UPDATE users SET has_voted=0"); 
    $msg='✅ All votes reset!';
}

if(isset($_GET['logout'])){session_destroy(); header('Location: admin.php');} 
?>
<?php include('navbar.php'); ?>
<h2 style="text-align:center;"><?php echo isset($_SESSION['admin'])?'Welcome, Admin ⚙️':'Admin Login';?></h2>
<?php if(!isset($_SESSION['admin'])){ ?>
<form method="post" style="max-width:400px;margin:auto;">
  <input type="text" name="username" placeholder="Username" required><br><br>
  <input type="password" name="password" placeholder="Password" required><br><br>
  <button type="submit" name="admin_login">Login</button>
</form>
<?php } else { ?>
<a style="float:right;margin:10px;" href="admin.php?logout=1">Logout</a>
<div style="max-width:600px;margin:auto;text-align:center;">
  <h3>Current Candidates & Votes</h3>
  <?php 
  $res=mysqli_query($conn,"SELECT * FROM candidates"); 
  while($r=mysqli_fetch_assoc($res)){
      echo '<p>'.$r['name'].' → '.$r['votes'].' votes</p>';
  }
  ?>
  <form method="post">
    <button type="submit" name="reset">Reset All Votes</button>
  </form>
  <p style="color:green;"><?php echo $msg;?></p>
</div>
<?php } ?>

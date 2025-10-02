<?php 
include('backend/db.php'); 
session_start(); 
$msg='';

if(isset($_POST['login'])){
  $u=$_POST['username']; $p=$_POST['password'];
  $res=mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");
  if(mysqli_num_rows($res)==1){$_SESSION['user']=$u;}
  else{$msg='❌ Invalid login';}
}

if(isset($_POST['vote'])){ 
  if(!isset($_SESSION['user'])){$msg='⚠ Login first';}
  else{
    $cid=$_POST['candidate']; $user=$_SESSION['user']; 
    $r=mysqli_fetch_assoc(mysqli_query($conn,"SELECT has_voted FROM users WHERE username='$user'"));
    if($r['has_voted']==1){$msg='⚠ Already voted';}
    else{
        mysqli_query($conn,"UPDATE candidates SET votes=votes+1 WHERE id=$cid"); 
        mysqli_query($conn,"UPDATE users SET has_voted=1 WHERE username='$user'"); 
        header('Location: thankyou.php');
        exit();
    }
  }
}

if(isset($_GET['logout'])){session_destroy(); header('Location: vote.php');} 
?>
<?php include('navbar.php'); ?>
<h2 style="text-align:center;"><?php echo isset($_SESSION['user'])?'Welcome, '.$_SESSION['user'].' 👋':'Login to Vote';?></h2>
<?php if(!isset($_SESSION['user'])){ ?>
<form method="post" style="max-width:400px;margin:auto;">
  <input type="text" name="username" placeholder="Username" required><br><br>
  <input type="password" name="password" placeholder="Password" required><br><br>
  <button type="submit" name="login">Login</button>
</form>
<?php } else { ?>
<a style="float:right;margin:10px;" href="vote.php?logout=1">Logout</a>
<form method="post" style="display:flex;flex-wrap:wrap;justify-content:center;">
<?php 
$res=mysqli_query($conn,"SELECT * FROM candidates"); 
while($row=mysqli_fetch_assoc($res)){ ?>
<div class="candidate-card">
  <input type="radio" name="candidate" value="<?php echo $row['id'];?>" required><br>
  <strong><?php echo $row['name'];?></strong>
</div>
<?php } ?>
<br><button type="submit" name="vote" style="margin-top:20px;">Cast Vote</button>
</form>
<?php } ?>
<p style="text-align:center;color:red;"><?php echo $msg;?></p>

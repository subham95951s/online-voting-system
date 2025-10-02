<?php 
include('backend/db.php'); 
include('navbar.php'); 
?>
<h2 style="text-align:center;">Live Voting Results</h2>
<?php 
$res=mysqli_query($conn,"SELECT * FROM candidates"); 
$total=0; 
while($r=mysqli_fetch_assoc($res)){$total+=$r['votes'];} 
mysqli_data_seek($res,0);

$max_vote=0; 
while($r=mysqli_fetch_assoc($res)){
    if($r['votes']>$max_vote){$max_vote=$r['votes'];}
} 
mysqli_data_seek($res,0);

while($r=mysqli_fetch_assoc($res)){
    $percent=$total>0?round(($r['votes']/$total)*100):0;
    $highlight=$r['votes']==$max_vote?' style="color:green;font-weight:bold;"':'';
    echo '<div class="progress-bar"><span'.$highlight.'>'.$r['name'].' ('.$r['votes'].' votes)</span>
    <div class="bar"><div class="fill" style="width:'.$percent.'%"></div></div>
    <span'.$highlight.'>'.$percent.'%</span></div>';
}
echo '<p style="text-align:center;margin-top:20px;">Total Votes Cast: '.$total.'</p>'; 
?>
<footer>&copy; 2025 Online Voting System</footer>

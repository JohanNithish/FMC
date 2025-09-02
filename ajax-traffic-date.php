<? 
extract($_REQUEST);
include 'dilg/cnt/join.php';
session_start();
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$tmobile = $_SESSION['PHNUMBER'];
$Name = $_SESSION['USERNAME'];
$Traffic = $_POST['traffic'];
$title = $_POST['title'];
$time_period = $_POST['time_period'];
if($time_period=='Daily'){
$max_Date=$Traffic; 
$min_Date=$Traffic; 
}
elseif($time_period=='Weekly'){
$max_Date= date('Y-m-d', strtotime('+7 days', strtotime($Traffic)));
$min_Date= date('Y-m-d', strtotime('-7 days', strtotime($Traffic)));
}
elseif($time_period=='Monthly'){
$max_Date= date('Y-m-d', strtotime('+1 month', strtotime($Traffic)));
$min_Date= date('Y-m-d', strtotime('-1 month', strtotime($Traffic)));
}

$Sel_date = mysqli_query($conn,"SELECT * FROM traffic_points WHERE mobile='$tmobile' and traffic_date <= '$max_Date' AND traffic_date >= '$min_Date' and title='$title' ");
$max_row= mysqli_num_rows($Sel_date);
echo $max_row;
?>
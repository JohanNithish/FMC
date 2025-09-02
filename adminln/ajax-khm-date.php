<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
session_start();
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');
$MobileNo = $_SESSION['PHNUMBER'];
$Name = $_SESSION['USERNAME'];
$q_no = $_POST['Qno'];
$date = $_POST['date'];
$IdVal = $_POST['IdVal'];
$id = $_POST['Id'];

if($IdVal != ''){
	$update_question=mysqli_query($conn,"update khm set seeding_date='$date', modified_datetime='$currentTime' where id='$IdVal'");
}
if($Id!= ''){
	$update_date=mysqli_query($conn,"update khm set completed_date='$currentdate', completed_status='1', modified_datetime='$currentTime' where id='$id'");
	}
?>



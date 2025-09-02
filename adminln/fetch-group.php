<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
session_start();
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$MobileNo = $_SESSION['PHNUMBER'];
$Name = $_SESSION['USERNAME'];
$Khm_group = $_POST['khm_group'];
$Btn = $_POST['btn'];
if($Btn !=''){
$select_one=mysqli_query($conn,"select * from khm where phone_number='$MobileNo' and khm_title='$Btn' and khm_group='$khm_group' ");
$countone = mysqli_num_rows($select_one);
echo $countone;
}
?>

<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
session_start();
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$MobileNo = $_SESSION['PHNUMBER'];
$Name = $_SESSION['USERNAME'];
$Type = $_POST['type'];
$Qno = $_POST['q_no'];
$answer = $_POST['answer'];
$Answer = addslashes($answer);

if($Type==1){
	$update_question=mysqli_query($conn,"insert answer set name='$Name', phone_number='$MobileNo', q_no='$Qno', answer='$Answer', created_datetime='$currentTime'");
echo "Inserted";
}else{
	$update_question=mysqli_query($conn,"update answer set answer='$answer', modified_datetime='$currentTime' where phone_number='$MobileNo' and q_no='$Qno'");
echo "Updated";
}

?>

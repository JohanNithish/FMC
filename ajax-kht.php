<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
session_start();
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$MobileNo = $_SESSION['PHNUMBER'];
$Name = $_SESSION['USERNAME'];
$q_no = $_POST['Qno'];
$question = $_POST['Question'];
$Questions = addslashes($question);

if($q_no != ''){

$select_num=mysqli_query($conn,"select * from kht where phone_number='$MobileNo' ");
$count_num = mysqli_num_rows($select_num);

$select_question=mysqli_query($conn,"select * from kht where phone_number='$MobileNo'and sorting_order='$q_no'"); 
$QuestionCount = mysqli_num_rows($select_question);
if($QuestionCount == 0){
$insert_kht=mysqli_query($conn,"insert kht set name='$Name', phone_number='$MobileNo', sorting_order='$q_no', question='$Questions', created_datetime='$currentTime'");
}else{
$update_question=mysqli_query($conn,"update kht set question='$Questions', modified_datetime='$currentTime' where phone_number='$MobileNo' and sorting_order='$Qno'");

}
}

?>

<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$ID = $_POST['id'];
$Question = $_POST['question'];
$question = addslashes($Question);
if($ID !='0') {
	$update_question=mysqli_query($conn,"update question set  question = '$question', modified_datetime='$currentTime' where id='$ID' ");

}
?>

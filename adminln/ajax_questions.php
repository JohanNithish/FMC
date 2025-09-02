<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$ID = $_POST['id'];
$edit_id = $_POST['edit_id'];
$del = $_POST['del'];
$type = $_POST['type'];
$Question = $_POST['question'];
$Status = $_POST['status'];
$question = addslashes($Question);
if($type == 1){
$update_question=mysqli_query($conn,"update question set  question = '$question', status = '$Status', modified_datetime='$currentTime' where id='$edit_id'");
}else{

$insert_question=mysqli_query($conn,"insert question set  question = '$question', q_no='$ID' , status = '$Status', modified_datetime='$currentTime' ");
$QuestionId = $conn->insert_id;
echo $QuestionId;
}

if($type == 1 && $del == $ID ){
$del_question = mysqli_query($conn,"delete from question where id ='$edit_id'");
// $del_question = mysqli_query($conn,"delete from answer where q_no ='$del'");
$update_question=mysqli_query($conn,"update question set q_no=q_no-1 , modified_datetime='$currentTime' where q_no > $del ");
// $update_question=mysqli_query($conn,"update answer set q_no=q_no-1 , modified_datetime='$currentTime' where q_no > $del ");
}

?>

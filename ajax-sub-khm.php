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
$Khm_group = $_POST['khm_group'];
$Khm_title = $_POST['khm_title'];
$Category = $_POST['category'];
$Btn = $_POST['btn'];
$Id = $_POST['id'];
$edit = $_POST['edit'];
$IdVal = $_POST['IdVal'];
$Questions = addslashes($question);
if($IdVal == ''){
if($Category !='' ){
	$select_sub_count=mysqli_query($conn,"select * from khm where phone_number='$MobileNo' and khm_group='$Khm_group' and khm_title='$Khm_title' and category='$Category'"); 
$max_2 = mysqli_num_rows($select_sub_count);
$max_num =$max_2 + 1;
$insert_khm=mysqli_query($conn,"insert khm set name='$Name', phone_number='$MobileNo', sorting_order='$max_num', category='$Category', question='$Questions',  khm_group='$Khm_group', khm_title='$Khm_title',  created_datetime='$currentTime'");
$LastId = $conn->insert_id;
}
?>
<script>
$("#qid<?=$q_no; ?>").val("<?=$LastId; ?>");
</script>
<?
}else {
$update_question=mysqli_query($conn,"update khm set question='$Questions', modified_datetime='$currentTime' where id='$IdVal'");
}

?>

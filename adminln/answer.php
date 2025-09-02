<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
include "image-upload-script.php";
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$MobileNo = $_SESSION['PHNUMBER'];

$select_question=mysqli_query($conn,"select * from question ORDER BY cast(q_no as unsigned) asc ");

$select_clarity=mysqli_query($conn,"select * from  answer where phone_number = '$MobileNo' ");
$num_clarity=mysqli_num_rows($select_clarity);
$select_quest=mysqli_query($conn,"select * from question ");
$Count_quest  = mysqli_num_rows($select_quest);
$total_percentage = $num_clarity / $Count_quest * 100 ;
$tot_percentage=round($total_percentage);
?>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Clarity Sheet</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Sheet 
</nav>


</div>
<div class="ms-auto <? if($tot_percentage < 100){ ?>ds-none<? } ?>" id="viewsheets">
<div class="col">
<a href="view-claritysheet.php" class="btn btn-success ">View Clarity Sheets</a>
</div>
</div>
</div>
<form action="#" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this)" name="form1">
<div class="row form-label">
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="col-xl-12 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="row g-3">
<? 
 $SNo = 0;
while($row_question = mysqli_fetch_array($select_question)){
$SNo = $SNo + 1; 
$QNO = $row_question['q_no'];

$select_user=mysqli_query($conn,"select * from answer where phone_number='$MobileNo' and q_no='$QNO'");
$QuestionCount = mysqli_num_rows($select_user);
if($QuestionCount > 0){
$row_user = mysqli_fetch_array($select_user);
$Answer_Question=$row_user['answer'];
}else{
$Answer_Question='';
}
 ?>


<div class="col-md-8">
  <div class="row">
    <div class="col-md-1 question">
<label for="inputMenu" class="form-label">Q <?=$SNo; ?></label>
</div>
<div class="col-md-8 mar-b-10">
  <label for="inputMenu" class="form-label fs-17"><?=$row_question['question']; ?></label>
<textarea  class="form-control" id="answer<?=$QNO; ?>" name="answer" rows="2" cols="50" <? if($SNo == 18){ ?>pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" <? } ?> placeholder="Answers.." required ><?=$Answer_Question; ?></textarea>
</div>
<div class="col-md-2 self-center">


 <div id="Add<?=$QNO; ?>" <? if($QuestionCount > 0){ ?>style="display: none;"<? } ?>>
<input type="button" name="Submit" class="btn btn-primary px-5 aling-cent" onClick="getid('<?=$QNO; ?>',1)"  value="Submit" ></div>

<div id="Update<?=$QNO; ?>" class="ds-flex" <? if($QuestionCount == 0){ ?>style="display: none;"<? } ?>>
<input type="button" name="Submit" class="btn btn-danger px-5 aling-cent" onClick="getid('<?=$QNO; ?>',2)"  value="Update" >
<img src="assets/images/Our/check.png" class="check-icon" width="20px;">
</div>


</div>
</div>
</div><? } ?>
 

</div>
  </div>
  </div>
  </div> 
</form>
<script>
function getid(qno,type){
var answer = $("#answer"+qno).val();
if(answer == ''){
$("#answer"+qno).css('border','1px solid red');
return false;
}else{
  $("#answer"+qno).css('border','1px solid #ced4da');
}  
$.ajax({
url: "ajax_answers.php", 
type: "POST",
data: "q_no="+qno+"&answer="+answer+"&type="+type,
success: function(result){
	if(result == 100){
document.getElementById("bar").style.background = "green";
$("#viewsheets").show();

  }
	$("#bar").css("width", result + '%');
	$("#bar").text(result + '%'); 
if(result != ''){
$("#Add"+qno).hide();
$("#Update"+qno).show();
}else{
$("#Add"+qno).hide();
$("#Update"+qno).show();
}
}});
}
</script>
<script type="text/javascript">
const progress = document.querySelector('.progress-done');
progress.style.width = progress.getAttribute('data-done') + '%';
progress.style.opacity = 1;

</script>
<?php
}
include 'template.php';
?>
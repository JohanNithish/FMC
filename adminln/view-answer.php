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
if(isset($_POST['Submit']))
{
$subqry ="and phone_number='$client_name'";
}

$select_answer=mysqli_query($conn,"select * from answer where 1=1 $subqry ORDER BY cast(q_no as unsigned) asc ");  


?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Manage Answers </div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">View Answers</li>
</ol>
</nav>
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
  <h5 class="heading-5">View Answers</h5>
<div class="col-md-8 mar-t-5">
  <div class="row">
    
<div class="col-md-5 mb-4 self-center">
  <label for="inputFirstName" class="form-label" >Select Client</label>
<select class="form-select fm-cnt" name="client_name" id="client_name" required>
<option selected="">Select Client</option>
<? 
$sql=mysqli_query($conn,"select * from  registration  ORDER BY name asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['phone_number']?>" <? if($row['phone_number'] == $client_name) { ?>selected<? } ?> ><? echo stripslashes($row['name']); echo '-'; echo $row['phone_number'];?></option>
 
<?
}
?>  </select>
</div>

<div class="col-md-2  mar-t-5 self-center">
  <input type="Submit" name="Submit" class="btn btn-primary f-l aling-cent" onClick="getid(0)"  value="Submit"  style="width: 100%;">
  </div>
  <div class="col-md-2 mar-t-5 self-center">
  <a href="view-answer.php" ><input type="button" name="button" class="btn btn-danger f-l aling-cent" value="Clear" ></a>
  </div>
</div>
</div>



</div>
  </div>
  </div>

<? 
if($subqry !=''){ ?>
    <div class=" border-0 border-4 border-primary">
      <?
if(mysqli_num_rows($select_answer)!= 0){
$SNo = 0;
while($row_answer = mysqli_fetch_array($select_answer)){
   $SNo = $SNo + 1; 
$QNO = $row_answer['q_no'];
$Answers = $row_answer['answer'];
$select_question=mysqli_query($conn,"select * from question where q_no='$QNO' ");
$row_question = mysqli_fetch_array($select_question);

if($Answers !=''){
 ?>


<div class="col-md-9  p-5 ">
  <div class="row" >

<div class="col-md-12 mar-dis">
  <label for="inputMenu" class="form-label" style="font-weight: 700;font-size: 16px; ">Q <?=$SNo ?> )   <?=$row_question['question']; ?></label><br>
  <label for="inputMenu" class="form-label" ><b>Answer:</b> <?=$Answers; ?></label>
</div>

</div>
</div><? } } 
}
else{ ?>
<div class="col-md-8 mar-t-5 p-5">
  <? echo "No Records Found!!"; ?>
</div>
<? }
}else { echo '<div class="col-md-12"><h5></h5></div>'; }
?>
 </div>



  </div>

 
</form>
<script>

function getid(val){
var answer = $("#answer"+qno).val();
if(answer == ''){
$("#answer"+qno).css('border','1px solid red');
return false;
}else{
  $("#answer"+qno).css('border','1px solid #ced4da');
}  
$.ajax({
url: "update_answers.php", 
type: "POST",
data: "q_no="+qno+"&answer="+answer+"&type="+type,
success: function(result){
if(result == 'Inserted'){
$("#Add"+qno).hide();
$("#Update"+qno).show();
}else{
$("#Add"+qno).hide();
$("#Update"+qno).show();
}
}});
}
</script>
<?php
}
include 'template.php';
?>
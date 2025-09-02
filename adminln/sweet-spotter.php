<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
include "image-upload-script.php";
$ID=$_GET['id'];
$ClientMobile=$_GET['mobile'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

$MobileNo = $_SESSION['PHNUMBER'];
if(isset($_POST['Submit']))
{
$subqry ="and mobile='$client_name'";
}
if($subqry ==''){
if($ClientMobile !=''){
$subqry ="and mobile='$ClientMobile'";
$client_name = $ClientMobile;
}
}

$select_answer=mysqli_query($conn,"select * from form_answer where 1=1 and type='Sweet Spotter' and status=1 $subqry ORDER BY q_no asc ");  

$select_status=mysqli_query($conn,"select * from form_status where 1=1 and type='Sweet Spotter'  $subqry limit 1");  

?>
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
  <h5 class="heading-5">Sweet Spotter</h5>
<div class="col-md-8 mar-t-5">
  <div class="row">
    
<div class="col-md-5 mb-4 self-center">
  <label for="inputFirstName" class="form-label" >Select Client</label>
  <select class="multiple-select" name="client_name"  id="client_name">

<option value="" selected="">Select Client</option>
<? 
$sql=mysqli_query($conn,"SELECT f.id, f.mobile, r.name FROM form_answer f JOIN ( SELECT mobile, MAX(id) as max_id FROM form_answer WHERE type = 'Sweet Spotter' and status=1 GROUP BY mobile ) latest ON f.id = latest.max_id LEFT JOIN registration r ON f.mobile = r.phone_number ORDER BY f.id DESC"); 
while($row=mysqli_fetch_array($sql))
{
$mobile = $row['mobile'];
$name = $row['name'];
?>
<option value="<?=$row['mobile']?>" <? if($row['mobile'] == $client_name) { ?>selected<? } ?> ><? echo stripslashes($name); echo '-'; echo $row['mobile'];?></option>
 
<?
}
?>  </select>
</div>

<div class="col-md-2  mar-t-5 self-center">
<input type="Submit" name="Submit" class="btn btn-primary f-l aling-cent" onClick="getid(0)"  value="Submit"  style="width: 100%;">
</div>
<div class="col-md-2 mar-t-5 self-center">
<a href="sweet-spotter.php" ><input type="button" name="button" class="btn btn-danger f-l aling-cent" value="Clear" ></a>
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
$select_question=mysqli_query($conn,"select * from form_question where q_no='$QNO' and type='Sweet Spotter' ");
$row_question = mysqli_fetch_array($select_question);

 ?>


<div class="col-md-6  p-5" >
  <div class="row" >

<div class="col-md-12 mar-dis <? if($Answers ==''){ echo "brd-red";  }?>" >
  <label for="inputMenu" class="form-label ft-16" ><?=$SNo ?> )   <?=$row_question['question']; ?></label><br>
  <label for="inputMenu" class="form-label answer-label" ><b> <?=$Answers; ?> </b></label>
</div>

</div>
</div>
<? }  ?>
<? if(mysqli_num_rows($select_status) >> 0){
$row_status = mysqli_fetch_array($select_status);
?>
<hr/>
<div class="col-md-6  p-5" >

  <div class="row" >
<div class="col-md-12 mar-dis <? if($Answers ==''){ echo "brd-red";  }?>" >
  <label for="inputMenu" class="form-label ft-16" >Clarothon Certificate</label><br>
  <label for="inputMenu" class="form-label answer-label" ><b> <a href="uploads/<?=$row_status['clarothon_certificate']; ?>" target="_blank"><img src="assets/images/Our/pdf.png" width="50px;"></a> </b></label>
</div>
</div>
</div>
<div class="col-md-6  p-5" >
  <div class="row" >
<div class="col-md-12 mar-dis <? if($Answers ==''){ echo "brd-red";  }?>" >
  <label for="inputMenu" class="form-label ft-16" >What’s your position before joining FMC?</label><br>
  <label for="inputMenu" class="form-label answer-label" ><b> <?=$row_status['before_positions']; ?> </b></label>
</div>
</div>
</div>
<div class="col-md-6  p-5" >
  <div class="row" >
<div class="col-md-12 mar-dis <? if($Answers ==''){ echo "brd-red";  }?>" >
  <label for="inputMenu" class="form-label ft-16" >What’s your current position?</label><br>
  <label for="inputMenu" class="form-label answer-label" ><b> <?=$row_status['after_positions']; ?> </b></label>
</div>
</div>
</div>
<? } ?>
<?
}
else{ ?>
<div class="col-md-8 mar-t-5 p-5">
  <? echo "No Records Found!!"; ?>
</div>
<? }

?>
</div><? } else { 
$sql1=mysqli_query($conn,"SELECT f.id, f.mobile, r.name FROM form_answer f JOIN ( SELECT mobile, MAX(id) as max_id FROM form_answer WHERE type = 'Sweet Spotter' and status=1 GROUP BY mobile ) latest ON f.id = latest.max_id LEFT JOIN registration r ON f.mobile = r.phone_number ORDER BY f.id DESC"); 
if(mysqli_num_rows($sql1) >> 0){
?> 
<div class="row">
<? 
$SNo1=0;
while($row_client_list = mysqli_fetch_array($sql1)){
$SNo1=$SNo1+1;
?> 
<div class="col-md-3" >
<div class="row" >
<a href="sweet-spotter.php?mobile=<?=$row_client_list['mobile']; ?>" >
<div class="col-md-12 client-box mar-dis" >
<p for="inputMenu" class="form-label text-white ft-16" ><?=$row_client_list['name']; ?></p>
<p for="inputMenu" class="form-label text-white" ><?=$row_client_list['mobile']; ?> </p>
</div>
</a>
</div>
</div>

<? } ?>
</div>
<? } } ?>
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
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
$UserDetails=mysqli_query($conn,"select * from registration where phone_number='$MobileNo'");
$row_userDetails = mysqli_fetch_array($UserDetails);

if(isset($_POST['Submit']))
{
if($Submit=='Submit')
{
foreach ($survey_question as $key) {
if($key != '4'){
$Answer = $_POST['survey'.$key];
$AnswerZone='';
}else{
if($_POST['others_zone'] !=''){
$AnswerZone = $_POST['others_zone'];
}else{
$AnswerZone='';
}
$Answer = $_POST['survey'.$key];
}
$insert_form=mysqli_query($conn,"insert into form_answer set type='Survey', q_no='$key', answer='$Answer', mobile='$MobileNo', others='$AnswerZone', status=1, created_datetime= '$currentTime'");
}
if($insert_form)
{
$msg = 'Survey Added Successfully';
header('Location:survey.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
if($Submit=='Update')
{
foreach ($survey_question as $key) {
if($key != '4'){
$Answer = $_POST['survey'.$key];
$AnswerZone='';
}else{
if($_POST['others_zone'] !=''){
$AnswerZone = $_POST['others_zone'];
}else{
$AnswerZone='';
}
$Answer = $_POST['survey'.$key];
}
$update_sweetspotter=mysqli_query($conn,"update form_answer set type='Survey', answer='$Answer', others='$AnswerZone',  created_datetime= '$currentTime' where q_no='$key' and mobile='$MobileNo'");
}
if($update_sweetspotter)
{

$msg = 'Survey Updated Successfully';
header('Location:survey.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
}
$sel_answer = mysqli_query($conn,"select id from form_answer where type='Survey' and mobile='$MobileNo'");
 ?>
<? if(mysqli_num_rows($sel_answer) == 0){ ?>
<style>
header{
display: none;
}
.sidebar-wrapper{
display: none;
}.page-wrapper{
margin: 0px;
}

.new-survey{
        justify-content: center !important;
}.border-primary{
border: unset !important;
}
footer{
display: none !important;
}
.survey-center{
text-align: center;
font-size: 30px;
text-decoration: underline;
}
.survey-border{
padding: 30px;
border: 1px solid #57628d;
box-shadow: 0px 4px 10px rgb(115 115 115 / 54%);
}
</style>
<? }else{ ?>
<style>
.surveymbl-d-none{
display:none
}
.border-primary{
border:unset !important;
}
.survey-logo{
display:none;
}
    
</style>
<? } ?>

<form action="#" class="form-clarity" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this)" name="form1">
<div class="row form-label">
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Successfully</h6>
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
<h6 class="mb-0 text-white">Error</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="col-xl-12 ">
<div class="card border-top border-0 border-4 border-primary" style="background: #0d0a2c !important;">
<div class="card-body p-5">
<div class="row g-3 new-survey mob-t-20">

<div class="col-md-6 surveymbl-d-none">
<div style="position: fixed;width: 50%;    left: -1px;
    top: 12%;">
<img src="assets/images/Our/survey2.png" style="width: 90%;margin:0 auto;display: block;">
</div>
</div>

<div class="col-md-6 survey-border" style="background-color: #392d48;
    background-image: linear-gradient(hsl(0deg 0% 100% / 12%) 1px, transparent 0), linear-gradient(90deg, hsl(0deg 0% 100% / 7%) 1px, #0d0a2c 0);
    background-size: 56px 56px;">
		<div class="mb-1 text-center survey-logo">
<img src="assets/images/Our/logo.png" style="width:100px;">
</div>
  <div class="row">
<? $sel_survey = mysqli_query($conn,"select * from form_question where type='Survey' order by q_no asc"); 

while($row_survey = mysqli_fetch_array($sel_survey)){
$QNo = $row_survey['q_no'];
$question = $row_survey['question'];
$example_answer = $row_survey['example_answer'];
$sel_answer2 = mysqli_query($conn,"select * from form_answer where type='Survey' and mobile='$MobileNo' and q_no='$QNo'");
$row_answer2 = mysqli_fetch_array($sel_answer2);
if(($row_survey['q_no'] ==1) || ($row_survey['q_no'] ==2) || ($row_survey['q_no'] ==3)){
$QType='Readonly';
if($row_survey['q_no'] ==1){
$QValue = $row_userDetails['name'];
}else if($row_survey['q_no'] ==2){
$QValue = $row_userDetails['email'];
}else{
$QValue = $row_userDetails['phone_number'];

}
}else{
$QType='';
$QValue='';
}

if($row_answer2['answer'] == ''){
$QAnswer = $QValue;
}else{
$QAnswer =	$row_answer2['answer'];
}

?>
<div class="col-md-12 col-msm-8 mar-b-10 mt-3">

 <? if($QNo !='6'){?>
  <label for="inputMenu" class="form-label fs-17"><?=$QNo; ?>.  <?=$question; ?></label><? }else { ?> 
<label for="inputMenu" class="form-label fs-17">6. Do you have GST number?</label>
  <? } ?>
  <input type="hidden" name="survey_question[]" value="<?=$QNo; ?>">
  <? if($QNo !='4' && $QNo !='5' && $QNo !='6'  && $QNo !='7'  && $QNo !='8'  && $QNo !='10' && $QNo !='14' ){?>
  <input type="text" class="form-control" name="survey<?=$QNo; ?>" value="<?=$QAnswer; ?>" <?=$QType; ?> required>
<? }else{ ?>
 <? if($QNo =='5' || $QNo =='8'){?>
<textarea  class="form-control"  name="survey<?=$QNo; ?>" rows="2" cols="50" required><?=$row_answer2['answer']; ?></textarea>
<? } ?>

<? if($QNo =='6'){?>
<div class="col-md-12">
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="Ssurvey<?=$QNo; ?>" id="status1" value="Yes" <? if($row_answer2['answer']  !='') { echo 'checked'; } ?> onclick="getgst(this.value);" required>
<label class="form-check-label" for="status1">Yes</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="Ssurvey<?=$QNo; ?>" id="status2" value="No" <? if($row_answer2['answer'] =='' && mysqli_num_rows($sel_answer) >> 0) { echo 'checked'; } ?>  onclick="getgst(this.value);" required>
<label class="form-check-label" for="status2">No</label>
</div>
<div class="mt-3" id="gstgrid" <? if($row_answer2['answer'] =='') { ?>style="display: none" <? } ?>>
<label for="inputMenu" class="form-label fs-17">6.1. Enter GST No</label>
<input type="text" class="form-control" name="survey<?=$QNo; ?>" id="gst_no" value="<?=$QAnswer; ?>" <?=$QType; ?>>
</div>
</div>
<? } ?>


<? if($QNo =='10'){?>
<div class="col-md-12">
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="estatus1" value="0 - 1" <? if($row_answer2['answer']  =='0 - 1') { echo 'checked'; } ?> required>
<label class="form-check-label" for="estatus1">0 - 1</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="estatus2" value="2 - 10" <? if($row_answer2['answer'] =='2 - 10') { echo 'checked'; } ?> required>
<label class="form-check-label" for="estatus2">2 - 10</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="estatus3" value="11 - 20" <? if($row_answer2['answer'] =='11 - 20') { echo 'checked'; } ?>  required>
<label class="form-check-label" for="estatus3">11 - 20</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="estatus4" value="21 - 50" <? if($row_answer2['answer'] =='21 - 50') { echo 'checked'; } ?>  required>
<label class="form-check-label" for="estatus4">21 - 50</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="estatus5" value="Above 50" <? if($row_answer2['answer'] =='Above 50') { echo 'checked'; } ?> required >
<label class="form-check-label" for="estatus5">Above 50 </label>
</div>
</div>
<? } ?>


<? if($QNo =='14'){?>
<div class="col-md-12">
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="sstatus1" value="Facebook" <? if($row_answer2['answer']  =='Facebook') { echo 'checked '; } ?> required>
<label class="form-check-label" for="sstatus1">Facebook</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="sstatus2" value="Instagram" <? if($row_answer2['answer'] =='Instagram') { echo 'checked '; } ?>required >
<label class="form-check-label" for="sstatus2">Instagram</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="sstatus3" value="Youtube" <? if($row_answer2['answer'] =='Youtube') { echo 'checked '; } ?> required>
<label class="form-check-label" for="sstatus3">Youtube</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="sstatus4" value="Friends" <? if($row_answer2['answer'] =='Friends') { echo 'checked '; } ?> required>
<label class="form-check-label" for="sstatus4">Friends</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="sstatus5" value="LinkedIn" <? if($row_answer2['answer'] =='LinkedIn') { echo 'checked '; } ?> required>
<label class="form-check-label" for="sstatus5">LinkedIn</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="sstatus6" value="Others" <? if($row_answer2['answer'] =='Others') { echo 'checked '; } ?> required>
<label class="form-check-label" for="sstatus6">Others</label>
</div>
</div>
<? } ?>

<? if($QNo =='7'){?>
<div class="col-md-12">
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="bstatus1" value="Service Business" <? if($row_answer2['answer']  =='Service Business') { echo 'checked'; } ?> required>
<label class="form-check-label" for="bstatus1">Service Business</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="bstatus2" value="Manufacturer" <? if($row_answer2['answer'] =='Manufacturer') { echo 'checked'; } ?> required >
<label class="form-check-label" for="bstatus2">Manufacturer</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="bstatus3" value="Trading Business" <? if($row_answer2['answer'] =='Trading Business') { echo 'checked'; } ?> required>
<label class="form-check-label" for="bstatus3">Trading Business</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="survey<?=$QNo; ?>" id="bstatus4" value="Planning a Business" <? if($row_answer2['answer'] =='Planning a Business') { echo 'checked'; } ?> required>
<label class="form-check-label" for="bstatus4">Planning a Business</label>
</div>
</div>
<? } ?>
<? if($QNo =='4'){?>
 <div class="col-md-12">
<select name="survey<?=$QNo; ?>" class="form-select" required style="border: 3px solid #fff;" onchange="getzone(this.value)">
<option value="" >Select Zone </option>
<option value="Chennai" <? if($row_answer2['answer']  =='Chennai') { echo 'selected'; } ?>>Chennai </option>
<option value="Coimbatore" <? if($row_answer2['answer']  =='Coimbatore') { echo 'selected'; } ?>>Coimbatore </option>
<option value="Salem" <? if($row_answer2['answer']  =='Salem') { echo 'selected'; } ?>>Salem </option>
<option value="Trichy" <? if($row_answer2['answer']  =='Trichy') { echo 'selected'; } ?>>Trichy </option>
<option value="Tirunelveli" <? if($row_answer2['answer']  =='Tirunelveli') { echo 'selected'; } ?>>Tirunelveli </option>
<option value="Madurai" <? if($row_answer2['answer']  =='Madurai') { echo 'selected'; } ?>>Madurai </option>
<option value="Other State" <? if($row_answer2['answer']  =='Other State') { echo 'selected'; } ?>>Other State </option>
<option value="Other Country" <? if($row_answer2['answer']  =='Other Country') { echo 'selected'; } ?>>Other Country </option>
</select>
<div class="mt-3" id="stategrid" <? if($row_answer2['answer'] != 'Other State' && $row_answer2['answer'] != 'Other Country'){?>style="display: none" <? } ?>>
	<label for="inputMenu" class="form-label fs-17">4.1. Enter State / Country Name</label>
  <input type="text" class="form-control" name="others_zone" id="others_zone" value="<?=$row_answer2['others']; ?>" <?=$QType; ?>>

 </div>
</div>
<? } } ?>

</div>
<? }  ?>
</div>
<div id="Add<?=$QNO; ?>">
<input type="submit" name="Submit" class="mt-3 btn btn-primary px-5 aling-cent"  value="<? if(mysqli_num_rows($sel_answer) >> 0){ echo "Update"; } else{ echo "Submit"; } ?>" ></div>
</div>



</div>
</div>
</div>
</div> 
</form>
<script>
function getzone(val){
if(val == 'Other State' || val == 'Other Country' ){
$("#stategrid").show();
$("#others_zone").attr("required", true);
}else{
$("#stategrid").hide();
$("#others_zone").val("");
$("#others_zone").removeAttr("required", true);
}
}
function getgst(val){
if(val == 'Yes'){
$("#gstgrid").show();
$("#gst_no").attr("required", true);
}else{
$("#gstgrid").hide();
$("#gst_no").val("");
$("#gst_no").removeAttr("required", true);
}
}
</script>
<?php
}
include 'template.php';
?>
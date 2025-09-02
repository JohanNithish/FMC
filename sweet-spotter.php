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

$sel_form_status = mysqli_query($conn,"select * from form_status where mobile='$MobileNo' and type='Sweet Spotter'");

if(isset($_POST['Submit']))
{
if($Submit=='Submit')
{
$sel_formanswerss = mysqli_query($conn,"select * from form_answer where mobile='$MobileNo' and type='Sweet Spotter'");
if(mysqli_num_rows($sel_formanswerss) == 0){
foreach ($sweet_question as $key) {
if($key != '10'){
$Answer = $_POST['sweetspot'.$key];
}else{
$Answer = $eco_systems;
}
$Answer = addslashes($Answer);
$insert_sweetspotter=mysqli_query($conn,"insert into form_answer set type='Sweet Spotter', q_no='$key', answer='$Answer', mobile='$MobileNo',  created_datetime= '$currentTime'");
}
if($insert_sweetspotter)
{
$msg = 'Sweet Spotter Added Successfully';
header('Location:sweet-spotter.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
}
if($Submit=='Update')
{
foreach ($sweet_question as $key) {
if($key != '10'){
$Answer = $_POST['sweetspot'.$key];
}else{
$Answer = $eco_systems;
}
$Answer = addslashes($Answer);
$update_sweetspotter=mysqli_query($conn,"update form_answer set type='Sweet Spotter', answer='$Answer', created_datetime= '$currentTime' where q_no='$key' and mobile='$MobileNo' and type='Sweet Spotter'");
}
if($update_sweetspotter)
{
$msg = 'Sweet Spotter Updated Successfully';
header('Location:sweet-spotter.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
}
$sel_sweet_answer = mysqli_query($conn,"select id from form_answer where type='Sweet Spotter' and mobile='$MobileNo'");
?>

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
<div class="col-md-12 mb-3">
<h4>SWEET SPOTTER <? if(mysqli_num_rows($sel_form_status) == 0){ ?><a href="sweet-spotter-admin.php" class="btn btn-danger flt-right sweeter-award">Apply for the Sweet Spotter Award</a><? } ?></h4>
</div>
<div class="card border-top border-0 border-4 border-primary bg-theme mbl-width-100">

<div class="card-body p-5">
<div class="row g-3 mob-t-20">

<div class="col-md-6">
<div class="row">
<? $sel_sweet = mysqli_query($conn,"select * from form_question where type='Sweet Spotter' order by q_no asc"); 
while($row_sweet = mysqli_fetch_array($sel_sweet)){
$QNo = $row_sweet['q_no'];
$question = $row_sweet['question'];
$example_answer = $row_sweet['example_answer'];
$sel_sweet_answer2 = mysqli_query($conn,"select * from form_answer where type='Sweet Spotter' and mobile='$MobileNo' and q_no='$QNo'");
$row_answer2 = mysqli_fetch_array($sel_sweet_answer2);
?>
<div class="col-md-12 col-msm-8 mar-b-10 mt-3">
<label for="inputMenu" class="form-label fs-17"><?=$QNo; ?>.  <?=$question; ?><? if($QNo !='10'){?><br><span class="color-red ft-13">(Ex: <?=$example_answer; ?>)</span><? } ?></label>
<input type="hidden" name="sweet_question[]" value="<?=$QNo; ?>">
<? if($QNo !='10'){?>

<textarea  class="form-control"  name="sweetspot<?=$QNo; ?>" rows="2" cols="50" placeholder="Answers.."  ><?=$row_answer2['answer']; ?></textarea><? }else{ ?>
<div class="col-md-12">

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="eco_systems" id="status1" value="Franchises" <? if($row_answer2['answer']  =='Franchises' || $row_answer2['answer'] =='') { echo 'checked'; } ?>>
<label class="form-check-label" for="status1">Franchises</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="eco_systems" id="status2" value="Online-Centric" <? if($row_answer2['answer'] =='Online-Centric') { echo 'checked'; } ?>>
<label class="form-check-label" for="status2">Online-Centric</label>
</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="eco_systems" id="status3" value="Branches" <? if($row_answer2['answer']  =='Branches') { echo 'checked'; } ?>>
<label class="form-check-label" for="status3">Branches</label>
</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="eco_systems" id="status4" value="Dealers" <? if($row_answer2['answer']  =='Dealers') { echo 'checked'; } ?>>
<label class="form-check-label" for="status4">Dealers</label>
</div>

</div>
<? } ?>
</div>
<? } ?>
</div>
<div id="Add<?=$QNO; ?>">
<input type="submit" name="Submit" class="mt-3 btn btn-primary px-5 "  value="<? if(mysqli_num_rows($sel_sweet_answer) >> 0){ echo "Update"; } else{ echo "Submit"; } ?>" >
<? if(mysqli_num_rows($sel_form_status) == 0){ ?><a href="sweet-spotter-admin.php" class="mt-3  btn btn-danger px-2  flt-right sweeter-award">Apply for the Sweet Spotter Award</a><? } ?>
</div>

</div>
</div>

</div>
</div>
</div> 
</form>

<?php
}
include 'template.php';
?>
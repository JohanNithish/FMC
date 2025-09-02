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
if(mysqli_num_rows($sel_form_status) >> 0){
header("Location:sweet-spotter.php");
}
if(isset($_POST['Submit']))
{
if($Submit=='Submit')
{

if(mysqli_num_rows($sel_form_status) == 0){
$filename1 = $_FILES['certificate']['name'];
$filesize1 = $_FILES['certificate']['size'];
if($filename1 != '')
{
$image_info1 = getimagesize($_FILES["certificate"]["tmp_name"]);
$image_width1 = $image_info1[0];
$image_height1 = $image_info1[1];
$ext1 = strtolower(substr(strrchr($filename1, "."), 1));
$image_size1 = ($filesize1 / 1024);
if($ext1 == 'jpg' or $ext1 == 'jpeg' or $ext1 == 'gif' or $ext1 == 'png' or $ext1 == 'pdf')
{
$path1 = time().'_'.str_replace(" ","_",$filename1);
$image_path1 = "adminln/uploads/certificate/".$path1;
$up_path1 = "certificate/".$path1;
copy($_FILES['certificate']['tmp_name'],$image_path1);
chmod($image_path1,0777);
$img_subqry = ", clarothon_certificate = '$up_path1'";
}
}
$before_position = addslashes($before_position);
$current_position = addslashes($current_position);

$insert_sweetspotter_status=mysqli_query($conn,"insert into form_status set type='Sweet Spotter', before_positions='$before_position', after_positions='$current_position', mobile='$MobileNo',  created_datetime= '$currentTime' $img_subqry");

if($insert_sweetspotter_status)
{
$Update_formSubmit = mysqli_query($conn,"update form_answer set status='1' where mobile='$MobileNo' and type='Sweet Spotter'");
$msg = 'Sweet Spotter Form Submitted Successfully';
header('Location:sweet-spotter.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}else{
$alert_msg = 'Already Submitted';

}
}

}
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
	<div class="col-md-12 mb-5">
 <h4><a href="sweet-spotter.php" class="btn btn-danger flt-right">Back</a></h4>
</div>
<div class="card border-top border-0 border-4 border-primary bg-theme">

<div class="card-body p-5">
<div class="row g-3 mob-t-20">

<div class="col-md-6 align-self-center">
  <div class="row">

<div class="col-md-12 col-msm-8 mar-b-10 mt-3">
<div class="form-check form-check-success">
<input class="form-check-input" type="checkbox" name="clarothon_check" value="1" id="flexCheckCheckedSuccess" onclick="getquestion(1);" required>
<label class="fs-17 form-check-label" for="flexCheckCheckedSuccess">
Have you completed the Clarothon?
</label> 
</div>
<div class="form-group mt-2 mb-2 clarothon_files">
<label class="form-label fs-17">Upload Clarothon Certificate</label>
<input type="file" name="certificate" class="form-control" required>
</div>
<input type="hidden" name="certificate_question" value="Clarothon Certificate">

</div>

<div class="col-md-12 col-msm-8 mar-b-10 mt-3">
<div class="form-check form-check-success">
<input class="form-check-input" type="checkbox" name="points_check" value="1" id="flexCheckCheckedSuccess3" onclick="getquestion(2);" required="">
<label class="fs-17 form-check-label" for="flexCheckCheckedSuccess3">
Have you filled each and every points in Sweet Spotter Form with inner conviction?
</label> 
</div>
<input type="hidden" name="points_question" value="Points Filled">
</div>

<div class="col-md-12 col-msm-8 mar-b-10 mt-3">
<div class="form-check form-check-success">
<input class="form-check-input" type="checkbox" name="fmcparts_check" value="1" id="flexCheckCheckedSuccess2" onclick="getquestion(3);" required="">
<label class="fs-17 form-check-label" for="flexCheckCheckedSuccess2">
Do you have a significant growth in your business after become a part of FMC?
</label> 
<div class="form-group mt-2 mb-2 part_fmc">
<label class="form-label fs-17">What’s your position before joining FMC?
</label>
<input type="text" name="before_position" class="form-control" required>
<input type="hidden" name="before_position_question" value="What’s your position before joining FMC?">

</div>
<div class="form-group mt-2 mb-2 part_fmc">
<label class="form-label fs-17">What’s your current position? (Please Explain In Detail)
</label>
<textarea class="form-control" name="current_position" required></textarea></div>
</div>
<input type="hidden" name="current_position_question" value="What’s your current position?">
</div>

</div>
<? $sel_sweetspotter = mysqli_query($conn,"select * from form_answer where type='Sweet Spotter' and mobile='$MobileNo' and answer !=''");
if(mysqli_num_rows($sel_sweetspotter) == 10){
?>
<div id="Add<?=$QNO; ?>">
<input type="submit" name="Submit" id="Submit" class="mt-3 btn btn-primary px-5 aling-cent"  value="Submit" disabled></div><? }else { ?>
<p class="color-red mt-1 text-center fs-17">Kindly fill in all 10 points. Please review each section to ensure every point is fully completed before submitting.
	<br><a href="sweet-spotter.php" class="mt-3 btn btn-danger ">Go to Sweet Spotter
 Form</a>

</p>
<? } ?>

</div>
<div class="col-md-6 align-self-center">
<iframe 
    width="560" 
    height="315" 
    src="https://www.youtube.com/embed/T_LNG2qCgGc" 
    title="YouTube video player" 
    frameborder="0" 
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
    allowfullscreen>
</iframe></div>
</div>
  
  </div>
  </div>
  </div> 
</form>
<script>
function getquestion(type){
if(type == 1){
if ($('#flexCheckCheckedSuccess').is(':checked')) {
$(".clarothon_files").show();
} else {
$(".clarothon_files").hide();
}}
if(type == 3){
if ($('#flexCheckCheckedSuccess2').is(':checked')) {
$(".part_fmc").show();
} else {
$(".part_fmc").hide();
}
}

// Check if all three checkboxes are checked
if ($('#flexCheckCheckedSuccess').is(':checked') && 
    $('#flexCheckCheckedSuccess3').is(':checked') && 
    $('#flexCheckCheckedSuccess2').is(':checked')) {
  $("#Submit").removeAttr("disabled"); 
} else {
  $("#Submit").attr("disabled", "disabled"); 
}
}

</script>
<?php
}
include 'template.php';
?>
<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$tmobile = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Type=$_GET['type'];
if($Type ==''){
header("Location:home.php");
}
if($Submit=='Save')
{
$tot_count = 0;
$countquestion = count($question);

for($i=0; $i<$countquestion; $i++)
{
$Question=addslashes($question[$i]);
$Answer=addslashes($answer[$i]);

$insert_information=mysqli_query($conn,"INSERT INTO about set type = '$Type', mobile = '$tmobile', question='$Question', answer='$Answer', created_datetime='$currentTime'");
}
if($insert_information)
{
$msg = 'Information Added Successfully';

header('Location:list-loan.php?msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_information = mysqli_query($conn,"delete from about where type = '$Type' and  mobile = '$tmobile'");

$tot_count = 0;
$countquestion = count($question);

for($i=0; $i<$countquestion; $i++)
{
$Question=addslashes($question[$i]);
$Answer=addslashes($answer[$i]);
$Market_need=addslashes($market_need[$i]);

$update_information=mysqli_query($conn,"INSERT INTO about set  type = '$Type', mobile = '$tmobile', question='$Question', Answer='$Answer', created_datetime='$currentTime'");

}
if($update_information)
{
$msg = 'Information Updated Successfully';
header('Location:list-loan.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}
$sel_values=mysqli_query($conn,"select * from about where 1=1 and  type = '$Type' and mobile='$tmobile' order by id asc"); 
$CountAbout = mysqli_num_rows($sel_values); 
?>
<body >
<form action="#" method="post" enctype="multipart/form-data" name="form1">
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
<div class="row justify-content-center">
<div class="col-xl-8 wow fadeInUp">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title justify-space-between d-flex align-items-center">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </span></h5>
<a href="list-loan.php" class="btn btn-danger">Back</a>
</div>
<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($CountAbout =='0') { ?>
<div class="row g-2 mt-1">
<div class="col-md-12 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">Question</label>
</div>
<div class="col-md-12 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">Answer</label>
</div>

</div>

<? $sel_question = mysqli_query($conn,"select * from information where status =1 ");
$SNo=0;
while($row_info = mysqli_fetch_array($sel_question)){
$SNo = $SNo+1;
$Question = $row_info['question'];
$Url = $row_info['url'];
?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-12 col-ms-68">
<p class="mb-1 d-flex"><?=$SNo; ?> ) <?=$Question; ?> <? if($Url !=''){?><a href="<?=$Url; ?>" target="_blank"><i class="lni lni-youtube youtube-icon"></i></a><? } ?></p>
<input type="hidden" class="form-control" id="question1" name="question[]"  value="<?=$Question; ?>" placeholder="Question" required>
</div>
<div class="col-md-12 col-ms-22 mb-2" >
<input type="text" class="form-control"  id="answer1" name="answer[]" placeholder="Answer" required>
</div>
</div>


<?} } else { ?>

<div class="row g-2 mt-1">
<div class="col-md-12 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">Question</label>

</div>
<div class="col-md-12 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Answer</label>

</div>


</div>
<? 
$SNo = 0;
while($row_information=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1; 
$question=$row_information['question'];
$answer=$row_information['answer'];
$market_need=$row_information['market_need'];
$sel_question_video = mysqli_query($conn,"select * from information where question = '$question'");

$row_url = mysqli_fetch_array($sel_question_video);
$Url = $row_url['url'];

?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-12 col-ms-68">
<p class="mb-1 d-flex"><?=$SNo; ?> ) <?=$question; ?>
<? if($Url !=''){?>
 <a href="<?=$Url; ?>" target="_blank"><i class="lni lni-youtube youtube-icon"></i></a><? } ?>

</p>
<input type="hidden" class="form-control" id="question" name="question[]" value="<?=$row_information['question']; ?>" placeholder="Passion" >
</div>
<div class="col-md-12 col-ms-22 mb-2">
<input type="text" class="form-control" id="answer" name="answer[]" value="<?=$answer; ?>"  placeholder="Excellence" >
</div>

</div>
<? } } ?>
</div>
</div>
<!-- export-shiping.php -->
<div class="col-12 ">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($CountAbout >> 0) {   echo  "Update"; } else echo "Save";?>" >
</div> 
</div>
</div></div></div></div></div>
</form>

<?php

}

include 'template.php';

?>
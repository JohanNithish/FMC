<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$tmobile = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$edit=$_GET['edit'];
$view=$_POST['activity_date'];
$editdate=$_GET['editdate'];
if($view==''){
  $sel_date=$currentDate;
}
else{
  $sel_date=$view;
}
if($Submit=='Save')
{
$tot_count = 0;
$countwhat = count($activity);

for($i=0; $i<$countwhat; $i++)
{
$Activity=addslashes($activity[$i]);
$insert_Activity=mysqli_query($conn,"INSERT INTO fortuner_visualization set mobile='$tmobile', activity_date='$currentDate', activity='$Activity', created_datetime='$currentTime'");
}
if($insert_Activity)
{
$msg = 'Activities Added Successfully';

header('Location:fortuner-visualization.php?editdate='.$activity_date.'&msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_Activity = mysqli_query($conn,"delete from fortuner_visualization where activity_date='$currentDate' and  mobile = '$tmobile'");

$tot_count = 0;
$countwhat = count($activity);
for($i=0; $i<$countwhat; $i++)
{
$Activity=addslashes($activity[$i]);
$update_Activity=mysqli_query($conn,"INSERT INTO fortuner_visualization set mobile='$tmobile', activity_date='$currentDate', activity='$Activity', created_datetime='$currentTime'");
}
if($update_Activity)
{
$msg = 'Activities Updated Successfully';
header('Location:fortuner-visualization.php?editdate='.$edit.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}
}
$sel_activity=mysqli_query($conn,"select * from fortuner_visualization where 1=1 and  activity_date = '$sel_date' and mobile='$tmobile' order by id asc"); 
$Countactivity = mysqli_num_rows($sel_activity); 
?>
<style type="text/css">
	input[type=date] {
	 border-radius: unset;
    padding: 0.375rem 0.75rem;
text-align: unset;
    border-radius: 7px;
    border-bottom: 1px solid #7aa5fc !important;
    border-top: 0px solid #7aa5fc !important;
    border-left: 0px solid #7aa5fc !important;
    border-right: 0px solid #7aa5fc !important;
    padding: 5px 0px;
    text-align: center;
    background: #0000;
    color: #fff;
    color-scheme: dark;
}

</style>
<body onload="get_date('<?=$sel_date; ?>');">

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
<div class="col-xl-8  wow fadeInUp">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center justify-space-between">
  <h5 class="mb-2 text-uppercase">ADD Fortuner Visualization</span>  <span class="form-label mt-20 mb-0 fs-22">(<?=date("d-m-Y", strtotime($currentDate)); ?>)</span></h5>
  <? if($edit!=''){?>
  <a class="btn btn-danger" href="fortuner-visualization.php">Back</a>
<?}elseif($Countactivity >>0 && $sel_date==$currentDate){?>
<a class="btn btn-primary" href="fortuner-visualization.php?edit=edit">Edit</a>
<?}?>
</div>
<!-- <form action="fortuner-visualization.php" method="post">
<div class="d-flex align-items-center gap-2 ">
<input type="date" name="activity_date"  class="form-data mb-0" max="<?=$currentDate;?>" value="<?=$sel_date; ?>" onchange="get_date(this.value)"<? if($edit!=''){echo "disabled";} ?>> 
<div class="">
<button type="submit" class="btn btn-success">View</button>
</div>
</div>
</form> -->
<hr/>
<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row g-3 ">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($Countactivity =='0' && $currentDate==$sel_date ) { ?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-11 col-ms-22">

<label class="form-label mt-20 mb-0">List Activities</label>

</div>

<div class="col-md-1 col-ms-10" id="action_titile">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>

<div class="row g-2 mt-1" id="output_list">
<div class="col-md-11 col-ms-22">
<input type="text" class="form-control"   id="activity1" name="activity[]" placeholder="Activity" required>
</div>

<div class="col-md-1 col-ms-10 d-flex gap-2">
<div class="col-md-6 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>
<div class="col-md-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>
</div>
</div>
<div id="output" class="row g-2 mt-1"></div>
</div>
<div class="col-12 mt-2" id="btn-action">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="Save"  >
</div>

<? } 
 elseif($edit =='edit') { ?>

<div class="row g-2 mt-1">

<div class="col-md-11 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Idea's</label>

</div>
<!-- <div class="col-md-1 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>  -->
</div>
<? 
$SNo = 0;
while($row_activity=mysqli_fetch_array($sel_activity))
{ 
$SNo = $SNo + 1; 
$activity=$row_activity['activity'];

?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-11 col-ms-22">
<input type="text" class="form-control" id="activity<?=$SNo?>" name="activity[]" value="<?=$activity; ?>"    placeholder="Activity" required>
</div>
<div class="col-md-1 col-ms-10 d-flex gap-2">
<div class="col-md-6 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>
<div class="col-md-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>
</div>
</div>

<? } ?></div><div class="col-12 mt-2" >
<input type="submit" name="Submit" class="btn btn-primary px-5" value="Update"  >
</div><? } elseif($Countactivity !='0') { ?>

<div class="table-responsive mt-3">


<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Idea's</th>

</tr> 
</thead>
<tbody>

<? 
$SNo = 0;
while($row_activity=mysqli_fetch_array($sel_activity))
{ 
$SNo = $SNo + 1; 
$activity=$row_activity['activity'];

?>
<tr>
<td>
<?=$activity;?>
</td>
</tr>

<? } ?>
</tbody>
</table>
</div>
</div>
<!-- <div class="col-12 mt-2" >
<input type="submit" name="Submit" class="btn btn-primary px-5" value="Update"  >
</div> -->


<?} else{echo "<div class=\"mt-3\">No Records Found!!</div>";}?>

 
</div></div></div></div>
</form>
<script src="assets/js/addmore.js"></script>
<script>
var scntDiv = $("#frm_scents");
var i = $("[id=p_scents]").length + 1;
if(i==2){
    $('.spc_remove').hide();
  }
function addBtn() {
if(i==2){
    $('.spc_remove').show();
  }
$(
'<div class="row g-3 mt-1" id="p_scents"><div class="col-md-11 col-ms-22"><input type="text" class="form-control"  id="activity(' +
i +
')"name="activity[]" placeholder="Activity" required></div><div class="col-md-1 col-ms-10 d-flex gap-2"><div class="col-md-6 col-ms-10 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a></div><div class="col-md-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div></div>'
).appendTo(scntDiv).find('input:first').focus();
i++;
return false;
}

function removeCont(_this) {
if(i==3){
  $('.spc_remove').hide();
}
if (i > 1) {
$(_this).parent().parent().remove();
i--;
}
}
</script> 
<?php

}

include 'template.php';

?>
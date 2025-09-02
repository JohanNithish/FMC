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
if($Submit=='Add')
{
$tot_count = 0;
$counttopic = count($topic);

for($i=0; $i<$counttopic; $i++)
{
$Topic=addslashes($topic[$i]);
$Ratting=addslashes($ratting[$i]);
if($Topic !='' && $Ratting !=''){
$insert_wob=mysqli_query($conn,"INSERT INTO wob set type = '$Type', mobile = '$tmobile', topic='$Topic', ratting='$Ratting', created_datetime='$currentTime'");
}
}
if($insert_wob)
{
$msg = 'Topic Added Successfully';
if($Type == 'Crystal Clear Clarity' || $Type == 'System' || $Type == 'Personal Branding'){
header('Location:list-crystal.php?type='.$Type.'&msg='.$msg);
}else if($Type == 'Eco System' || $Type == 'Branding'){
header('Location:list-ecosystem.php?msg='.$msg);
}
else if($Type == 'Operation' || $Type == 'Marketing' || $Type == 'Finance' || $Type == 'HR'){
header('Location:list-operation.php?msg='.$msg);
}
else{
header('Location:list-wol.php?msg='.$msg);
}
}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}


if($Submit=='Update')
{
$del_operation = mysqli_query($conn,"delete from wob where type = '$Type' and mobile = '$tmobile'");
$tot_count = 0;
$counttopic = count($topic);

for($i=0; $i<$counttopic; $i++)
{
$Topic=addslashes($topic[$i]);
$Ratting=addslashes($ratting[$i]);
if($Topic !='' && $Ratting !=''){
$update_wob=mysqli_query($conn,"INSERT INTO wob set  type = '$Type', mobile = '$tmobile', topic='$Topic', ratting='$Ratting', created_datetime='$currentTime'");
}
}
if($update_wob)
{
$msg = 'Topic Updated Successfully';
if($Type == 'Crystal Clear Clarity' || $Type == 'System' || $Type == 'Personal Branding'){
header('Location:list-crystal.php?type='.$Type.'&msg='.$msg);
}else if($Type == 'Eco System' || $Type == 'Branding'){
header('Location:list-ecosystem.php?msg='.$msg);
}
else if($Type == 'Operation' || $Type == 'Marketting' || $Type == 'Finance' || $Type == 'HR'){
header('Location:list-operation.php?msg='.$msg);
}
else{
header('Location:list-wol.php?msg='.$msg);
}
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}

$sel_values=mysqli_query($conn,"select * from wob where 1=1 and  type = '$Type' and mobile='$tmobile' order by id asc"); 
$CountWob = mysqli_num_rows($sel_values); 
?>

<body >
<form action="#" method="post" enctype="multipart/form-data" name="form1">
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
<div class="row ">
<div class="col-xl-2 "></div>
<div class="col-xl-6 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </span></h5>
<hr/>
</div>
<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($CountWob =='0') { ?>
<div class="row g-2 mt-1" id="p_scents">

<div class="col-md-8">
<label for="inputLastName" class="form-label mt-20 mb-20">Topic</label>
<input type="text" class="form-control" id="topic1" name="topic[]" placeholder="Topic" required>
</div>
<div class="col-md-2">
<label for="inputLastName" class="form-label mt-20 mb-20">Nos</label>
<input type="number" class="form-control" min="1" max="10"  id="ratting1" name="ratting[]" placeholder="Nos" required>
</div>

<div class="col-md-2">
<label for="inputtext" class="form-label mt-20 mb-20">Action</label>
<a type="button" id="addScnt"  style="width: 100%" ><img src="assets/images/Our/plus2.png" width="35px;"> </a>

</div>
</div>
<? } else { ?>

<div class="row g-2 mt-1">
<div class="col-md-8">
<label for="inputLastName" class="form-label mt-20 mb-0">Topic</label>

</div>
<div class="col-md-2">
<label for="inputLastName" class="form-label mt-20 mb-0">Nos</label>

</div>

<div class="col-md-2">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>
<? 
$SNo = 0;
while($row_wob=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1; 
?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-8">
<input type="text" class="form-control" id="topic" name="topic[]" value="<?=$row_wob['topic']; ?>" placeholder="Topic" required>
</div>
<div class="col-md-2">
<input type="number" class="form-control"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" id="ratting" name="ratting[]" value="<?=$row_wob['ratting']; ?>" min="1" max="10" placeholder="Nos" required>
</div>
<? if($SNo == 1){ ?>
<div class="col-md-2">
<a type="button" id="addScnt"  style="width: 100%" ><img src="assets/images/Our/plus2.png" width="35px;"> </a></div>
<? } else { ?>
<div class="col-md-2" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>
<? } ?>
</div>
<? } } ?>
</div>
</div>
<!-- export-shiping.php -->
<div class="col-12 ">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($CountWob >> 0) {   echo  "Update"; } else echo "Add";?>" >
</div> 
</div>
</div></div></div></div></div>
</form>
<script src="assets/js/addmore.js"></script>
<script>
var scntDiv = $("#frm_scents");
var i = $("[id=p_scents]").length + 1;
$(function() {
$("#addScnt").click(function() {

$(
'<div class="row g-3 mt-1" id="p_scents"><div class="col-md-8"><input type="text" class="form-control" id="topic(' +
i +
')"name="topic[]" placeholder="Topic" required></div><div class="col-md-2"><input type="number" class="form-control" min="1" max="10" id="ratting(' +
i +
')"name="ratting[]" placeholder="Nos" required></div><div class="col-md-2" id="remScnt" onclick="removeCont(this);"><a type="button" style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div></div>'
).appendTo(scntDiv);
i++;
return false;
});
});

function removeCont(_this) {
if (i > 1) {
$(_this).parent().remove();
i--;
}
}

</script>  
<script>


</script> 
<?php

}

include 'template.php';

?>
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
$del_operation = mysqli_query($conn,"delete from wob where type = '$Type' and category = '' and mobile = '$tmobile'");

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
else if($Type == 'Operation' || $Type == 'Marketing' || $Type == 'Finance' || $Type == 'HR'){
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

$sel_values=mysqli_query($conn,"select * from wob where 1=1 and  type = '$Type' and category='' and mobile='$tmobile' order by id asc"); 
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

<div class="col-xl-6 ">
<div class="card bg-theme border-top border-0 border-4 border-primary wow fadeInUp">
<div class="card-body p-5">
<div class="card-title d-flex justify-space-between align-items-center">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </span></h5>
<a href="javascript:;" onclick="parent.history.back();" class="btn btn-danger">Back</a>
</div>
<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($CountWob =='0') { ?>
<div class="row g-2 mt-1">
<div class="col-md-8 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">Topic</label>

</div>
<div class="col-md-2 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Nos</label>

</div>

<div class="col-md-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">

<div class="col-md-8 col-ms-68">
<input type="text" class="form-control" id="topic1" name="topic[]" placeholder="Topic" required>
</div>
<div class="col-md-2 col-ms-22">
<select name="ratting[]" class="form-select" id="ratting" required>
	<option value="">Nos</option>
	<?for($i=0;$i<=10;$i++){?>
	<option value="<?=$i;?>"><?=$i;?></option>
	<?}?>
</select></div>

<div class="col-md-1 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>

<div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>

</div>
<? } else { ?>

<div class="row g-2 mt-1">
<div class="col-md-8 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">Topic</label>

</div>
<div class="col-md-2 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Nos</label>

</div>

<div class="col-md-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>
<? 
$SNo = 0;
while($row_wob=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1; 
$topic=$row_wob['topic'];
$ratting=$row_wob['ratting'];

$sel_system=mysqli_query($conn,"select count(*) as TotalRows, COALESCE(sum(ratting),0) as TotalSystemRatting from wob where 1=1 and type='$Type' and category='$topic' and mobile='$tmobile' order by id asc"); 
$rowsystem = mysqli_fetch_array($sel_system);
$CountSystemt = $rowsystem['TotalRows'];
$TotalSysemtRatting = $rowsystem['TotalSystemRatting'];
if($CountSystemt >> 0){
$System_ratting = round($TotalSysemtRatting/$CountSystemt,2);
$ratting = $System_ratting;

}else{
$System_ratting=$ratting;	
$ratting = $System_ratting;
}

?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-8 col-ms-68">
<input type="text" class="form-control" id="topic" name="topic[]" value="<?=$row_wob['topic']; ?>" placeholder="Topic" required>
</div>
<div class="col-md-2 col-ms-22">
	<? if($CountSystemt>>0){ ?><input type="number" class="form-control bg-themr-dark" name="ratting[]" value="<?=$System_ratting;?>" readonly><? }else{ ?>
<select name="ratting[]" class="form-select" id="ratting" required>
	<option value="">Nos</option>
	<?for($i=0;$i<=10;$i++){?>
	<option value="<?=$i;?>" <?if($i==$System_ratting){echo"selected";}?> ><?=$i;?></option>
	<?}?>
</select><?}?>
</div>

<div class="col-md-1 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>
<? if($CountSystemt==0){ ?>
<div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>
<? } ?>
</div>
<? } } ?>
</div>
</div>
<!-- export-shiping.php -->
<div class="col-12 ">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($CountWob >> 0) {   echo  "Update"; } else echo "Save";?>" >
</div> 
</div>
</div></div></div></div></div>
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
'<div class="row g-3 mt-1" id="p_scents"><div class="col-md-8 col-ms-68"><input type="text" class="form-control" id="topic(' +
i +
')"name="topic[]" placeholder="Topic" required></div><div class="col-md-2 col-ms-22"><select name="ratting[]" class="form-select" id="ratting('+i+')" required><option value="">Nos</option><?for($i=0;$i<=10;$i++){?><option value="<?=$i;?>" ><?=$i;?></option><?}?></select></div><div class="col-md-1 col-ms-10 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a></div><div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button" style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div></div>'
).appendTo(scntDiv).find('input:first').focus();

i++;
return false;
}

function removeCont(_this) {
if(i==3){
	$('.spc_remove').hide();
}
if (i > 1 ) {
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
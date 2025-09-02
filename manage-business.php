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
$countwhat = count($what);

for($i=0; $i<$countwhat; $i++)
{
$What=addslashes($what[$i]);
$From=addslashes($from[$i]);
$To=addslashes($to[$i]);
$Years=addslashes($years[$i]);
$Why_you_quit=addslashes($why_you_quit[$i]);

$insert_business=mysqli_query($conn,"INSERT INTO about set type = '$Type', mobile = '$tmobile', what='$What', about_from='$From', about_to='$To', years='$Years',  why_you_quit='$Why_you_quit',  created_datetime='$currentTime'");

}
if($insert_business)
{
$msg = 'Business Added Successfully';

header('Location:list-education.php?msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_business = mysqli_query($conn,"delete from about where type = '$Type' and  mobile = '$tmobile'");

$tot_count = 0;
$countwhat = count($what);

for($i=0; $i<$countwhat; $i++)
{

$What=addslashes($what[$i]);
$From=addslashes($from[$i]);
$To=addslashes($to[$i]);
$Years=addslashes($years[$i]);
$Why_you_quit=addslashes($why_you_quit[$i]);

$update_business=mysqli_query($conn,"INSERT INTO about set  type = '$Type', mobile = '$tmobile', what='$What', about_from='$From', about_to='$To',  years='$Years',  why_you_quit='$Why_you_quit', created_datetime='$currentTime'");

}
if($update_business)
{
$msg = 'Business Updated Successfully';
header('Location:list-education.php?msg='.$msg);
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
<div class="row  justify-content-center">
<div class="col-xl-12 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title justify-space-between d-flex align-items-center">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </span></h5>
<a href="list-education.php" class="btn btn-danger">Back</a>
</div>
<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($CountAbout =='0') { ?>
<div class="row g-2 mt-1">
<div class="col-md-1 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">From</label>

</div>
<div class="col-md-1 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">To</label>

</div>
<div class="col-md-2 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">Years / Months</label>

</div>
<div class="col-md-3 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">What</label>

</div>
<div class="col-md-4 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Why you Quit
</label>

</div>

<div class="col-md-1 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">

<div class="col-md-1 col-ms-68">
<input type="number" class="form-control" id="from1" name="from[]" placeholder="From" required>
</div>
<div class="col-md-1 col-ms-22">
<input type="number" class="form-control" min="1" id="to1" name="to[]" placeholder="To" required>
</div>

<div class="col-md-2 col-ms-22">
<input type="text" class="form-control"  id="years1" name="years[]" placeholder="Years" required>
</div>

<div class="col-md-3 col-ms-22">
<input type="text" class="form-control"   id="what1" name="what[]" placeholder="What" required>
</div>

<div class="col-md-4 col-ms-22">
<input type="text" class="form-control"   id="why_you_quit1" name="why_you_quit[]" placeholder="Why you Quit" required>
</div>

<div class="col-md-1 col-ms-10 d-flex gap-2">
<div class="col-md-6 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>
<div class="col-md-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>
</div>
</div>
<? } else { ?>

<div class="row g-2 mt-1">
<div class="col-md-1 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">From</label>

</div>
<div class="col-md-1 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">To</label>

</div>
<div class="col-md-2 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">Years / Months</label>

</div>
<div class="col-md-3 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">What</label>

</div>


<div class="col-md-4 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Why you Quit</label>

</div>

<div class="col-md-1 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>
<? 
$SNo = 0;
while($row_education=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1; 
$from=$row_education['about_from'];
$to=$row_education['about_to'];
$what=$row_education['what'];
$years=$row_education['years'];
$why_you_quit=$row_education['why_you_quit'];
?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-1 col-ms-68">
<input type="number" class="form-control" id="from" name="from[]" value="<?=$row_education['about_from']; ?>" placeholder="From" required>
</div>
<div class="col-md-1 col-ms-22">
<input type="number" class="form-control" id="to" name="to[]" value="<?=$to; ?>" min="1"   placeholder="To" required>
</div>
<div class="col-md-2 col-ms-22">
<input type="text" class="form-control" id="years" name="years[]" value="<?=$years; ?>"    placeholder="Years" required>
</div>
<div class="col-md-3 col-ms-22">
<input type="text" class="form-control" id="what" name="what[]" value="<?=$what; ?>"    placeholder="To" required>
</div>
<div class="col-md-4 col-ms-22">
<input type="text" class="form-control" id="what" name="why_you_quit[]" value="<?=$why_you_quit; ?>"    placeholder="Why you Quit" required>
</div>
<div class="col-md-1 col-ms-10 d-flex gap-2">
<div class="col-md-6 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>
<div class="col-md-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>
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
'<div class="row g-3 mt-1" id="p_scents"><div class="col-md-1 col-ms-68"><input type="number" class="form-control" id="from(' +
i +
')"name="from[]" placeholder="From" required></div><div class="col-md-1 col-ms-22"><input type="number" class="form-control" min="1" id="to(' +
i +
')"name="to[]" placeholder="To" required></div><div class="col-md-2 col-ms-22"><input type="text" class="form-control"  id="years(' +
i +
')"name="years[]" placeholder="Years" required></div><div class="col-md-3 col-ms-22"><input type="text" class="form-control"  id="what(' +
i +
')"name="what[]" placeholder="What" required></div><div class="col-md-4 col-ms-22"><input type="text" class="form-control"  id="why_you_quit(' +
i +
')"name="why_you_quit[]" placeholder="Why you Quit" required></div><div class="col-md-1 col-ms-10 d-flex gap-2"><div class="col-md-6 col-ms-10 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a></div><div class="col-md-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div></div>'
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
<script>


</script> 
<?php

}

include 'template.php';

?>
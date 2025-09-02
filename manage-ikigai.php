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
$ikigai=$_GET['ikigai'];
if($ikigai=='Excellence'){
$subqury=" and excellence!=''";
}
elseif($ikigai=='Market Need'){
$subqury=" and market_need!=''";
}else{
$subqury=" and passion!=''";	
$ikigai='Passion';
}

if($Type ==''){
header("Location:home.php");
}
if($Submit=='Save')
{
$tot_count = 0;
if($market_need!=''){
$countmarket_need = count($market_need);
}elseif($excellence!=''){
	$countmarket_need = count($excellence);
}
elseif($passion!=''){
	$countmarket_need = count($passion);
}

for($i=0; $i<$countmarket_need; $i++)
{
$Passion=addslashes($passion[$i]);
$Excellence=addslashes($excellence[$i]);
$Market_need=addslashes($market_need[$i]);
$insert_ikigai=mysqli_query($conn,"INSERT INTO about set type = '$Type', mobile = '$tmobile', passion='$Passion', excellence='$Excellence', market_need='$Market_need', created_datetime='$currentTime'");

}
if($insert_ikigai)
{
$msg = 'Ikigai Added Successfully';
header('Location:list-ikigai.php?msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_ikigai = mysqli_query($conn,"delete from about where type = '$Type' and  mobile = '$tmobile' $subqury");

$tot_count = 0;
if($market_need!=''){
$countmarket_need = count($market_need);
}elseif($excellence!=''){
	$countmarket_need = count($excellence);
}
elseif($passion!=''){
	$countmarket_need = count($passion);
}
for($i=0; $i<$countmarket_need; $i++)
{
$Passion=addslashes($passion[$i]);
$Excellence=addslashes($excellence[$i]);
$Market_need=addslashes($market_need[$i]);


$update_ikigai=mysqli_query($conn,"INSERT INTO about set  type = '$Type', mobile = '$tmobile', passion='$Passion', excellence='$Excellence', market_need='$Market_need', created_datetime='$currentTime'");

}
if($update_ikigai)
{
$msg = 'Ikigai Updated Successfully';
header('Location:list-ikigai.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}
$sel_values=mysqli_query($conn,"select * from about where 1=1 and  type = '$Type' and mobile='$tmobile' $subqury  order by id asc"); 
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
<div class="col-xl-6 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex justify-space-between align-items-center">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> <small class="text-capitalize">(<?=$ikigai; ?>)</small></span></h5>
<a href="list-ikigai.php" class="btn btn-danger">Back</a>
</div>
<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($CountAbout =='0') { ?>
<div class="row g-2 mt-1">
<? if($ikigai=='Passion'){?>
<div class="col-md-10 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">Passion</label>
</div>
<?}  if($ikigai=='Excellence'){?>
<div class="col-md-10 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">Excellence</label>
</div>
<? } if($ikigai=='Market Need'){?>
<div class="col-md-10 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Market Need</label>
</div>
<? } ?>
<div class="col-md-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">
<? if($ikigai=='Passion'){?>
<div class="col-md-10 col-ms-68">
<input type="text" class="form-control" id="passion1" name="passion[]" placeholder="Passion" required>
</div>
<?}  if($ikigai=='Excellence'){?>
<div class="col-md-10 col-ms-22">
<input type="text" class="form-control" min="1" id="excellence1" name="excellence[]" placeholder="Excellence" required>
</div>
<?}  if($ikigai=='Market Need'){?>
<div class="col-md-10 col-ms-22">
<input type="text" class="form-control" min="1" id="market_need1" name="market_need[]" placeholder="Market Need" required>
</div>
<?}?>
<div class="col-md-1 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>

<div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>
</div>
<? } else { ?>

<div class="row g-2 mt-1">
	<? if($ikigai=='Passion'){?>
<div class="col-md-10 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0">Passion</label>
</div>
<?} if($ikigai=='Excellence'){?>
<div class="col-md-10 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Excellence</label>
</div>
<?} if($ikigai=='Market Need'){?>
<div class="col-md-10 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Market Need</label>

</div>
<?}?>
<div class="col-md-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>
<? 
$SNo = 0;
while($row_ikigai=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1; 
$passion=$row_ikigai['passion'];
$excellence=$row_ikigai['excellence'];
$market_need=$row_ikigai['market_need'];

?>
<div class="row g-2 mt-1" id="p_scents">
	<? if($ikigai=='Passion'){?>
<div class="col-md-10 col-ms-68">
<input type="text" class="form-control" id="passion" name="passion[]" value="<?=$row_ikigai['passion']; ?>" placeholder="Passion" >
</div>
<?} if($ikigai=='Excellence'){?>
<div class="col-md-10 col-ms-22">
<input type="text" class="form-control" id="excellence" name="excellence[]" value="<?=$excellence; ?>" min="1"   placeholder="Excellence" >
</div>
<?} if($ikigai=='Market Need'){?>
<div class="col-md-10 col-ms-22">
<input type="text" class="form-control" id="market_need" name="market_need[]" value="<?=$market_need; ?>" min="1"   placeholder="Market Need" >
</div>
<?}?>
<div class="col-md-1 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>

<div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>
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
'<div class="row g-3 mt-1" id="p_scents"><? if($ikigai=='Passion'){?>
<div class="col-md-10 col-ms-68"><input type="text" class="form-control" id="passion(' +
i +
')"name="passion[]" placeholder="Passion" ></div><?} if($ikigai=='Excellence'){?>
<div class="col-md-10 col-ms-22"><input type="text" class="form-control" min="1" id="excellence(' +
i +
')"name="excellence[]" placeholder="Excellence" ></div><?} if($ikigai=='Market Need'){?><div class="col-md-10 col-ms-22"><input type="text" class="form-control"  id="market_need(' +
i +
')"name="market_need[]" placeholder="Market Need" ></div><?}?><div class="col-md-1 col-ms-10 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a></div><div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button" style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div></div>'
).appendTo(scntDiv).find('input:first').focus();
i++;
return false;
}

function removeCont(_this) {
if(i==3){
	$('.spc_remove').hide();
}
if (i > 1) {
$(_this).parent().remove();
i--;
}
}

</script> 
<?php

}

include 'template.php';

?>
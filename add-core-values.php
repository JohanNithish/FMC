<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$tmobile = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$View=$_GET['view'];
$Type=$_GET['core_val'];
if($Type ==''){
header("Location:home.php");
}
if($Submit=='Save')
{
$tot_count = 0;
$countwhat = count($list);

for($i=0; $i<$countwhat; $i++)
{
$List=addslashes($list[$i]);
$insert_list=mysqli_query($conn,"INSERT INTO core_values set mobile='$tmobile', core_value_type='$Type', core_value_list='$List', created_datetime='$currentTime'");
}
if($insert_list)
{
$msg = 'Core Values Added Successfully';

header('Location:core-values.php?core_val='.$Type.'&msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_education = mysqli_query($conn,"delete from core_values where core_value_type = '$Type' and  mobile = '$tmobile'");

$tot_count = 0;
$countwhat = count($list);

for($i=0; $i<$countwhat; $i++)
{
$List=addslashes($list[$i]);
$update_list=mysqli_query($conn,"INSERT INTO core_values set mobile='$tmobile', core_value_type='$Type', core_value_list='$List', created_datetime='$currentTime'");
}
if($update_list)
{
$msg = 'Core Values Updated Successfully';
header('Location:core-values.php?core_val='.$Type.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}
$sel_list=mysqli_query($conn,"select * from core_values where 1=1 and  core_value_type = '$Type' and mobile='$tmobile' order by id asc"); 
$Countlist = mysqli_num_rows($sel_list); 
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
<div class="row ">
<div class="col-xl-2 "></div>
<div class="col-xl-8 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center justify-space-between">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </span></h5>
<div class="d-flex gap-2">
<!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#videoModal"> <i class="bx bxs-movie-play"></i> </button> -->
<button type="button" class="btn btn-primary"> <i class="bx bxs-movie-play"></i> </button>
<a href="core-values.php?core_val=<?=$Type;?>" class="btn btn-danger">Back</a>
</div>
</div>
<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($Countlist =='0') { ?>
<div class="row g-2 mt-1">

<div class="col-md-11 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">List <?=$core_val ?></label>

</div>

<div class="col-md-1 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">


<div class="col-md-11 col-ms-22">
<input type="text" class="form-control"   id="list1" name="list[]" placeholder="List" required>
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

<div class="col-md-11 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">List <?=$core_val ?></label>

</div>
<? if($View =='' ) {  ?>
<div class="col-md-1 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
<? } ?>
</div>
<? 
$SNo = 0;
while($row_list=mysqli_fetch_array($sel_list))
{ 
$SNo = $SNo + 1; 
$list=$row_list['core_value_list'];

?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-11 col-ms-22">
<input type="text" class="form-control" id="list<?=$SNo?>" name="list[]" value="<?=$list; ?>"    placeholder="List" required>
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
<? if($View =='' ) {  ?>
<div class="col-12 ">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($Countlist >> 0 ) {   echo  "Update"; } else echo "Save";?>" >
</div> 
<? } ?>
</div>
</div></div></div></div></div>
</form>
<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-modal="true" role="dialog" >
<div class="modal-dialog modal-l">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="exampleModalLabel">Core Values</h5>
<button type="button" class="btn-close" id="close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body p-0">
<div class="ratio ratio-16x9">
<iframe <? if($Type=='Space'){?>src="https://www.youtube.com/embed/-zymgB0RAxM?si=MbA6H2a88-TOtjM0"<?}elseif($Type=='Energy'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($Type=='Energy'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($Type=='Time'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($Type=='Money'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($Type=='Organized'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($Type=='Discipline'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($Type=='Visualize'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($Type=='Self Talk'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($Type=='Inspiration'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($Type=='Learn'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($Type=='Values'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}?> type="text/html" id="staticPlayer"></iframe>
</div>
</div>
</div>
</div>
</div>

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
'<div class="row g-3 mt-1" id="p_scents"><div class="col-md-11 col-ms-22"><input type="text" class="form-control"  id="list(' +
i +
')"name="list[]" placeholder="List" required></div><div class="col-md-1 col-ms-10 d-flex gap-2"><div class="col-md-6 col-ms-10 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a></div><div class="col-md-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div></div>'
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
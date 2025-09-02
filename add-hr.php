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
$Group=$_GET['group'];
if($Type ==''){
header("Location:home.php");
}

if($Submit=='Save')
{
$sel_rep=mysqli_query($conn,"select * from hr where 1=1 and group_name='$group_name' and type ='$Type' and mobile='$tmobile' order by id asc");
$num_rep = mysqli_num_rows($sel_rep); 
if($num_rep==0){
$tot_count = 0;
$countwhat = count($topic);

for($i=0; $i<$countwhat; $i++)
{
$Topic=addslashes($topic[$i]);
$Description=addslashes($description[$i]);
$insert_list=mysqli_query($conn,"INSERT INTO hr set mobile='$tmobile', group_name='$group_name', type='$Type', topic='$Topic', description='$Description', created_datetime='$currentTime'");
}
if($insert_list)
{
$msg = 'HR Added Successfully';

header('Location:list-hr.php?type='.$Type.'&msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}else{
$alert_msg = 'Group Name Already Exists!!!'; 
header('Location:list-hr.php?type='.$Type.'&alert_msg='.$alert_msg);  
}
}

if($Submit=='Update')
{
$sel_rep=mysqli_query($conn,"select * from hr where 1=1 and group_name='$group_name' and type ='$Type' and mobile='$tmobile' order by id asc");
	$num_rep = mysqli_num_rows($sel_rep); 
	if($num_rep==0 || $old_group_name==$group_name){
$del_education = mysqli_query($conn,"delete from hr where type ='$Type' and group_name='$old_group_name' and mobile = '$tmobile'");
$tot_count = 0;
$countwhat = count($topic);

for($i=0; $i<$countwhat; $i++)
{
$Topic=addslashes($topic[$i]);
$Description=addslashes($description[$i]);
$update_list=mysqli_query($conn,"INSERT INTO hr set mobile='$tmobile', group_name='$group_name', type='$Type', topic='$Topic', description='$Description', created_datetime='$currentTime'");
}
if($update_list)
{
$msg = 'HR Updated Successfully';
header('Location:list-hr.php?type='.$Type.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}
}else{
$alert_msg = 'Group Name Already Exists!!!'; 
header('Location:list-hr.php?type='.$Type.'&alert_msg='.$alert_msg);  
}
}
$sel_list=mysqli_query($conn,"select * from hr where 1=1 and  type = '$Type' and group_name='$Group' and mobile='$tmobile' order by id asc"); 
$Countlist = mysqli_num_rows($sel_list); 

?>

<body >
<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label ">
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
<div class="row pad-rm-0 justify-content-center">
<div class="col-xl-7 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center justify-space-between">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </span></h5>
<a href="list-hr.php?type=<?=$Type; ?>" class="btn btn-danger">Back</a>
</div>
<div class="col-xl-6">
<label for="inputLastName" class="form-label mt-20">Group Name</label>
<input type="text" class="form-control" id="type" name="group_name" placeholder="Group Name" value="<?=$Group;?>" required>
<input type="hidden" class="form-control" id="old-group-name" name="old_group_name" value="<?=$Group;?>">
</div>

<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($Countlist =='0' || $Group=='') { ?>
<div class="row g-2 mt-1">
<div class="col-md-5 col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0">Topic</label>

</div>

<div class="col-md-6 col-ms-35">
<label for="inputLastName" class="form-label mt-20 mb-0">Description</label>

</div>

<div class="col-md-1 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">#</label>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">

<div class="col-md-5 col-ms-55">
<input type="text" class="mft-13 form-control" id="topic" name="topic[]" placeholder="Toipc" required>
</div>

<div class="col-md-6 col-ms-35">
<input type="text" class="mft-13 form-control" id="description1" name="description[]" placeholder="Description" required>
</div>

<div class="col-md-1 col-ms-10 d-flex gap-2">
<div class="col-md-6 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="25px;"> </a>
</div>
<div class="col-md-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="25px;"></a></div>
</div>
</div>
<? } else { ?>

<div class="row g-2 mt-1">
<div class="col-md-5 col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0">Topic</label>
</div>


<div class="col-md-6 col-ms-35">
<label for="inputLastName" class="form-label mt-20 mb-0">Description</label>

</div>

<div class="col-md-1 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">#</label>
</div>
</div>
<? 
$SNo = 0;
while($row_hr=mysqli_fetch_array($sel_list))
{ 
$SNo = $SNo + 1; 
$expenses_name=$row_hr['type'];
$topic=$row_hr['topic'];
$description=$row_hr['description'];
?>

<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-5 col-ms-55">
<input type="text" class="mft-13 form-control" id="topic<?=$SNo;?>" name="topic[]" value="<?=$topic; ?>" placeholder="Topic" required>
</div>


<div class="col-md-6 col-ms-35">
<input type="text" class="mft-13 form-control"  id="description<?=$SNo;?>" name="description[]" value="<?=$description; ?>"  placeholder="Description" required>
</div>
<div class="col-md-1 col-ms-10 d-flex gap-2">
<div class="col-md-6 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="25px;"> </a>
</div>
<div class="col-md-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="25px;"></a></div>
</div>
</div>
<? } } ?>
</div>
</div>
<div class="col-12 ">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($Countlist >> 0 && $Group!='') {   echo  "Update"; } else echo "Save";?>" >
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
'<div class="row g-3 mt-1" id="p_scents"><div class="col-md-5 col-ms-55"><input type="text" class="mft-13 form-control" id="topic(' +
i +
')"name="topic[]" placeholder="Topic" required></div><div class="col-md-6 col-ms-35"><input type="text" class="mft-13 form-control"  id="description(' +
i +
')"name="description[]" placeholder="Description" required></div><div class="col-md-1 col-ms-10 d-flex gap-2"><div class="col-md-6 col-ms-10 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="25px;"> </a></div><div class="col-md-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="25px;"></a></div></div>'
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
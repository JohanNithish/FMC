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
if($Topic !=''){
$insert_swot=mysqli_query($conn,"INSERT INTO swot set type = '$Type', mobile = '$tmobile', topic='$Topic', created_datetime='$currentTime'");
}
}
if($insert_swot)
{
$msg = 'Topic Added Successfully';
header('Location:list-swot.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{

$del_swot = mysqli_query($conn,"delete from swot where type = '$Type' and mobile = '$tmobile'");

$tot_count = 0;
$counttopic = count($topic);

for($i=0; $i<$counttopic; $i++)
{
$Topic=addslashes($topic[$i]);
$Ratting=addslashes($ratting[$i]);
if($Topic !=''){
$update_swot=mysqli_query($conn,"INSERT INTO swot set  type = '$Type', mobile = '$tmobile', topic='$Topic', created_datetime='$currentTime'");
}
}
if($update_swot)
{
$msg = 'Topic Updated Successfully';
header('Location:list-swot.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}

$sel_values=mysqli_query($conn,"select * from swot where 1=1 and type = '$Type' and mobile='$tmobile' order by sorting_order asc"); 
$Countswot = mysqli_num_rows($sel_values); 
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
<div class="card-title justify-space-between d-flex align-items-center">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </span></h5>
<a href="list-swot.php" class="btn btn-danger">Back</a>
</div>
<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($Countswot =='0') { ?>
<div class="row g-2 mt-1">
<div class="col-md-10 col-ms-80">
<label for="inputLastName" class="form-label mt-20 mb-0">Topic</label>

</div>


<div class="col-md-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">

<div class="col-md-10 col-ms-80">
<input type="text" class="form-control" id="topic1" name="topic[]" placeholder="Topic" required>
</div>

<div class="col-md-1 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>

<div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>

</div>
<? } else { ?>

<div class="row g-2 mt-1">
<div class="col-md-10 col-ms-80">
<label for="inputLastName" class="form-label mt-20 mb-0">Topic</label>
</div>
<div class="col-md-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>
<? 
$SNo = 0;
while($row_swot=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1; 
$topic=$row_swot['topic'];

?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-10 col-ms-80">
<input type="text" class="form-control" id="topic" name="topic[]" value="<?=$row_swot['topic']; ?>" placeholder="Topic" required>
</div>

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
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($Countswot >> 0) {   echo  "Update"; } else echo "Save";?>" >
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
'<div class="row g-3 mt-1" id="p_scents"><div class="col-md-10 col-ms-80"><input type="text" class="form-control" id="topic(' +
i +
')"name="topic[]" placeholder="Topic" required></div><div class="col-md-1 col-ms-10 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a></div><div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button" style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div></div>'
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
<script>
</script> 
<?php
}
include 'template.php';
?>
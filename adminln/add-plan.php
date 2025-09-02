<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');

if(isset($_POST['Submit']))
{

if($Submit=='Add')
{
$category=addslashes($category);
if($category !=''){
if(count($category) > 1){ $Category=implode(',' , $category); }else{ $Category=$category[0]; }
$insert_plan=mysqli_query($conn,"INSERT INTO plan set plan = '$plan', category = '$Category', payment_url = '$payment_url', days = '$days', price = '$price',  others = '$others', status = '1',  created_datetime = '$currentTime' ");

if($insert_plan)
{
$msg = 'Plan Added Successfully';
header('Location:manage-plan.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
// header('Location:manage-menu.php?msg='.$alert_msg);
}
}
}

if($Submit=='Update')
{

if($category !=''){
if(count($category) > 1){ $Category=implode(',' , $category); }else{ $Category=$category[0]; }

$update_plan=mysqli_query($conn,"update plan set plan = '$plan', category = '$Category', payment_url = '$payment_url', days = '$days', price = '$price', others = '$others' where id='$MenuId' ");

if($update_plan)
{
$msg = 'Plan Updated Successfully';
header('Location:manage-plan.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}
}
}


if($ID !='') {
$select_om=mysqli_query($conn,"select * from plan where id='$ID' "); 
$fetch_om_R=mysqli_fetch_array($select_om);
foreach($fetch_om_R as $K1=>$V1) $$K1 = $V1;
$PlansCategory = $category;
$plansCategoryArray = explode(',', $PlansCategory);
}



if($_POST['act']=='ust')
{
ob_clean();
//echo $Status;
if($id != '' && $status != '')
{
$rs_UpdReg = mysqli_query($conn,"update registration set status = '$status' where id = '$id'");
}
?>
<?
$rs_SelReg = mysqli_query($conn,"select * from registration where id = '$id'");
if(mysqli_num_rows($rs_SelReg)>0)
{
$rows_Reg = mysqli_fetch_array($rs_SelReg);
}        
?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
<?
exit();
}

//ajax status activation ends
?>
<script language="javascript">

function chStatus(id,st){
//alert(id);
$.ajax({
url:'create-user.php',
data:'act=ust&id='+id+"&status="+st,      
type:'POST',
success:function(data){
//alert(data)  
drwStatus(id, st)
}        
});
}//alert(act);


</script>
<script>
function drwStatus(id, St){

if(St=='1'){

document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success padx-5 radius-30">Active</span>';
}  
else{
document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger padx-5 radius-30">Inactive</span>';

}
}
</script>
<body>



<form action="#" method="post" id="myForm" onsubmit="getsubmit();" enctype="multipart/form-data" name="form1">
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
<div class="col-xl-12 ">

<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">Add Plan</h5>
<hr/>
</div>
<hr>
<div class="row g-3">
<div class="col-md-12">
<label for="inputAddress" class="form-label width-100" >Category <span class="color-red" id="error-message" style="display: none;"> ( Select Category Atleast 1 )</span></label>

<? $sel_pages = mysqli_query($conn,"select * from pages where 1 group by category order by id asc");

if(mysqli_num_rows($sel_pages) >> 0){
$SNo=0;
while($row_category = mysqli_fetch_array($sel_pages)){
$SNo=$SNo+1;
$Category = $row_category['category'];

?>
<div class="form-check form-check-inline">
<input class="form-check-input" type="checkbox" name="category[]" id="status<?=$SNo; ?>" value="<?=$row_category['category']; ?>" <? if($plansCategoryArray !=''){if(in_array($Category, $plansCategoryArray)){ echo "checked"; } } ?>  onclick="getend_date(<?=$row_category['category']; ?>);" >
<label class="form-check-label" for="status<?=$SNo; ?>"><?=$Category; ?></label>
</div>
<? } } ?>
</div>
<div class="col-md-3">
<label for="inputtext" class="form-label">Plan Name</label>
<input type="text" class="form-control" id="plan" name="plan" placeholder="Plan" value="<?=$plan; ?>" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Group Name" required>
</div>
<div class="col-md-3">
<label for="inputtext" class="form-label">No of Days</label>
<input type="number" class="form-control" id="days" name="days" placeholder="Days" value="<?=$days; ?>" required>
</div>
<div class="col-md-3">
<label for="inputtext" class="form-label">Price</label>
<input type="number" class="form-control" id="price" name="price" placeholder="Rs." value="<?=$price; ?>" required>
</div>
<div class="col-md-3">
<label for="inputtext" class="form-label">Type (Eg: Monthly, Quarterly, Yearly)</label>
<input type="text" class="form-control" id="others" name="others" placeholder="Others" value="<?=$others; ?>">
</div>
<div class="col-md-3">
<label for="inputtext" class="form-label"> Payment URL</label>
<input type="text" class="form-control red-input" id="payment_url" name="payment_url" placeholder="URL" value="<?=$payment_url; ?>" required>
</div>
</div>


<div class="col-12 mar-t-13">

<input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
</div>
</div>  
</div>
</div>                 
</div>
</form>
<div id="uploadimageModal" class="modal" role="dialog">
<div class="modal-dialog cropimg">
<div class="modal-content">
<div class="modal-body">
<a href="Javascript:void" class="btn-cropclose" onclick="modalclose();"><img src="https://icones.pro/wp-content/uploads/2022/05/icone-fermer-et-x-rouge.png" width="25px"></a>

<div class="row">
<div class="col-md-12 text-center">
<div id="image_demo" style="width:100%;"></div>
</div>
<input type="hidden" id="idval">
<div class="col-md-12 text-center mb-1">
<button type="button" class="btn btn-success crop_image">Upload</button>
</div>
</div>
</div>
</div>
</div>
</div>
<script>
function getsubmit(){
if ($('input[type="checkbox"]:checked').length === 0) {
event.preventDefault(); 
$('#error-message').show(); 
} else {
$('#error-message').hide(); 
}
}

</script>

<?php
}
include 'template.php';
?>
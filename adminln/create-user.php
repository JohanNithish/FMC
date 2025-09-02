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
$password=$_POST['password'];
$select_user_contact=mysqli_query($conn,"select * from  registration where phone_number = '$password' ");
if(mysqli_num_rows($select_user_contact) == 0){
if($Submit=='Add')
{
$encrypted_password = encrypt_decrypt('encrypt', $password );

$sel_plans = mysqli_query($conn,"select * from plan where plan='$plan'");
$row_plans = mysqli_fetch_array($sel_plans);
$Days = $row_plans['days'];
$Expiry_date = date('Y-m-d', strtotime('+'.$Days.' days'));

$insert_user=mysqli_query($conn,"insert into registration set user_type='1', name='$name', phone_number='$password', email='$email', days='$Days', end_date='$Expiry_date', start_date='$currentDate', plan='$plan', password='$encrypted_password', status='$status', created_datetime= '$currentTime'");

if($insert_user)
{

$msg = 'User Added Successfully';
header('Location:create-user.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
}
else
{
$alert_msg = 'User already exists!!!';
}



if($Submit=='Update')
{
$encrypted_password = encrypt_decrypt('encrypt', $password );
$select_user_contact=mysqli_query($conn,"select password_status from  registration where phone_number = '$password' ");
$row_Password=mysqli_fetch_array($select_user_contact);
$Password_Status=$row_Password['password_status'];
if($Password_Status==0 ){
$SubQury=" , password='$encrypted_password' ";
}else{
$SubQury="";
}

$sel_plans = mysqli_query($conn,"select * from plan where plan='$plan'");
$row_plans = mysqli_fetch_array($sel_plans);
$Days = $row_plans['days'];
$Expiry_date = date('Y-m-d', strtotime('+'.$Days.' days'));

$update_user=mysqli_query($conn,"update registration set name='$name', phone_number='$password', email='$email', days='$Days', plan='$plan', end_date='$Expiry_date', start_date='$currentDate', status='$status', modified_datetime= '$currentTime' $SubQury where id='$ID' ");
if($update_user)
{
$msg = 'User Updated Successfully';
header('Location:create-user.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}

}


if($act=='delete' && $ID>0) 
{
$delete_user = mysqli_query($conn,"delete from registration where id ='$ID' ");
if($delete_user)
{
$alert_msg = 'User Deleted Successfully';
header('Location:create-user.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:create-user.php?alert_msg='.$alert_msg);
}
}

if($ID !='') {
$select_om=mysqli_query($conn,"select * from registration where id='$ID' "); 
$fetch_om_R=mysqli_fetch_array($select_om);
foreach($fetch_om_R as $K1=>$V1) $$K1 = $V1;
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

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Manage User</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Manage User</li>
</ol>
</nav>
</div>

</div>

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
<div class="col-xl-12 ">

<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">Add User</h5>
<hr/>
</div>
<hr>
<div class="row g-3">

<div class="col-md-12">
<label for="inputAddress" class="form-label width-100" >Plan</label>

<? $sel_plan = mysqli_query($conn,"select * from plan where status=1");

if(mysqli_num_rows($sel_plan) >> 0){
$SNo=0;
while($row_plan = mysqli_fetch_array($sel_plan)){
$SNo=$SNo+1;
$Plan_name = $row_plan['plan'];
?>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="plan" id="status<?=$SNo; ?>" value="<?=$Plan_name; ?>" <? if($Plan_name ==$plan) { echo 'checked'; } ?> onclick="getend_date(<?=$row_plan['days']; ?>);" required>
<label class="form-check-label" for="status<?=$SNo; ?>"><?=$Plan_name; ?></label>
</div>
<? } } ?>

</div>

<div class="col-md-3">
<label for="inputtext" class="form-label"> No of Days</label>
<input type="text" class="form-control red-input" id="days" name="days" placeholder="Days" value="<?=$days; ?>" readonly required>
</div>

<div class="col-md-3">
<label for="inputtext" class="form-label"> Start Date</label>
<input type="date" class="user_date form-control red-input" id="start_date" name="start_date" placeholder="Date" value="<? if($ID !=''){ echo $start_date; }else{ echo $currentDate; } ?>" readonly required>
</div>
<div class="col-md-3">
<label for="inputtext" class="form-label"> Expiry Date</label>
<input type="date" class="user_date form-control red-input" id="end_date" name="end_date" placeholder="Date" value="<?=$end_date; ?>" readonly required>
</div>
<div class="col-md-3"></div>

<div class="col-md-3">
<label for="inputtext" class="form-label"> Name</label>
<input type="text" class="form-control red-input" id="name" name="name" placeholder="Name" value="<?=$name; ?>" required>
</div>

<div class="col-md-3">
<label for="inputtext" class="form-label">Contact Number</label>
<input type="text" class="form-control red-input" id="phone_number" name="password" placeholder="Contact Number" oninput="this.value=this.value.replace(/[^0-9]/g,'');" pattern=".{10,10}"  maxlength="10" value="<?=$phone_number; ?>" required >
</div>
<div class="col-md-3">
<label for="inputtext" class="form-label">Email</label>
<input type="email" class="form-control red-input" id="email" name="email" placeholder="Email" value="<?=$email; ?>"required >
</div>
<div class="col-md-3">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="status1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="status2">Inactive</label>

</div>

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


<hr/>
<?  $select_user=mysqli_query($conn,"select * from  registration  where 1=1 $subqry order by id desc "); 
if(mysqli_num_rows($select_user)>>0){ 
?>
<div class="card">

<div class="card-body">

<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th style="display:none">SNO </th>

<th>Name</th>
<th>Contact Number</th>
<th>Email ID</th> 
<th>Plan</th> 
<th>Start Date</th> 
<th>Expiry Date</th> 
<th>Days</th>
<th>Password</th>
<th>Status</th>           
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_user=mysqli_fetch_array($select_user))

{ 
$SNo = $SNo + 1; 
$user_id=$row_user['id'];
$user_name=$row_user['name'];
$user_number=$row_user['phone_number'];
$user_email=$row_user['email'];
$days=$row_user['days'];
$start_date=$row_user['start_date'];
$end_date=$row_user['end_date'];
$plan=$row_user['plan'];
$status=$row_user['status'];
$Userpassword=$row_user['password'];
$created_datetime=$row_student['created_datetime'];
$Userpassword = encrypt_decrypt('decrypt', $Userpassword );
?>
<tr>
<td style="display:none"><?=$SNo;?></td>

<td><?=$user_name?></td>
<td><?=$user_number;?></td>
<td><?=$user_email;?></td>
<td><?=$plan;?></td>
<td><?=date('d-M-Y',strtotime($start_date));?></td>
<td><?=date('d-M-Y',strtotime($end_date));?></td>
<td><?=$days;?></td>
<td><?=$Userpassword;?></td>
<td><div id="spSt<?=$user_id?>"></div>
<script>drwStatus('<?=$user_id?>', '<?=$status?>')</script></td>
<td>
<div class="d-flex order-actions">
<a href="create-user.php?id=<?=$user_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a>

<a href="#" class="ms-2" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='create-user.php?act=delete&id=<?=$user_id ?> ' }"><i class="bx bxs-trash"></i></a>
</div>
</td> 
</tr>
<? } ?>

</tbody>

</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>




<script>
function addDays(date, days) {
const result = new Date(date);
result.setDate(result.getDate() + days);
return result;
}
function formatDate(date) {
const year = date.getFullYear();
const month = String(date.getMonth() + 1).padStart(2, '0');
const day = String(date.getDate()).padStart(2, '0');
return `${year}-${month}-${day}`;
}
function getend_date(days){
const originalDate = new Date("<?=$currentDate; ?>"); // YYYY-MM-DD format
const newDate = addDays(originalDate, days);
$("#end_date").val(formatDate(newDate));
$("#days").val(days);
}
</script>
<?php
}
include 'template.php';
?>
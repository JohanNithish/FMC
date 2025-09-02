<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$tmobile = $_SESSION['PHNUMBER'];
setlocale(LC_TIME, 'en_US.utf8');
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$View=$_GET['view'];
$edit=$_GET['edit'];
$Type=$_GET['type'];

if($Type=='Plan'){
$desc_txt='Description';
}
else{
$desc_txt=$Type;
}
if($Submit=='Save')
{

if($file11 != '')
{
$img_subqry = ", image = '$file11'";
}

$tot_count = 0;
$countwhat = count($subtopic);

for($i=0; $i<$countwhat; $i++)
{
$Subtopic=addslashes($subtopic[$i]);
$Action=addslashes($action[$i]);
$seeding_time=$hour.':'.$min.':'.$meridiem;
$insert_list=mysqli_query($conn,"INSERT INTO milestone set mobile='$tmobile', seeding_date='$seeding_date', seeding_time='$seeding_time', plan='$plan', subtopic='$Subtopic', action='$Action', created_datetime='$currentTime' $img_subqry");

}
if($insert_list)
{
$msg = 'Milestone Added Successfully';

header('Location:add-milestone.php?type='.$Type.'&msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{

$del_education = mysqli_query($conn,"delete from milestone where mobile = '$tmobile'");
if($file11 != '')
{
unlink("adminln/uploads/".$old_image);
$img_subqry = ", image = '$file11'";
}
else{
$img_subqry = ", image = '$old_image'";
}

$tot_count = 0;
$countwhat = count($subtopic);

for($i=0; $i<$countwhat; $i++)
{
$Subtopic=addslashes($subtopic[$i]);
$Action=addslashes($action[$i]);
$seeding_time=$hour.':'.$min.':'.$meridiem;
$update_list=mysqli_query($conn,"INSERT INTO milestone set mobile='$tmobile', seeding_date='$seeding_date', seeding_time='$seeding_time', plan='$plan', subtopic='$Subtopic', action='$Action', created_datetime='$currentTime' $img_subqry");
}
if($update_list)
{
$msg = 'Milestone Updated Successfully';
header('Location:add-milestone.php?type='.$Type.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}

$sel_list=mysqli_query($conn,"select * from milestone where 1=1 and mobile='$tmobile' order by id asc"); 
$Countlist = mysqli_num_rows($sel_list);

$sel_lists=mysqli_query($conn,"select * from milestone where 1=1 and mobile='$tmobile' order by id asc"); 

$sel_planlist=mysqli_query($conn,"select * from milestone where 1=1 and mobile='$tmobile' group by mobile order by id asc"); 
$row_planlist=mysqli_fetch_array($sel_planlist); 
$seeding_date=$row_planlist['seeding_date'];
$seeding_time=$row_planlist['seeding_time'];
$plan=$row_planlist['plan'];
$image=$row_planlist['image'];
?>
<script src="crop/jquery.min.js"></script>  
<script src="crop/bootstrap.min.js"></script>
<script src="crop/croppie.js"></script>
<link rel="stylesheet" href="crop/croppie.css"/>
<style type="text/css">
input[type=date] {
border-radius: unset;
padding: 0.375rem 0.75rem;
text-align: unset;
border-radius: 7px;
border-bottom: 1px solid #7aa5fc !important;
border-top: 0px solid #0000 !important;
border-left: 0px solid #0000 !important;
border-right: 0px solid #0000 !important;
padding: 5px 0px;
text-align: center;
background: #0000;
color: #fff;
color-scheme: dark;
}

</style>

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
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2" id="ddd">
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

<div class="row mt-5 justify-content-center">
<div class="<? if($Countlist==0 || $edit!=''){ echo "col-xl-11";}else{echo "col-xl-8";} ?> wow fadeInUp">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<? if($Countlist==0 || $edit!=''){  ?>
<div class="card-title d-flex align-items-center justify-space-between">
<h4 class="mb-0 text-uppercase">PASS of Milestone</h4>
<?if($edit=='edit'){?>
<a href="add-milestone.php" class="btn btn-danger">Back</a>
<?}?>
</div>
<div class="row mt-4 mb-4">
<div class="col-md-3 col-ms-22">
<label for="inputMenu" class="form-label">Plan</label>
<input type="text" class="form-control" id="plan" name="plan" value="<?=$plan; ?>" placeholder="Plan" required >
</div>
<div class="col-md-5 col-ms-22">
<label class="form-label">Seeding Time </label>
<div class="d-flex gap-2">
<div>
<input type="date" class="form-select" value="<?=$seeding_date?>" id="seeding_date" name="seeding_date" min="<?=$currentDate; ?>" required="">
<!-- <input type="time" class="form-control" value="<?=$seeding_time?>" id="seeding_time" name="seeding_time" onchange="convertToRailwayTime(this)" required=""> --></div>

<?
list($hour, $min, $meridiem) = explode(':', $seeding_time);
?>
<div class="d-flex gap-2 w-100">
<select class="form-select" name="hour" required>
<option value="">hrs</option>
<?
for ($x = 01; $x <= 12; $x++) {?>
<option value="<?=$x;?>" <?if($hour==$x ){echo "selected";}?> ><?=$x;?></option>
<?}?>
</select>
<select class="form-select"  name="min">
<option value="">min</option>

<option value="00" <?if($min=='00' ||  $min==''){echo "selected";}?>>00</option>
<option value="15" <?if($min=='15' ){echo "selected";}?>>15</option>
<option value="30" <?if($min=='30' ){echo "selected";}?>>30</option>
<option value="45" <?if($min=='45' ){echo "selected";}?>>45</option>
</select>
<select class="form-select" name="meridiem">
<option value="AM" <?if($meridiem=="AM" || $meridiem=='' ){echo "selected";}?>>AM</option>
<option value="PM" <?if($meridiem=="PM"){echo "selected";}?>>PM</option>
</select>
</div>
</div>
</div>
<div class="col-md-3 col-ms-22">
<label for="inputMenu" class="form-label">SAG <small>(Self Appreciation Gift)</small></label>
<input class="form-control" type="file" id="file10" name="file10" onchange="preview(10)" value="<?=$image; ?>" placeholder="Image" <?if($image==''){?>required <?}?> >

<input class="form-control" type="hidden" id="file11" name="file11" placeholder="Image" <?if($image==''){?>required <?}?> >

<input type="hidden" class="form-control"  name="old_image" value="<?=$image; ?>" >

<div class="mt-3 text-end" id="image_demo1">
  <? if($image!=''){ ?>
<img src="adminln/uploads/<?=$image?>" onclick="zoomImg(this);" width="80px">
<?}?>
</div>

</div>

</div>

<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($Countlist =='0') { ?>
<div class="row g-2 mt-1">

<div class="col-md-5 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Subtopic</label>

</div>
<div class="col-md-6 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Action</label>

</div>

<div class="col-md-1 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Add</label>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">


<div class="col-md-<? if($Type!='Plan'){ echo"5";}else{echo"4";}?> col-ms-22">
<input type="text" class="form-control"   id="subtopic1" name="subtopic[]" placeholder="Subtopic.." required>

</div>
<div class="col-md-<? if($Type!='Plan'){ echo"6";}else{echo"4";}?> col-ms-22">
<textarea type="text" class="form-control"  rows="1" id="action1" name="action[]" placeholder="Action.." required></textarea>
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
<div class="col-md-5 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Subtopic</label>

</div>
<div class="col-md-6 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Action</label>

</div>
<? if($edit =='edit' ||  $Countlist == 0) { ?>
<div class="col-md-1 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Add</label>
</div>
<?}?>
</div>
<? 
$SNo = 0;
while($row_list=mysqli_fetch_array($sel_list))
{ 
$SNo = $SNo + 1; 
$subtopic=$row_list['subtopic'];
$action=$row_list['action'];

?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-5 col-ms-22">
<input type="text" class="form-control" value="<?=$subtopic;?>"  id="subtopic<?=$SNo;?>" name="subtopic[]" placeholder="Subtopic.." required>
</div>
<div class="col-md-6 col-ms-22">
<textarea type="text" class="form-control" rows="1" value="" id="action<?=$SNo;?>" name="action[]" placeholder="Action.." required><?=$action;?></textarea>
</div>
<div class="col-md-1 col-ms-10 d-flex gap-2">
<div class="col-md-6 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>
<div class="col-md-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>
</div>
</div>
<? } }?>

</div>
</div>
</div>
<? if($edit =='edit' ||  $Countlist == 0) {  ?>
<div class="col-12 mt-3">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($Countlist >> 0 ) {   echo  "Update"; } else echo "Save";?>" >
</div> 
<? } ?>
<? }else{ ?>

<div class="card-title d-flex align-items-center justify-space-between">
<h4 class="mb-0 text-uppercase">PASS of Milestone</h4>

<a href="add-milestone.php?edit=edit" class="btn btn-primary">Edit</a>

</div>
<hr>
<div class="row mt-4 mb-1">
<div class="col-md-9 col-ms-22 ">
<h5 for="inputMenu" class="form-label milestone">Plan : <small><?=$plan;?></small></h5>

<h5 for="inputMenu" class="form-label milestone">Seeding Time : <small id="time" class="fnt-6"> </small></h5>
<h5 for="inputMenu" class="form-label milestone">SAG <small class="fs-6">(Self Appreciation Gift)</small> : <br> <span><? if($image!=''){ ?>

<img src="adminln/uploads/<?=$image?>" onclick="zoomImg(this);" width="80px" class="mt-2">

<?}?></span></h5>

</div>


</div>


<div class="row pb-1 pt-1">

<div class="mt-3">

<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center" style="width:30%;">Subtopic</th>
<th class="text-center">Action</th>
</tr> 
</thead>
<tbody>
<?
while($row_list=mysqli_fetch_array($sel_lists))
{ 
$SNo = $SNo + 1; 
$subtopic=$row_list['subtopic'];
$action=$row_list['action'];
?>
<tr>
<td>
<?=$subtopic;?>
</td>
<td>
<?=$action;?>
</td>
</tr>

<? } ?> 
</tbody>
</table>
</div>
</div>
</div>


<?}?>

</div>
</div>
</div></div></div>





</div></div>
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
$(document).ready(function(){

$image_crop = $('#image_demo').croppie({
enableExif: true,
viewport: {
width:500,
height:500,
type:'square' //circle
},
boundary:{
width:550,
height:530
}
});
// $('#upload_image').on('change', function(){

// });


$('.crop_image').click(function(event){
$image_crop.croppie('result', {
type: 'canvas',
quality :0.8,
format:'webp',
size: 'viewport',size: { width: 500, height: 500 }
}).then(function(response){

var ID =$("#idval").val();
$.ajax({
url:"upload.php",
type: "POST",
data:{"image": response,"ID": ID},
success:function(data)
{
$('#uploadimageModal').modal('hide');
$('#image_demo1').html(data);
}
});
})
});

});  



function preview(id)
{
var dc = document.getElementById("file"+id).files;
$("#idval").val(id);
var reader = new FileReader();
reader.onload = function (event) {

$image_crop.croppie('bind', {
url: event.target.result
}).then(function(){
console.log('jQuery bind complete');
});
}
reader.readAsDataURL(dc[0]);
$('#uploadimageModal').modal('show');
}
function modalclose(){
$('#uploadimageModal').modal('hide');

}
function imagedelete(id,value) {

if(confirm('Are you sure want to delete this image?')) {
$.ajax({
url: "ajax-image-delete.php", 
type: "POST",
data: "product_id="+id+"&imagetype="+value,
success: function(result){

$("#output"+value).html(result);
}}); 
}
}
</script>

<script type="text/javascript">
seeding_date="<?=$seeding_date;?>";
seeding_time="<?=$seeding_time;?>";
function makeTimer() {
crntTime= new Date().getTime();
var endTime = new Date(seeding_date+" "+seeding_time);   
distance = endTime - crntTime;   
endTime = (Date.parse(endTime) / 1000);

var now = new Date();
now = (Date.parse(now) / 1000);

var timeLeft = endTime - now;

var days = Math.floor(timeLeft / 86400); 
var hours = Math.floor((timeLeft - (days * 86400)) / 3600);
var minutes = Math.floor((timeLeft - (days * 86400) - (hours * 3600 )) / 60);
var seconds = Math.floor((timeLeft - (days * 86400) - (hours * 3600) - (minutes * 60)));

if (hours < "10") { hours = "0" + hours; }
if (minutes < "10") { minutes = "0" + minutes; }
if (seconds < "10") { seconds = "0" + seconds; }
if (distance > 0) {
$("#time").html(days + "<span> Days </span>"+hours + "<span> hrs </span>"+minutes + "<span> min </span>"+seconds + "<span> sec</span>"); 
}else{
$("#time").html("<span class=\"text-danger\"> 00:00 </span>"); 
}

}

setInterval(function() { makeTimer(); }, 1000);
</script>
<script type="text/javascript">
$(function () {
$('input[type=time]').datetimepicker({
use24hours: true;
});
});
</script>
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
'<div class="row g-2 mt-1" id="p_scents"><div class="col-md-5 col-ms-22"><input type="text" class="form-control"   id="subtopic'+i+'" name="subtopic[]" placeholder="Subtopic.." required></div><div class="col-md-6 col-ms-22"><textarea type="text" class="form-control" rows="1"  id="action'+i+'" name="action[]" placeholder="Action.." required></textarea></div><div class="col-md-1 col-ms-10 d-flex gap-2"><div class="col-md-6 col-ms-10 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a></div><div class="col-md-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div></div>'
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
function zoomImg(val){
var src = $(val).attr('src');
var modal;
function removeModal(){ modal.remove(); $('body').off('keyup.modal-close'); }
modal = $('<div class="animate-img">').css({
background: 'RGBA(0,0,0,.5) url('+src+') no-repeat center',
backgroundSize: 'contain',
width:'100%', height:'100%',
position:'fixed',
zIndex:'10000',
top:'0', left:'0',
cursor: 'zoom-out'
}).click(function(){
removeModal();
}).appendTo('body');
$('body').on('keyup.modal-close', function(e){
if(e.key==='Escape'){ removeModal(); } 
});
}

</script>
<?php

}

include 'template.php';

?>
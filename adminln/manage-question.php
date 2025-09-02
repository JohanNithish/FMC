<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
include "image-upload-script.php";
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$question = addslashes($question);
$client_name = addslashes($client_name);


$select_question=mysqli_query($conn,"select * from question ORDER BY cast(q_no as unsigned) asc"); 

?>

<style>

.datainputs{
margin-top:5px;
}


.add_input, .inputRemove{
display: inline-block;
color:#3d3d3d;
text-align:center;
text-decoration:none;
width:auto;
height:40px;
line-height:40px;
border:2px solid #3d3d3d;
padding:0px 15px;
border-radius: 5px;
}
.inputRemove{
cursor:pointer;
}
</style>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Manage Master </div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Add Questions</li>
</ol>
</nav>
</div>
</div>
<form action="#" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this)" name="form1">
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
<div class="row g-3">
<h5 class="heading-5">Add Questions</h5>

<? 
$SNo = 0;
$STS = 0;
while($row_question = mysqli_fetch_array($select_question)){
$SNo = $SNo + 1;  
$status = $row_question['status'];?>

<div class="col-md-12 mar-t-5" id="Del<?=$SNo; ?>">
<div class="row">
<div class="col-md-1 question">
<label for="inputMenu" class="form-label">Q<?=$SNo; ?></label>
</div>
<div class="col-md-6 mar-t-5 mar-b-10">
<textarea  class="form-control fm-cnt" id="question<?=$SNo; ?>" name="question" rows="2" cols="50" placeholder="Questions?" required ><?=$row_question['question']; ?></textarea>
</div>
<div class="col-md-4 self-center">
 <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status<?=$SNo; ?>" id="status<?=$STS=$STS+1; ?>" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="status<?=$STS; ?>">Active</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status<?=$SNo; ?>" id="status<?=$STS=$STS+1; ?>" value="0" <? if($status =='0') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="status<?=$STS; ?>">Inactive</label>

                </div>
<input type="button" name="Submit" class="btn btn-primary" onClick="getid(1,<?=$SNo; ?>,<?=$row_question['id']; ?>,'')"  value="Update" >
<input type="button" name="Delete" class="btn btn-danger ml-6" onClick="if(confirm('Are you sure you want to Delete this?')) {getid(1,<?=$SNo; ?>,<?=$row_question['id']; ?>,'<?=$SNo; ?>')}"  value="Delete" >
</div>

</div>
</div><? } ?>

</div>

<div id="req_input" class="datainputs">
<? $select_num_question=mysqli_query($conn,"select * from question");$Count_Question  = mysqli_num_rows($select_num_question); $SNo = $Count_Question +1   ?>
</div>


<div class="col-md-12 just-center d-grid mt-3">

<a href="javascript:void(0)" id="addmore" class="btn btn-danger">Add more</a>

</div>
</div>

</div>
</div>
</div>


</form>


<script src="assets/js/jquery-1.1-min.js"></script>

<script type="text/javascript">

var countnum = <?=$SNo; ?>;
$(document).ready(function() {
$("#addmore").click(function() {

countnum++;
var count =countnum-1;
var EditId="''";
// $("#inputMenu").print(count);
$("#req_input").append('<div class="col-md-12" id="Del'+count+'"><div class="row" ><div class="col-md-1 question" ><label for="inputMenu" class="form-label">Q'+count+'</label></div><div class="col-md-6 mar-t-5 mar-b-10"><textarea  class="form-control fm-cnt" id="question'+count+'" name="question" rows="2" cols="50" placeholder="Questions?" required ><? ?></textarea></div><div class="col-md-2 self-center"><span id=Update'+count+'><input type="button" name="Submit" class="btn btn-primary" onClick="getid(2,'+count+','+EditId+')"  value="Update" ></span></div></div></div>');
document.getElementById("addmore").style.display = "none";


});
function2(count);
$('body').on('click','.inputRemove',function() {
$(this).parent('div.required_inp').remove()
});
});
</script>
<script>

function getid(type,val,edit_id,del){
var question = $("#question"+val).val();
var Status = $("input[name='status"+val+"']:checked").val();
if(question !=''){
$.ajax({
url: "ajax_questions.php", 
type: "POST",
data: "type="+type+"&id="+val+"&edit_id="+edit_id+"&question="+question+"&del="+del+"&status="+Status,
success: function(result){
$("#output").html(result);

if(result != ''){

document.getElementById("addmore").style.display = "block"; 
$("#Update"+val).html('<input type="button" name="Submit" class="btn btn-primary" onclick="getid(1,'+val+','+result+')" value="Update"><input type="button" name="Delete" class="btn btn-danger ml-6" onClick="if(confirm('+"'"+'Are you sure you want to Delete this?'+"'"+')) {getid(1,'+val+','+result+','+val+')}"  value="Delete" >');

document.getElementById("question"+val).style.border = "1px solid #ced4da";
}else{
document.getElementById("question"+val).style.border = "1px solid #ced4da";
}

}});
}else{
document.getElementById("question"+val).style.border = " 2px solid red";
}
if(del !=''){
	document.getElementById("Del"+del).style.display = "none";
	window.location.reload();
}
}

</script>

<?php
}
include 'template.php';
?>
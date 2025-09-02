<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$Comp=$_GET['comp'];
$ACT=$_GET['act'];
$UserName = $_SESSION['USERNAME'];
$MobileNo = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');
$Khm_group=$_GET['khm_group'];
$khm_title=$_GET['khm_title'];
$Pagename=basename($_SERVER['PHP_SELF']);
$Edit=$_GET['edit'];
$Category=$_GET['question'];
$Category=$_GET['category'];
$Sorting_order=$_GET['sorting_order'];
$msg=$_GET['msg'];
if($ACT != ''){
     $delete_khm = mysqli_query($conn,"delete from khm where id ='$ID'  ");
     $update_del=mysqli_query($conn,"update khm set sorting_order=sorting_order-1 , modified_datetime='$currentTime' where sorting_order > $Sorting_order and khm_group='$Khm_group' and khm_title='$khm_title' and category='$Category' and phone_number='$MobileNo'  ");
     
     if($delete_khm){
        $msg = 'KHM Deleted Successfully';
     }
     else{
        $alert_msg = 'Could not able to delete try once again!!!';
     }
}
?>
<script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/jquery-ui.min.js"></script>
    
<div class="page-breadcrumb d-sm-flex align-items-center mb-3 wow fadeInDown">

<!-- <div class="breadcrumb-title pe-3"><a href="group-khm.php" class="color-a">Home</a></div> -->
<div class="breadcrumb-khm">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<!-- <li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-af251c"></i></a>
</li> -->
<!-- <li class="breadcrumb-item active" aria-current="page"><a href="khm.php">List KHM</a> </li> -->

<li class="breadcrumb-item " aria-current="page"><a href="group-khm.php" class="color-a"> Home</a></li>
<li class="breadcrumb-item active" aria-current="page"><a href="khm.php?khm_group=<?=$Khm_group ?>" class="color-a"> <?=$khm_group ?> ( Group )</a></li>
<li class="breadcrumb-item active" aria-current="page"><a href="view-khm.php?khm_group=<?=$Khm_group ?>&khm_title=<?=$khm_title ?>" class="color-a" ><?=$khm_title ?> ( Topic )</a></li>
<li class="breadcrumb-item active" aria-current="page"><a href=""> <?=$Category ?></a> ( L1 )</li>

</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col mob-txt-r">

<a href="sub-edit-khm.php?edit=edit&khm_group=<?=$Khm_group; ?>&khm_title=<?=$khm_title; ?>&category=<?=$Category; ?>" class="btn btn-success" >Edit</a>
<a href="view-khm.php?khm_group=<?=$Khm_group ?>&khm_title=<?=$khm_title ?>" class="submitbox btn btn-danger ">Back</a>
<!-- Modal -->
</div>
</div>
</div>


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

<div class="card bg-theme wow fadeInUp" id="khm" >
<div class="card-body" id="" >
<div class="table-responsive">
<? 

$select_question=mysqli_query($conn,"select * from khm where phone_number='$MobileNo' and khm_group='$khm_group' and khm_title='$khm_title' and category='$Category' GROUP BY cast(sorting_order as unsigned) ASC");
$Count_Question  = mysqli_num_rows($select_question);
if($Count_Question>>0){
 ?>
<table id="" class="table table-bordered khm-t-table" >
<thead class="khm-t-head">
<tr>
    <? if($Edit!=''){ ?>
<th class=ktn-table-r-border></th>
<? } ?>
<th class="ktn-table-r-border txt-cent" >SNO</th>
<th class="text-center"><?=$Category ?></th>
<th class="text-center">Seeding days</th>
<th class="text-center">Action</th>

</tr>
</thead>
<? if($Edit==''){ ?>
<tbody class=" khm-color" >
<? $SNo=0; while($row_question = mysqli_fetch_array($select_question))
 {
$SNo = $SNo + 1;
$RID=$row_question['id'];
$txt_question=$row_question['question'];
$Khm_group=$row_question['khm_group'];
$sorting_order=$row_question['sorting_order'];
$seeding_date=$row_question['seeding_date'];
$completed_status=$row_question['completed_status'];
$completed_date=$row_question['completed_date'];
 ?>
<tr  id="<?php echo $RID; ?>">

<td class="ktn-sno"><?=$SNo; ?></td>
<td class="khm-txt v-m">
    <?=$txt_question; ?>

</td>
<td class="wid-4 clr-red ">
    <?
$start_date = strtotime($currentdate);
$end_date = strtotime($seeding_date);
$start_comp = strtotime($completed_date);
$comp_days = ($end_date - $start_comp)/60/60/24;
$rem_days = ($end_date - $start_date)/60/60/24;
?>
   <? if ($seeding_date!='') { ?>
  <? if ($completed_status==0) { ?>
  <button type="button" class="btn clr-green mar-05" name="complete" id="comp<?=$RID; ?>" onClick="if(confirm('Are you sure you want to complete this?')) {getcomplete('<?=$RID; ?>')}">Complete</button>
  <img src="assets/images/Our/check.png"  id="img<?=$RID; ?>" class=" mt-2" width="20px;" style="display: none;" ><label class="mar-05 txt-label-khm" id="Comp<?=$RID; ?>" style="display: none;"> <?  echo 'Completed Before '.$rem_days.' Days '; ?> </label>
<? } else{ ?>
  <img src="assets/images/Our/check.png" class="mt-2" width="20px;">
  
 <? } ?>
 <br id="br<?=$RID; ?>">
 <label class="mar-05 txt-label-khm" id="Rem<?=$RID; ?>" > <? if ($completed_status==1) { echo 'Completed Before '.$comp_days.' Days ';} else{ echo $rem_days.' Days Remaining'; }  ?></label>
<? } else{ ?>
  <label class="mar-05 txt-label-khm">Set your Target</label>
 <? } ?>
 </td>
<td class="wid-4">
  

    <a href="#" class="ms-2" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='sub-view-khm.php?act=delete&id=<?=$RID ?>&khm_group=<?=$Khm_group ?>&khm_title=<?=$khm_title ?>&category=<?=$Category; ?>&sorting_order=<?=$sorting_order ?>' }"><img src="assets/images/Our/delete.png" style="width: 30%;" /></a> 
</td>
<?  
$select_eye=mysqli_query($conn,"select * from khm where phone_number='$MobileNo' and khm_group='$Khm_group' and khm_title='$khm_title' and category='$Category' ");
$Count_view  = mysqli_num_rows($select_eye);


 ?>


</tr><? } ?>

</tbody>
<? } else{ ?>
<tbody class=" row_position khm-color" style="cursor: move;" >
<? 

for($i=0; $i<25; $i++)
 {
$SNo = $SNo + 1;
$select_question_2=mysqli_query($conn,"select * from khm where sorting_order='$SNo'and phone_number='$MobileNo' and category='$Category' and khm_group='$Khm_group' ");
  $row_question_2 = mysqli_fetch_array($select_question_2);
$txt_question=$row_question_2['question'];

 ?>
<tr  id="<?php echo $RID; ?>">
<td class="dot-btn"><img src="assets/images/Our/dots.png" class="dot-img"></td>
<td class="ktn-sno"><?=$SNo; ?></td>
<td class="khm-txt">
 <input type="text" class="form-control txt-bx-khm" id="inputtxt" name="question" placeholder="" onchange="getid('<?=$SNo; ?>',this.value)" value="<?=$txt_question; ?>"  >
</td>
<td class="wid-4">
  

<?  if($Count_view==0){ ?>
    <a href="sub-khm.php?khm_group=<?=$Khm_group; ?>&khm_title=<?=$khm_title; ?>&category=<?=$txt_question; ?>"   ><img src="assets/images/Our/plus.png" style="width: 38.5%;" /></a>
<? } else { ?>
  <a href="sub-view-khm.php?khm_group=<?=$Khm_group; ?>&khm_title=<?=$khm_title; ?>&category=<?=$txt_question; ?>"  ><img src="assets/images/Our/eye.png" style="width: 28.7%;margin-right: 4px;" /></a>
    <? } ?>
    <a href="#" class="ms-2" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='view-khm.php?act=delete&id=<?=$RID ?>&khm_group=<?=$Khm_group ?>&khm_title=<?=$khm_title ?>&sorting_order=<?=$sorting_order ?>' }"><img src="assets/images/Our/delete.png" style="width: 30%;" /></a> 
</td>
</tr><? } ?>

</tbody>
<? } ?>
</table>
<? } else
  echo "No Records Found";
?>
</div>
</div>
</div>
</div>
<label id="output"></label>
<script>
 $(".dragclass").sortable({
        delay: 150,
        stop: function() {
            var selectedData = new Array();
            $(".dragclass>tr").each(function() {
                selectedData.push($(this).attr("id"));
            });
            updateOrder(selectedData);
        }
    });

function getid(qno,question){
  var khm_group = $("#khm_group").val(); 
  var khm_title = $("#khm_title").val(); 
$.ajax({
url: "ajax-khm.php", 
type: "POST",
data: "Qno="+qno+"&Question="+question+"&khm_group=<?=$Khm_group; ?>"+"&category=<?=$Category; ?>",
success: function(result){
$("#output").html(result);
}});
}
</script>
<script type="text/javascript">
    $(".row_position").sortable({
        delay: 150,
        stop: function() {
            var selectedData = new Array();
            $(".row_position>tr").each(function() {
                selectedData.push($(this).attr("id"));
            });
            updateOrder(selectedData);
        }
    });

    function updateOrder(aData) {
        $.ajax({
            url: 'ajaxPost.php',
            type: 'POST',
            data: {
                allData : aData
            },
            success: function(result) {

              $("#outss").html(result);

            }
        });
    }

</script>
<script type="text/javascript">
  function getcomplete(id){

if(id!=''){
document.getElementById("comp"+id).style.display = "none";
  document.getElementById("Rem"+id).style.display = "none";
  document.getElementById("br"+id).style.display = "none";
  document.getElementById("Comp"+id).style.display = "block";
  document.getElementById("img"+id).style.display = "inline";
}
$.ajax({
url: "ajax-khm-date.php", 
type: "POST",
data: "Id="+id,
success: function(result){
$("#output").html(result);
}});
}
</script>
<script type="text/javascript">
    $('#pgreload').click(function() {
    location.reload();
});

    $("#back_btn").click(function (){
  window.history.back();
});
</script>

<?php
}
include 'template.php';
?>

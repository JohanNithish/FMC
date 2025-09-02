<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$Comp=$_GET['comp'];
$UserName = $_SESSION['USERNAME'];
$MobileNo = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');
$Khm_group=$_GET['khm_group'];
$khm_title=$_GET['khm_title'];
$Pagename=basename($_SERVER['PHP_SELF']);

$Category=$_GET['category'];


?>
<style type="text/css">
   
</style>

 <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/jquery-ui.min.js"></script>
   
<div class="page-breadcrumb  d-sm-flex align-items-center mb-3 wow fadeInDown">

<!-- <div class="breadcrumb-title pe-3">KHM</div> -->
<div class="breadcrumb-khm">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item " aria-current="page"><a href="group-khm.php" class="color-a"> Home</a></li>
<li class="breadcrumb-item active" aria-current="page"><a href="khm.php?khm_group=<?=$Khm_group ?>" class="color-a"> <?=$khm_group ?> ( Group )</a></li>
<li class="breadcrumb-item active" aria-current="page"><a href="" class="color-a" id="pgreload"><?=$khm_title ?> ( Topic )</a></li>

<? if($Category!=''){ ?>
<li class="breadcrumb-item active" aria-current="page"><a href="view-khm.php?khm_group=<?=$Category ?>"> <?=$Category ?></a></li>
<? } ?>


</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<a href="view-khm.php?khm_group=<?=$Khm_group; ?>&khm_title=<?=$khm_title; ?>&msg=<?=$khm_title; ?> updated&category=<?=$Category; ?>" class="btn btn-success " >Update</a>
 <a href="view-khm.php?khm_group=<?=$Khm_group ?>&khm_title=<?=$khm_title ?>" class="submitbox btn btn-danger ">Back</a>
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

$select_question=mysqli_query($conn,"select * from khm where phone_number='$MobileNo' and khm_group='$khm_group' and khm_title='$khm_title' and category='' GROUP BY cast(sorting_order as unsigned) ASC");
$Count_Question  = mysqli_num_rows($select_question);
 ?>
<table id="" class="table table-bordered khm-t-table" >
<thead class="khm-t-head">
<tr>
<th class=ktn-table-r-border></th>
<th class="ktn-table-r-border txt-cent" >SNO</th>
<th><?=$Khm_group ?></th>
<th>Seeding Days</th>
</tr>
</thead>
<??>
<tbody class="row_position khm-color" style="cursor: move;" >
<? $SNo=0; while($row_question = mysqli_fetch_array($select_question))
 {
$SNo = $SNo + 1;
$RID=$row_question['id'];
$txt_question=$row_question['question'];
$Khm_group=$row_question['khm_group'];
$seeding_date=$row_question['seeding_date'];
$completed_status=$row_question['completed_status'];
$sorting_order=$row_question['sorting_order'];
 ?>
<tr  id="<?php echo $RID; ?>">
<td class="dot-btn"><img src="assets/images/Our/dots.png" class="dot-img"></td>
<td class="ktn-sno"><span id="SetSno<?php echo $RID; ?>"><?=$SNo; ?></span></td>
<td class="khm-txt v-m">
 
<input type="text" class="form-control txt-bx-khm" id="inputtxt" name="question" placeholder="" onchange="getid('<?=$SNo; ?>',this.value)" value='<?=$txt_question; ?>'  >
<input type="hidden" id="qid<?=$SNo; ?>" value="<?=$RID; ?>" >
</td>
<td class="wid-4 clr-red " style="border-width: 0 1px;">
     <? if ($completed_status==0) { ?> 
  <input type="date" name="date" class="date_input m-10" id="D<?=$SNo; ?>"  onchange="getdate('<?=$SNo; ?>',this.value)" value="<?=$seeding_date; ?>"><? } else{ ?> <img src="assets/images/Our/check.png" class="mt-2" width="20px;"> <? } ?><br>
  <? if ($seeding_date!='') { ?>
 
  <?
$start_date = strtotime($currentdate);
$end_date = strtotime($seeding_date);
$rem_days = ($end_date - $start_date)/60/60/24;
?> <label class="clr-red txt-label-khm" id="DAY<?=$SNo; ?>"><?=$rem_days; ?> Days Remaining</label>
</td><? } else { ?><label class="clr-red txt-label-khm" id="DAY<?=$SNo; ?>"></label><? } ?>
<?  if($Category==''){ 
$select_view=mysqli_query($conn,"select * from khm where phone_number='$MobileNo' and khm_group='$txt_question' and category='$khm_group' ");
$Count_view  = mysqli_num_rows($select_view);
 ?>
<? } ?>
</tr><? } ?>

</tbody>
<tbody >
<? 
//$SNO=25-$SNo;  

for($i=$SNo+1; $i<=25; $i++)
 {

 ?>
<tr  id="<?php echo $RID; ?>">
<td class="dot-btn"></td>
<td class="ktn-sno"><?=$i; ?></td>
<td class="khm-txt">
 <input type="text" class="form-control txt-bx-khm" id="inputtxt" name="question" placeholder="" onchange="getid('<?=$i; ?>',this.value)"   >
 <input type="hidden" id="qid<?=$i; ?>" value=""  >
</td>
<td class="wid-4">
  <input type="date" name="date" class="date_input m-10" id="D<?=$i; ?>" onchange="getdate('<?=$i; ?>',this.value)" readonly>

  <br>
  <label class="clr-red txt-label-khm" id="DAY<?=$i; ?>"></label>
</td>
</tr><? } ?>

</tbody>
</table>
</div>
</div>
</div>
</div>
<label id="output"></label>
<label id="outss"></label>
<script language="javascript">
    var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0');
    var yyyy = today.getFullYear();

    today = yyyy + '-' + mm + '-' + dd;
    $('.date_input').attr('min',today);
      $('#D1').datepicker({onSelect: restrictDates});
</script>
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
    var IdVal = $("#qid"+qno).val();
    if(question!=''){
 $("#D"+qno).prop("readonly", false);
}
$.ajax({
url: "ajax-khm.php", 
type: "POST",
data: "IdVal="+IdVal+"&Qno="+qno+"&Question="+question+"&khm_group=<?=$Khm_group; ?>"+"&khm_title=<?=$khm_title; ?>"+"&edit=edit",
success: function(result){
$("#output").html(result);
}});
}

function getdate(qno,date){
   var IdVal = $("#qid"+qno).val();

$.ajax({
url: "ajax-khm-date.php", 
type: "POST",
data: "IdVal="+IdVal+"&date="+date,
success: function(result){
$("#output").html(result);
}});

 var utc = new Date().toJSON().slice(0,10).replace(/-/g,'-');
    var startDay = new Date(utc);
     var endDay = new Date(date);
     var millisecondsPerDay = 1000 * 60 * 60 * 24;

     var millisBetween = endDay.getTime() - startDay.getTime();
     var days = millisBetween / millisecondsPerDay;

      var diff= Math.floor(days);
      if(diff !=''){
 $("#DAY"+qno).html(diff+' Days Remaining');
      }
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

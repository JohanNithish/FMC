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


 <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/jquery-ui.min.js"></script>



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
 ?>
<table id="" class="table table-bordered khm-t-table" >
<thead class="khm-t-head">
<tr>
<th class=ktn-table-r-border></th>
<th class="ktn-table-r-border txt-cent" >SNO</th>
<th class="text-center"><?=$Category ?></th>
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
 ?>
<tr  id="<?php echo $RID; ?>">
<td class="dot-btn"><img src="assets/images/Our/dots.png" class="dot-img"></td>
<td class="ktn-sno"><span id="SetSno<?php echo $RID; ?>"><?=$SNo; ?></span></td>
<td class="khm-txt v-m">
 
<input type="text" class="form-control txt-bx-khm" id="inputtxt" name="question" placeholder="KHM..."  value='<?=$txt_question; ?>' >
<input type="hidden" id="qid<?=$SNo; ?>" value="<?=$RID; ?>" >
</td>

</tr><? } ?>

</tbody>
<tbody >


</tbody>
</table>
</div>
</div>
</div>
</div>

<div class="popup-box" id="hid" style="display: block; visibility: hidden">
<div class="transparent-layer"></div>
<div class="popup-inner" style="">
<div class="popup-msg">Time's up</div>
<button class="btn btn-primary"  id="js-resetTimer" onClick="getfreeze3('0')" >Do you want extra 3 mins?</button>
<a href="javascript:void();" onclick="onsubmitform();" class="btn btn-danger" style="margin-top: 10px;">Complete</a>
</div>
</div>
<label id="output"></label>
<label id="outss"></label>
<script type="text/javascript">

var interval;
function countdown(type) {
clearInterval(interval);
interval = setInterval( function() {
var timer = $('.js-timeout').html();
timer = timer.split(':');
var minutes = timer[0];
var seconds = timer[1];
seconds -= 1;

if (minutes < 0) return;
else if (seconds < 0 && minutes != 0) {
minutes -= 1;
seconds = 59;
}
else if (seconds < 10 && length.seconds != 2) seconds = '0' + seconds;

$('.js-timeout').html(minutes + ':' + seconds);

if (minutes == 0 && seconds == 0) clearInterval(interval);
}, 1000);

}
// $('#js-startTimer').click(function () {

// });
$('#js-resetTimer').click(function () {
$('.js-timeout').text("03:00");
countdown();
});

</script> 

<script type="text/javascript">
function getfreeze3(freeze3){
document.getElementById("hid").style.visibility = "hidden";
$(".txt-bx-khm").prop("readonly", false);
document.getElementById("exttime").style.display = "block";
}
</script>
<script type="text/javascript">
$('.js-timeout').on('DOMSubtreeModified',function(){
const extTime = document.querySelector("#exttime");
const ExtTime = extTime.textContent;
if(ExtTime == "00:00" || ExtTime == "0:00"){
document.getElementById("hid").style.visibility = "visible";
$(".txt-bx-khm").prop("readonly", true);
}
})
</script>
<script type="text/javascript">
$('.js-timeout').text("03:00");
countdown();
</script>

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
url: "ajax-sub-khm.php", 
type: "POST",
data: "IdVal="+IdVal+"&Qno="+qno+"&Question="+question+"&khm_group=<?=$Khm_group?>"+"&khm_title=<?=$khm_title?>"+"&category=<?=$Category; ?>",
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

function onsubmitform(){
window.location.href = 'add-subkhm-step3.php?khm_group=<?=$Khm_group; ?>&khm_title=<?=$khm_title; ?>&category=<?=$Category; ?>';
}


</script>

<?php
}
include 'template.php';
?>

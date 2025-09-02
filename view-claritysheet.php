<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
include "image-upload-script.php";
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$MobileNo = $_SESSION['PHNUMBER'];

$select_answer=mysqli_query($conn,"select (select answer from answer where q_no = '1' and phone_number='$MobileNo' limit 1) as Answer1,(select answer from answer where q_no = '2' and phone_number='$MobileNo' limit 1) as Answer2,(select answer from answer where q_no = '3' and phone_number='$MobileNo' limit 1) as Answer3,(select answer from answer where q_no = '4' and phone_number='$MobileNo' limit 1) as Answer4,(select answer from answer where q_no = '5' and phone_number='$MobileNo' limit 1) as Answer5,(select answer from answer where q_no = '6' and phone_number='$MobileNo' limit 1) as Answer6,(select answer from answer where q_no = '7' and phone_number='$MobileNo' limit 1) as Answer7,(select answer from answer where q_no = '8' and phone_number='$MobileNo' limit 1) as Answer8,(select answer from answer where q_no = '9' and phone_number='$MobileNo' limit 1) as Answer9,(select answer from answer where q_no = '10' and phone_number='$MobileNo' limit 1) as Answer10,(select plan from milestone where mobile = '$MobileNo' group by plan) as Answer11,(select answer from answer where q_no = '12' and phone_number='$MobileNo' limit 1) as Answer12,(select seeding_date from milestone where mobile = '$MobileNo' group by plan) as Answer13, (select seeding_time from milestone where mobile = '$MobileNo' group by plan) as seedingTime,(select answer from answer where q_no = '14' and phone_number='$MobileNo' limit 1) as Answer14,(select answer from answer where q_no = '16' and phone_number='$MobileNo' limit 1) as Answer16,(select answer from answer where q_no = '17' and phone_number='$MobileNo' limit 1) as Answer17,(select answer from answer where q_no = '19' and phone_number='$MobileNo' limit 1) as Answer19,(select answer from answer where q_no = '20' and phone_number='$MobileNo' limit 1) as Answer20");  
$select_answer21=mysqli_query($conn,"select * from traffic_group where mobile='$MobileNo' ");
while($row_21 = mysqli_fetch_array($select_answer21)){
$Answer21=$Answer21.$row_21['title'].", ";
}

$select_answer19=mysqli_query($conn,"select * from milestone where mobile='$MobileNo' order by id asc limit 3");
while($row_19 = mysqli_fetch_array($select_answer19)){
$Answer19=$Answer19.$row_19['subtopic'].", ";
}

$sel_TotalAmount=mysqli_query($conn,"select COALESCE(sum(monthly_amount),0) as MonthlyTotal from expenses where mobile='$MobileNo'");
$rowtotal = mysqli_fetch_array($sel_TotalAmount);

$sel_tofeed = mysqli_query($conn,"select * from tofeed where mobile='$MobileNo'");
if(mysqli_num_rows($sel_tofeed) >> 0){
$rowfeed=mysqli_fetch_array($sel_tofeed);
foreach($rowfeed as $K1=>$V1) $$K1 = $V1;
$TotalExpenses = round($rowtotal['MonthlyTotal'],2);
$Turnover_percentage = round(100/$entire_expense,2);
$Answer18 = round($TotalExpenses*$Turnover_percentage);
}
?>

<div class="row align-items-center">
	<div class="col-xl-4 wow fadeInLeft">
	<img src="assets/images/Our/fmc-3.webp" class="w-100 affer-bg">
</div>
<div class="col-xl-8 wow fadeInRight">
<div class="row">
<div class="col-xl-6  md-none  ">
  <h4 class="clarity-sheet-main ">Clarity <span class="text-white">Sheets</span></h4> </div><div class="col-xl-6 text-end md-none "><a href="answer.php" class="btn btn-success ">Edit</a></div></div>
<form action="#" method="post" class="mpad-10" enctype="multipart/form-data" onsubmit="return validateForm(this)" name="form1">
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

<div class="col-xl-12 mpad-5">

    <div class=" border-0 border-4 border-primary">

    <p class="claritysheet-title" id="print">THE PURPOSE OF MY LIFE IS TO BE SUCCESSFUL AND A
HAPPIEST PERSON ON THIS PLANET BY<span class="txt-theme">
BALANCING MY WHEEL OF LIFE.</span><br> TO LIVE MY PURPOSE, I’M CREATING MY ECO-SYSTEM THROUGH
PERSONAL BRANDING BY SPENDING JUST 20% OF MY BUSINESS
TIME TO IMPROVE THE CLARITY, CULTURE AND SYSTE</p>


<?
$row_answer = mysqli_fetch_array($select_answer);
$AnswerMulti = $Answer18 * 10;
$AnswerDivi = round($Answer18 / 128,2);
$Para1 = "<p class=' mt-4 claritysheet-title'>I’M BECOMING <span class='txt-theme'>".$row_answer['Answer1']."</span> BY BEING CONSISTENT IN <span class='txt-theme'>".$row_answer['Answer10'].
"</span> BY PROVIDING SOLUTION TO THE PROBLEM OF <span class='txt-theme'>".$row_answer['Answer3']."</span> THROUGH <span class='txt-theme'>".$row_answer['Answer4']."</span> FOR <span class='txt-theme'> ".$row_answer['Answer6']."</span> USING <span class='txt-theme'>".$row_answer['Answer5']."</span></p>";

$Para2 = "<p class=' mt-4 claritysheet-title'>TO CREATE MY ECO-SYSTEM OF <span class='txt-theme'>".$row_answer['Answer3']."</span> MY VISION IS TO <span class='txt-theme'>".$row_answer['Answer7'].
"</span> MY MISSION IS TO <span class='txt-theme'>".$row_answer['Answer8']."</span> MY GOAL IS <span class='txt-theme'>".$row_answer['Answer9']."</span></p>";


$Para3 = "<p class=' mt-4 claritysheet-title'>TO CREATE MY FORTUNE, I’M INVESTING 20% OF MY TIME IN <span class='txt-theme'>".$row_answer['Answer14']."</span> TO REACH MY NEXT MILESTONE OF
 <span class='txt-theme'>".$row_answer['Answer11'].
"</span> AND I’M GETTING MY <span class='txt-theme'>".$row_answer['Answer12']."</span> AS MY SAG ON <span class='txt-theme'>".date('d-m-Y',strtotime($row_answer['Answer13']))."&nbsp;&nbsp;".DateTime::createFromFormat('g:i:A', $row_answer['seedingTime'])->format('g:i A')."</span> BY TAKING ACTION ON MY PLANS</p>";


$Para4 = "<p class=' mt-4 claritysheet-title'>I CAN EASILY ACHIEVE MY MILESTONE BY
IMPROVING MY VALUE (SKILL/KNOWLEDGE) IN <span class='txt-theme'>".$row_answer['Answer6']."</span> TO SETTLE IN MY BUSINESS AND TO LIVE MY INFINITE LIFESTYLE,
THE AREAS I NEED TO MEASURE THROUGH TRAFFIC LIGHT ARE
 <span class='txt-theme'>".rtrim($Answer21, ', ')."</span></p>";


$Para5 = "<p class=' mt-4 claritysheet-title'>ACHIEVING LONG-TERM FINANCIAL GOAL OF <span class='txt-theme'>₹".$AnswerMulti."</span> IS EASIER THAN THE SHORT TERM FINANCIAL GOAL OF <span class='txt-theme'>₹".$Answer18.
"</span> WHEN I CONSIDER MY PER HOUR VALUE AS <span class='txt-theme'>₹".$AnswerDivi."</span> AND MY FOCUS ON TOP-3 AREAS ARE <span class='txt-theme'>".rtrim($Answer19, ', ')."</span> AND TOP 3 AREAS WHERE I WANT TO REPLACE ME ARE <span class='txt-theme'> ".$row_answer['Answer20']."</span></p>";

$Para6 = "<p class=' mt-4 claritysheet-title'>TO BALANCE MY WHEEL OF BUSINESS, MY CODE OF ETHICS ARE

<br>BUSINESS: <span class='txt-theme'>".$row_answer['Answer17']."</span> <br>PERSONAL: 
 <span class='txt-theme'>".$row_answer['Answer16']."</span></p>";

 ?>
<?=$Para1; ?>
<?=$Para2; ?>
<?=$Para3; ?>
<?=$Para4; ?>
<?=$Para5; ?>
<?=$Para6; ?>
 </div>



  </div>

 
</form>
<script>

function getid(val){
var answer = $("#answer"+qno).val();
if(answer == ''){
$("#answer"+qno).css('border','1px solid red');
return false;
}else{
  $("#answer"+qno).css('border','1px solid #ced4da');
}  
$.ajax({
url: "update_answers.php", 
type: "POST",
data: "q_no="+qno+"&answer="+answer+"&type="+type,
success: function(result){
if(result == 'Inserted'){
$("#Add"+qno).hide();
$("#Update"+qno).show();
}else{
$("#Add"+qno).hide();
$("#Update"+qno).show();
}
}});
}
</script>
<script type="text/javascript">
	var content = 'THE PURPOSE OF MY LIFE IS TO BE SUCCESSFUL AND A HAPPIEST PERSON ON THIS PLANET BY<span class="txt-theme"> BALANCING MY WHEEL OF LIFE.</span><br> TO LIVE MY PURPOSE, I’M CREATING MY ECO-SYSTEM THROUGH PERSONAL BRANDING BY SPENDING JUST 20% OF MY BUSINESS TIME TO IMPROVE THE CLARITY, CULTURE AND SYSTE';

var ele = '<span>' + content.split('').join('</span><span>') + '</span>';


$(ele).hide().appendTo('#print').each(function (i) {
    $(this).delay(100 * i).css({
        display: 'inline',
        opacity: 0
    }).animate({
        opacity: 1
    }, 100);
});
</script>
<script type="text/javascript">

</script>
<?php
}
include 'template.php';
?>
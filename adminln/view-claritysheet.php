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

$select_answer=mysqli_query($conn,"select (select answer from answer where q_no = '1' and phone_number='$MobileNo' limit 1) as Answer1,(select answer from answer where q_no = '2' and phone_number='$MobileNo' limit 1) as Answer2,(select answer from answer where q_no = '3' and phone_number='$MobileNo' limit 1) as Answer3,(select answer from answer where q_no = '4' and phone_number='$MobileNo' limit 1) as Answer4,(select answer from answer where q_no = '5' and phone_number='$MobileNo' limit 1) as Answer5,(select answer from answer where q_no = '6' and phone_number='$MobileNo' limit 1) as Answer6,(select answer from answer where q_no = '7' and phone_number='$MobileNo' limit 1) as Answer7,(select answer from answer where q_no = '8' and phone_number='$MobileNo' limit 1) as Answer8,(select answer from answer where q_no = '9' and phone_number='$MobileNo' limit 1) as Answer9,(select answer from answer where q_no = '10' and phone_number='$MobileNo' limit 1) as Answer10,(select answer from answer where q_no = '11' and phone_number='$MobileNo' limit 1) as Answer11,(select answer from answer where q_no = '12' and phone_number='$MobileNo' limit 1) as Answer12,(select answer from answer where q_no = '13' and phone_number='$MobileNo' limit 1) as Answer13,(select answer from answer where q_no = '14' and phone_number='$MobileNo' limit 1) as Answer14,(select answer from answer where q_no = '15' and phone_number='$MobileNo' limit 1) as Answer15,(select answer from answer where q_no = '16' and phone_number='$MobileNo' limit 1) as Answer16,(select answer from answer where q_no = '17' and phone_number='$MobileNo' limit 1) as Answer17,(select answer from answer where q_no = '18' and phone_number='$MobileNo' limit 1) as Answer18,(select answer from answer where q_no = '19' and phone_number='$MobileNo' limit 1) as Answer19,(select answer from answer where q_no = '20' and phone_number='$MobileNo' limit 1) as Answer20,(select answer from answer where q_no = '21' and phone_number='$MobileNo' limit 1) as Answer21");  


?>

<div class="row">
<div class="col-xl-2 "></div>
<div class="col-xl-8">
  <h4 class="clarity-sheet-main">Clarity Sheets</h4> </div><div class="col-xl-2 "><a href="answer.php" class="btn btn-success ">Edit</a></div></div>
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
<div class="col-xl-2 "></div>
<div class="col-xl-8 ">

    <div class=" border-0 border-4 border-primary">

    <p class="claritysheet-title">THE PURPOSE OF MY LIFE IS TO BE SUCCESSFUL AND A
HAPPIEST PERSON ON THIS PLANET BY<span class="color-red">
BALANCING MY WHEEL OF LIFE.</span><br> TO LIVE MY PURPOSE, I’M CREATING MY ECO-SYSTEM THROUGH
PERSONAL BRANDING BY SPENDING JUST 20% OF MY BUSINESS
TIME TO IMPROVE THE CLARITY, CULTURE AND SYSTE</p>


<?
$row_answer = mysqli_fetch_array($select_answer);
$Answer18 = $row_answer['Answer18'];
$AnswerMulti = $Answer18 * 10;
$AnswerDivi = round($Answer18 / 128,2);
$Para1 = "<p class=' mt-4 claritysheet-title'>I’M BECOMING <span class='color-red'>".$row_answer['Answer1']."</span> BY BEING CONSISTENT IN <span class='color-red'>".$row_answer['Answer10'].
"</span> BY PROVIDING SOLUTION TO THE PROBLEM OF <span class='color-red'>".$row_answer['Answer3']."</span> THROUGH <span class='color-red'>".$row_answer['Answer4']."</span> FOR <span class='color-red'> ".$row_answer['Answer6']."</span> USING <span class='color-red'>".$row_answer['Answer5']."</span></p>";

$Para2 = "<p class=' mt-4 claritysheet-title'>TO CREATE MY ECO-SYSTEM OF <span class='color-red'>".$row_answer['Answer3']."</span> MY VISION IS TO <span class='color-red'>".$row_answer['Answer7'].
"</span> MY MISSION IS TO <span class='color-red'>".$row_answer['Answer8']."</span> MY GOAL IS <span class='color-red'>".$row_answer['Answer9']."</span></p>";


$Para3 = "<p class=' mt-4 claritysheet-title'>TO CREATE MY FORTUNE, I’M INVESTING 20% OF MY TIME IN <span class='color-red'>".$row_answer['Answer14']."</span> TO REACH MY NEXT MILESTONE OF
 <span class='color-red'>".$row_answer['Answer11'].
"</span> AND I’M GETTING MY <span class='color-red'>".$row_answer['Answer12']."</span> AS MY SAG ON <span class='color-red'>".$row_answer['Answer13']."</span> BY TAKING ACTION ON MY PLANS</p>";


$Para4 = "<p class=' mt-4 claritysheet-title'>I CAN EASILY ACHIEVE MY MILESTONE BY
IMPROVING MY VALUE (SKILL/KNOWLEDGE) IN <span class='color-red'>".$row_answer['Answer6']."</span> TO SETTLE IN MY BUSINESS AND TO LIVE MY INFINITE LIFESTYLE,
THE AREAS I NEED TO MEASURE THROUGH TRAFFIC LIGHT ARE
 <span class='color-red'>".$row_answer['Answer21']."</span></p>";


$Para5 = "<p class=' mt-4 claritysheet-title'>ACHIEVING LONG-TERM FINANCIAL GOAL OF <span class='color-red'>".$AnswerMulti."</span> IS EASIER THAN THE SHORT TERM FINANCIAL GOAL OF <span class='color-red'>".$row_answer['Answer18'].
"</span> WHEN I CONSIDER MY PER HOUR VALUE AS <span class='color-red'>".$AnswerDivi."</span> AND MY FOCUS ON TOP-3 AREAS ARE <span class='color-red'>".$row_answer['Answer19']."</span> AND TOP 3 AREAS WHERE I WANT TO REPLACE ME ARE <span class='color-red'> ".$row_answer['Answer20']."</span></p>";

$Para6 = "<p class=' mt-4 claritysheet-title'>TO BALANCE MY WHEEL OF BUSINESS, MY CODE OF ETHICS ARE

<br>BUSINESS: <span class='color-red'>".$row_answer['Answer16']."</span> <br>PERSONAL: 
 <span class='color-red'>".$row_answer['Answer17']."</span></p>";

 ?>
<?=$Para1; ?>
<?=$Para2; ?>
<?=$Para3; ?>
<?=$Para4; ?>
<?=$Para5; ?>
<?=$Para6; ?>
 </div>



  </div>
<div class="col-xl-2 "></div>
 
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
<?php
}
include 'template.php';
?>
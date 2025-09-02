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
$Pagename=basename($_SERVER['PHP_SELF']);
$Category=$_GET['category'];
$Khm_group=$_GET['khm_group'];
$Edit=$_GET['edit'];
?>
<style type="text/css">
.popup-overlay {
display: none;
position: fixed;
top: 0;
left: 0;
width: 100%;
height: 100%;
background: rgba(0, 0, 0, 0.5);
justify-content: center;
align-items: center;
z-index: 999;
}

.popup-container {
background-color: white;
border-radius: 8px;
box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);
overflow: hidden;
width: 30em;
opacity: 0;
transform: scale(0.8);
transition: all 0.3s ease-in-out;
}

.popup-card {
padding: 20px;
text-align: center;
}

.popup-card h2 {
font-size: 24px;
margin-bottom: 10px;
}

.popup-card p {
font-size: 16px;
margin-bottom: 20px;
}

#close-popup {
background-color: #007bff;
color: white;
border: none;
padding: 10px 20px;
border-radius: 4px;
cursor: pointer;
font-size: 18px;
}

#close-popup:hover {
background-color: #0056b3;
}
</style>
<script src="assets/js/jquery-3.6.0.min.js"></script>
<script src="assets/js/jquery-ui.min.js"></script>
<?  if($Category != ''){   ?>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">KHM</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-af251c"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page"><a href="khm.php">List KHM</a> </li>
<li class="breadcrumb-item active" aria-current="page"><a href="view-khm.php?khm_group=<?=$Category ?>"> <?=$Category ?></a></li>
<li class="breadcrumb-item active" aria-current="page"><?=$Khm_group ?></li>
</ol>
</nav>
</div>
</div>
<h6 class="mb-0 text-uppercase"><?=$Khm_group ?></h6>
<div class="back-btn">
<a href="view-khm.php?khm_group=<?=$Category ?>"><i class="bx bx-arrow-back"></i></a>
</div>
<hr/>
<? }   ?>
<div id="exist-msg" style="display: none;">
<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Warning!!</h6>
<div class="text-white">KHM Group already exists.</div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
</div>
<div class="timer-div" id="time-stater" style="<? if($Category != ''){ echo 'display: none;'; } ?>">
<div class="khm-add">
<h3>Add KHM </h3>
<div class="timer-div">
<div class="col-lg-12">
<label for="inputMenu" class="form-label">KHM Group</label>
<!-- <input type="text" class="form-control " id="khm_group" name="khm_group" value="<?=$Khm_group ?>" placeholder="KHM Group" > -->
<select class="form-select" name="khm_group" id="khm_group"  onChange="khm_group(this.value);" required>
<option selected="">Select Group</option>
<? 
$sql=mysqli_query($conn,"select * from  group_khm where phone_number='$MobileNo' ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['khm_group']?>" <? if($row['khm_group'] == $khm_group) { ?>selected<? } ?> ><? echo stripslashes($row['khm_group']);?></option>
<?
}
?>  </select>
<label for="inputMenu" class="form-label" style="margin-top: 10px; ">KHM Topic</label>
<input type="text" class="form-control " id="khm_title" name="khm_title" value="" placeholder="KHM Topic" >
</div>
</div>
<div class="timer-div" >
<button id="js-startTimer" class="btn btn-primary" onClick="disoff(0);">Start</button>
<br>
</div>

<div class="txt-cent"><a href="group-khm.php" class="btn clr-r text-white">Back</a></div>
<!-- (B) AUDIO PLAYERS -->
<div class="audiosec mt-2" id="audio1">
<button class="audiobtns " id="myDiv" onClick="disaudio(0)">
<span class="audio">
<i class="bx bx-volume-full"></i>
<p><strong>Help</strong><br></p>
</span>
</button></div>
<div class="aWrap" data-src="assets/audio/fmc.mp3" id="audio2" style="visibility:hidden; height: 0px;">
<button class="aPlay" disabled><span class="aPlayIco "><i class="bx bx-play"></i></span></button>
<div class="range">
<span class="under-ranger"></span>
<input class="aSeek" type="range" min="0" value="0" step="1" disabled><span class="change-range"></span>
</div>
<div class="aCron">
<span class="aNow"></span> / <span class="aTime"></span>
</div>
<div class="volume-container">
<span class="aVolIco"><i class="bx bxs-volume-full"></i></span>
<div class="range-volume">
<span class="under-ranger"></span>
<input class="aVolume" type="range" min="0" max="1" value="1" step="0.1" disabled><span class="change-range"></span>
</div>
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
<div class="card bg-theme" id="khm"  style="<? if($Category != ''){ echo 'display: block;'; }
else{
echo "display: none;";
} ?>">
<div class="card-body" id="" >
<div class="table-responsive">
<? 
$select_question=mysqli_query($conn,"select * from khm where phone_number='$MobileNo' ORDER BY cast(sorting_order as unsigned) ASC");
$Count_Question  = mysqli_num_rows($select_question);
?>
<table id="" class="table table-bordered khm-t-table" >
<thead class="khm-t-head">
<tr>
<th class="ktn-table-r-border txt-cent" >#</th>
<th class="text-center">Question</th>
<!-- <th>Seeding Days</th>
 --></tr>
</thead>
<tbody>
<? 
for($i=0; $i<25; $i++)
{
$SNo = $i + 1; 
if($Category!=''){
$select_question_2=mysqli_query($conn,"select * from khm where sorting_order='$SNo'and phone_number='$MobileNo' and category='$Category' and khm_group='$Khm_group' ");
$row_question_2 = mysqli_fetch_array($select_question_2);
$txt_question=$row_question_2['question'];
}
?>
<tr  id="<?php echo $SNo; ?>" class="">
<td class="ktn-sno"><?=$SNo; ?></td>
<td class="v-m">
<input type="text" class="form-control txt-bx-khm" id="Q<?=$SNo; ?>"  name="question" placeholder="KHM..." onchange="getid('<?=$SNo; ?>',this.value)" value="<?=$txt_question ?>" >
<input type="hidden" id="qid<?=$SNo; ?>" value="" >
</td>
<!-- <td class="wid-4">
<input type="date" name="date" class="date_input m-10" id="D<?=$SNo; ?>" onchange="getdate('<?=$SNo; ?>',this.value)" readonly>
<br>
<label class="clr-red txt-label-khm" id="DAY<?=$SNo; ?>"></label>
</td> -->
</tr><? } ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
<label id="output"></label>
<script language="javascript">
var today = new Date();
var dd = String(today.getDate()).padStart(2, '0');
var mm = String(today.getMonth() + 1).padStart(2, '0');
var yyyy = today.getFullYear();

today = yyyy + '-' + mm + '-' + dd;
$('.date_input').attr('min',today);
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
var khm_group = $("#khm_group").val(); 
var khm_title = $("#khm_title").val(); 
var category = $("#category").val();

var IdVal = $("#qid"+qno).val();
var quest = $("#Q"+qno).val(); 

if(quest!=''){
$("#D"+qno).prop("readonly", false);
}
$.ajax({
url: "ajax-khm.php", 
type: "POST",
data: "IdVal="+IdVal+"&Qno="+qno+"&Question="+question+"&khm_group="+khm_group+"&khm_title="+khm_title+"&category=<?=$Category; ?>",
success: function(result){
$("#output").html(result);
}});
}
function getdate(qno,date){


var IdVal = $("#qid"+qno).val();


$.ajax({
url: "ajax-khm-date.php", 
type: "POST",
data: "IdVal="+IdVal+"&Qno="+qno+"&date="+date,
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
function  disoff(btn){
var Khm_title = $("#khm_title").val();
var Khm_group = $("#khm_group").val();

$.ajax({
url: "fetch-group.php", 
type: "POST",
data: "btn="+Khm_title+"&khm_group="+Khm_group,
success: function(result){

// document.getElementById("exist-msg").style.display = "block";
if(result == 0){

if(Khm_group == 'Select Group'){
document.getElementById("khm_group").style.border = " 2px solid red";
}
if(Khm_title == ''){
document.getElementById("khm_title").style.border = " 2px solid red";
}

if(Khm_group != 'Select Group' && Khm_title != '' ){
document.getElementById("time-stater").style.display = "none";
document.getElementById("timer").style.visibility = "visible";
document.getElementById("khm").style.display = "block";
document.getElementById("submit").style.visibility = "visible";
$('.js-timeout').text("07:00");
countdown();
}
}else{
document.getElementById("exist-msg").style.display = "block";
return false;
}
}});

}
</script>
<script type="text/javascript">
function  disaudio(){
document.getElementById("audio1").style.display = "none";
document.getElementById("audio2").style.visibility = "visible";
document.getElementById("audio2").style.height = "auto";
}
</script>

<script type="text/javascript">

var timeString = (secs) => {
// (A1) HOURS, MINUTES, SECONDS
let ss = Math.floor(secs),
hh = Math.floor(ss / 3600),
mm = Math.floor((ss - hh * 3600) / 60);
ss = ss - hh * 3600 - mm * 60;

// (A2) RETURN FORMATTED TIME
if (hh > 0) {
mm = mm < 10 ? "0" + mm : mm;
}
ss = ss < 10 ? "0" + ss : ss;
return hh > 0 ? `${hh}:${mm}:${ss}` : `${mm}:${ss}`;
};

function setProgress(elTarget) {
let divisionNumber = elTarget.getAttribute("max") / 100;
let rangeNewWidth = Math.floor(elTarget.value / divisionNumber);
if (rangeNewWidth > 95) {
elTarget.nextSibling.style.width = "95%";
} else {
elTarget.nextSibling.style.width = rangeNewWidth + "%";
}
}

for (let i of document.querySelectorAll(".aWrap")) {
// (B) AUDIO + HTML SETUP + FLAGS
i.audio = new Audio(encodeURI(i.dataset.src));
(i.aPlay = i.querySelector(".aPlay")),
(i.aPlayIco = i.querySelector(".aPlayIco")),
(i.aNow = i.querySelector(".aNow")),
(i.aTime = i.querySelector(".aTime")),
(i.aSeek = i.querySelector(".aSeek")),
(i.aVolume = i.querySelector(".aVolume")),
(i.aVolIco = i.querySelector(".aVolIco"));
i.seeking = false; // user is dragging the seek bar

// (C) PLAY & PAUSE
// (C1) CLICK TO PLAY/PAUSE
// $('#js-startTimer').onclick = () => {
//   if (i.audio.pause) {
//     i.audio.pause();
//   } 
// };
i.aPlay.onclick = () => {
if (i.audio.paused) {
i.audio.play();
} else {
i.audio.pause();
}
};

// (C2) SET PLAY/PAUSE ICON
i.audio.onplay = () => (i.aPlayIco.innerHTML = '<i class="bx bx-pause"></i>');
i.audio.onpause = () => (i.aPlayIco.innerHTML = '<i class="bx bx-play"></i>');

// (D) TRACK PROGRESS & SEEK TIME
// (D1) TRACK LOADING
i.audio.onloadstart = () => {
i.aNow.innerHTML = "Loading";
i.aTime.innerHTML = "";
};

// (D2) ON META LOADED
i.audio.onloadedmetadata = () => {
// (D2-1) INIT SET TRACK TIME
i.aNow.innerHTML = timeString(0);
i.aTime.innerHTML = timeString(i.audio.duration);

// (D2-2) SET SEEK BAR MAX TIME
i.aSeek.max = Math.floor(i.audio.duration);

// (D2-3) USER CHANGE SEEK BAR TIME
i.aSeek.oninput = () => (i.seeking = true); // prevents clash with (d2-4)
i.aSeek.onchange = () => {
i.audio.currentTime = i.aSeek.value;
if (!i.audio.paused) {
i.audio.play();
}
i.seeking = false;
};

// (D2-4) UPDATE SEEK BAR ON PLAYING
i.audio.ontimeupdate = () => {
if (!i.seeking) {
i.aSeek.value = Math.floor(i.audio.currentTime);
}
i.aNow.innerHTML = timeString(i.audio.currentTime);
let divisionNumber = i.aSeek.getAttribute("max") / 100;
let rangeNewWidth = Math.floor(i.aSeek.value / divisionNumber);
if (rangeNewWidth > 95) {
i.aSeek.nextSibling.style.width = "95%";
} else {
i.aSeek.nextSibling.style.width = rangeNewWidth + "%";
}
};
};

// (E) VOLUME
i.aVolIco.onclick = () => {
i.audio.volume = i.audio.volume == 0 ? 1 : 0;
i.aVolume.value = i.audio.volume;
i.aVolIco.innerHTML =
i.aVolume.value == 0
? '<i class="bx bxs-volume-mute"></i>'
: '<i class="bx bxs-volume-full"></i>';
if (i.aVolume.value == 0) {
i.aVolume.nextSibling.style.width = "0%";
} else {
i.aVolume.nextSibling.style.width = "95%";
}
};
i.aVolume.onchange = () => {
i.audio.volume = i.aVolume.value;
i.aVolIco.innerHTML =
i.aVolume.value == 0
? '<i class="bx bxs-volume-mute"></i>'
: '<i class="bx bxs-volume-full"></i>';
};

// (F) ENABLE/DISABLE CONTROLS
i.audio.oncanplaythrough = () => {
i.aPlay.disabled = false;
i.aVolume.disabled = false;
i.aSeek.disabled = false;
};
i.audio.onwaiting = () => {
i.aPlay.disabled = true;
i.aVolume.disabled = true;
i.aSeek.disabled = true;
};

i.aSeek.addEventListener("input", function () {
setProgress(this);
});
i.aVolume.addEventListener("input", function () {
setProgress(this);
});
}
function onsubmitform(){
var khm_group = $("#khm_group").val();
var khm_title = $("#khm_title").val();
window.location.href = 'add-khm-step2.php?khm_group='+khm_group+'&khm_title='+khm_title;
}
</script>
<?php
}
include 'template.php';
?>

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
if($Comp!=''){
  $update_complete=mysqli_query($conn,"update registration set is_kht_completed='Completed', modified_datetime='$currentTime' where phone_number='$MobileNo' ");
  $delete_unused = mysqli_query($conn,"delete from kht where question ='' and phone_number='$MobileNo' ");
  if($update_complete){
     $msg = 'Thank you for participating';
  }
}
$select_count=mysqli_query($conn,"select * from registration where is_kht_completed='Completed' and phone_number='$MobileNo' ");
$count_num = mysqli_num_rows($select_count);
?>


 <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/jquery-ui.min.js"></script>
<div class="timer-div" id="time-stater" style="<? if($count_num!=0){ echo "display: none"; } ?>">
 <div  class="timer">
            <i class="bx bx-time"></i>
            <ul type="none">
                <li><span>07</span>:</li>
                <li><span>00</span></li>   
            </ul>
            <button id="js-startTimer" class="btn btn-primary" onClick="disoff(0)">Start</button>
        </div> </div>
 <!-- (B) AUDIO PLAYERS -->
 <div class="audiosec " id="audio1">
<button class="audiobtns " id="myDiv" onClick="disaudio(0)">
<span class="audio">
<i class="bx bx-volume-full"></i>
<p><strong>Help</strong><br>Listen auto to know more</p>
</span>
</button></div>
<div class="aWrap" data-src="assets/audio/fmc.mp3" id="audio2" style="visibility:hidden;">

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

 <!-- (B) AUDIO PLAYERS ENDS --> 

 <div class="popup-box" id="hid" style="display: block; visibility: hidden">
                <div class="transparent-layer"></div>
                <div class="popup-inner" style="">
        
                  <div class="popup-msg">Time's up</div>
                  
                <button class="btn btn-primary"  id="js-resetTimer" onClick="getfreeze3('0')" >Do you want extra 3 mins?</button>
              
              <a href="kht.php?comp=completed" class="btn btn-danger" style="margin-top: 10px;">Complete Test</a>
            </div>
              </div>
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
<div class="card" id="kht" style="<? if($count_num!=0){ echo "display: block"; } else { echo "display: none"; } ?>">
<div class="card-body" id="" >
<div class="table-responsive">
<? 
$select_question=mysqli_query($conn,"select * from kht where phone_number='$MobileNo' ORDER BY cast(sorting_order as unsigned) ASC");
$Count_Question  = mysqli_num_rows($select_question);
 ?>
<table id="" class="table table-bordered kht-t-table" >
<thead class="kht-t-head">
<tr>
<th class=ktn-table-r-border></th>
<th class="ktn-table-r-border txt-cent" >SNO</th>
<th>Question</th>
</tr>
</thead>
<? if($count_num!=0){?>
<tbody  <? if($count_num!=0) { ?>class="row_position" style="cursor: move;"<? } ?>  >
<? $SNo=0; while($row_question = mysqli_fetch_array($select_question))
 {
$SNo = $SNo + 1;
$RID=$row_question['id'];
$txt_question=$row_question['question'];
 ?>
<tr  id="<?php echo $RID; ?>">
<td class="dot-btn">  <? if($count_num!=0){ ?><img src="assets/images/Our/dots.png" class="dot-img"><? } ?></td>
<td class="ktn-sno"><?=$SNo; ?></td>
<td>
<input type="text" class="form-control txt-bx-kht" id="inputtxt" name="question" placeholder="" onchange="getid('<?=$SNo; ?>',this.value)" value="<?=$txt_question; ?>" <? if($count_num!=0){ echo "readonly"; } ?> >
</td>
</tr><? } ?>
</tbody><?  } else{ ?>
<tbody>
<? 
for($i=0; $i<25; $i++)
{
  $SNo = $i + 1; 
  $select_question_2=mysqli_query($conn,"select * from kht where sorting_order='$SNo'and phone_number='$MobileNo' ");
  $row_question_2 = mysqli_fetch_array($select_question_2);
$txt_question=$row_question_2['question'];
?>
<tr  id="<?php echo $SNo; ?>" class="">
<td ></td>
<td class="ktn-sno"><?=$SNo; ?></td>
<td>
<input type="text" class="form-control txt-bx-kht"  name="question" placeholder="" onchange="getid('<?=$SNo; ?>',this.value)" value="<?=$txt_question ?>" <? if($count_num!=0){ echo "readonly"; } ?>>
</td>
</tr><? } ?>
</tbody><? } ?>
</table>
</div>
</div>
</div>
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
$.ajax({
url: "ajax-kht.php", 
type: "POST",
data: "Qno="+qno+"&Question="+question,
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
$('#js-startTimer').click(function () {
  $('.js-timeout').text("00:20");
  countdown();
});
$('#js-resetTimer').click(function () {
  $('.js-timeout').text("00:10");
  countdown();
});
</script> 
<script type="text/javascript">
function getfreeze3(freeze3){
    document.getElementById("hid").style.visibility = "hidden";
 $(".txt-bx-kht").prop("readonly", false);
    document.getElementById("exttime").style.display = "block";
  }
</script>
<script type="text/javascript">
$('.js-timeout').on('DOMSubtreeModified',function(){
const extTime = document.querySelector("#exttime");
const ExtTime = extTime.textContent;
if(ExtTime == "00:00" || ExtTime == "0:00"){
   document.getElementById("hid").style.visibility = "visible";
}
})
</script>
<script type="text/javascript">
  function  disoff(){
    document.getElementById("time-stater").style.display = "none";
    document.getElementById("timer").style.visibility = "visible";
    document.getElementById("kht").style.display = "block";
    document.getElementById("submit").style.visibility = "visible";
    document.getElementById("audio1").style.display = "none";
    document.getElementById("audio2").style.display = "none";
  }
</script>
<script type="text/javascript">
function  disaudio(){
    document.getElementById("audio1").style.display = "none";
    document.getElementById("audio2").style.visibility = "visible";
  }
</script>

<script type="text/javascript">
// Coded by: https://mmzand.ir
// Credit: https://code-boxx.com/html-custom-audio-player/#sec-audio
// (A) SUPPORT FUNCTION - FORMAT HH:MM:SS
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
  $('#myDiv').onclick = () => {
    if (i.audio.paused) {
      i.audio.play();
    } 
  };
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

</script>
<?php
}
include 'template.php';
?>

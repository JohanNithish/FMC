<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$core_val = $_GET['core_val'];
$Pagename=basename($_SERVER['PHP_SELF']);

if($core_val !='')
{
$subqry = "and core_value_type='$core_val'";
}else{
$core_val = 'Space';
$subqry = "and core_value_type='$core_val'";
}

$tmobile = $_SESSION['PHNUMBER'];
$sel_val=mysqli_query($conn,"select * from core_values where 1=1 $subqry and mobile='$tmobile' order by id asc"); 


?>

<? if($msg !=''){ ?>
  <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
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
<div class="row">
<div class="col-md-12">
<div class="page-breadcrumb gap-2 gap-2 d-flex flex-wrap flex-wrap align-items-center title-wob">
<a href="core-values.php?core_val=Space" class="wow fadeInLeft btn btn<? if($core_val!='Space'){?>-outline<?}?>-secondary padx-5 radius-10" >Space</a>
<a href="core-values.php?core_val=Energy" class="wow fadeInLeft btn btn<? if($core_val!='Energy'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay=".2s">Energy </a>
<a href="core-values.php?core_val=Time" class="wow fadeInLeft btn btn<? if($core_val!='Time'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay=".4s">Time</a>
<a href="core-values.php?core_val=Money" class="wow fadeInLeft btn btn<? if($core_val!='Money'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay=".6s">Money</a>
<a href="core-values.php?core_val=Organized" class="wow fadeInLeft btn btn<? if($core_val!='Organized'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay=".8s">Organized </a>
<a href="core-values.php?core_val=Discipline" class="wow fadeInLeft btn btn<? if($core_val!='Discipline'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay="1s">Discipline</a>
<a href="core-values.php?core_val=Visualize" class="wow fadeInLeft btn btn<? if($core_val!='Visualize'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay="1.2s">Visualize</a>
<a href="core-values.php?core_val=Self Talk" class="wow fadeInLeft btn btn<? if($core_val!='Self Talk'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay="1.4s">Self Talk </a>
<a href="core-values.php?core_val=Inspiration" class="wow fadeInLeft btn btn<? if($core_val!='Inspiration'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay="1.6s">Inspiration</a>
<a href="core-values.php?core_val=Learn" class="wow fadeInLeft btn btn<? if($core_val!='Learn'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay="1.8s">Learn</a>
<a href="core-values.php?core_val=Values" class="wow fadeInLeft text-white btn btn<? if($core_val!='Values'){?>-outline<?}?>-26b290  padx-5 radius-10" data-wow-delay="2s">Values</a>

</div>
</div>
</div>
<div class="row justify-content-center">
<div class="col-md-<? if($core_val=='Values'){echo"12";}else{echo"8";} ?> mt-5 mob-spc  wow fadeInUp">
<div class="card">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_val)==0){ echo $core_val;} ?></div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<div class="ms-auto">
<div class="col">
<!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#videoModal"> <i class="bx bxs-movie-play"></i> </button> -->
<button type="button" class="btn btn-primary"> <i class="bx bxs-movie-play"></i> </button>
<a href="add-core-values.php?core_val=<?=$core_val; ?>" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_val)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
</div>
</div>
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_val)>>0 && $core_val!='Values'){  ?>
<div class="row card-body pb-1 pt-1 ">

<div class="card-body col-lg-4 pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">  
<tr>
<th class="text-center"><?=$core_val?></th>
</tr> 
</thead>
<tbody>
  <? 
while($row_value=mysqli_fetch_array($sel_val)){ 
$SNo = $SNo + 1; 
$value=$row_value['core_value_list'];

?>
<tr>
<td>
<?=$value;?>
</td>
</tr>

  <? }  ?>
</tbody>
</table>
</div>

</div>
</div>
<? }  elseif($core_val=='Values'){  ?>

    <? 
$sel_allval=mysqli_query($conn,"select * from core_values where 1=1 and core_value_type!='' and mobile='$tmobile' group by core_value_type order by field(core_value_type,'Values','Space','Energy','Money','Organized','Discipline','Visualize','Self Talk','Inspiration','Learn')  ");
?><div class="row px-3"><?
while($row_value=mysqli_fetch_array($sel_allval)){ 
$SNo = $SNo + 1; 
$core_value_type=$row_value['core_value_type'];

?>
<div class=" col-lg-4 px-2">
<div class="row card-body pb-1 pt-1  px-0">

<div class="card-body pb-1 pt-1  ">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered <?if($core_value_type=='Values'){?>spc-val<?}?>" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center"><?=$core_value_type;?></th>
</tr> 
</thead>
<tbody>
 <?
$sel_spcval=mysqli_query($conn,"select * from core_values where core_value_type='$core_value_type' and mobile='$tmobile' order by id asc "); 
while($row_spcvalue=mysqli_fetch_array($sel_spcval)){ 
$SNo = $SNo + 1; 
$values=$row_spcvalue['core_value_list'];
?> 
<tr>
<td>
<?=$values;?>
</td>
</tr>

  <? }  ?>
</tbody>
</table>
</div>
</div>
</div>
</div>

  <? }  ?><div>
<? }  ?>
</div>
</div>



</div>
</div></div>

<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-modal="true" role="dialog" >
    <div class="modal-dialog modal-l">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Core Values</h5>
                <button type="button" class="btn-close" id="close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe <? if($core_val=='Space'){?>src="https://www.youtube.com/embed/-zymgB0RAxM?si=MbA6H2a88-TOtjM0"<?}elseif($core_val=='Energy'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($core_val=='Energy'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($core_val=='Time'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($core_val=='Money'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($core_val=='Organized'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($core_val=='Discipline'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($core_val=='Visualize'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($core_val=='Self Talk'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($core_val=='Inspiration'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($core_val=='Learn'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}elseif($core_val=='Values'){?>src="https://www.youtube.com/embed/bxVjoNgxmnM?si=kYjxBB47soCfoFfk"<?}?> type="text/html" id="staticPlayer"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
}
include 'template.php';
?>
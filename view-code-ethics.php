<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$Act=$_GET['act'];
$Type_del=$_GET['type'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$tmobile = $_SESSION['PHNUMBER'];

?>
<script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/jquery-ui.min.js"></script>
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
<div class="row align-items-center justify-content-center">
<?
$sel_values=mysqli_query($conn,"select type from code_ethics where type='$Type_del' and mobile='$tmobile' group by type");
$Countcode_ethics = mysqli_num_rows($sel_values); 
if($Countcode_ethics>>0){
while($row_code_ethics=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1;
$type=$row_code_ethics['type'];
?>

<div class="col-md-6 mob-spc wow fadeInRight" data-wow-delay=".<?=$SNo;?>s">
<div class="card bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><?=$type;?></div> 

</div>

<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th><i class="bx bx-sort"></i></th>
<th>Ethics</th>

</tr>
</thead>
<tbody class="row_position" style="cursor: move;">

<?
$sel_code_ethics=mysqli_query($conn,"select * from code_ethics where 1=1 and type='$type' and mobile='$tmobile' order by sorting_order asc"); 
$num_count=mysqli_num_rows($sel_code_ethics);


$output='';
$total_ratting=0;
$SNo=0;
while($row_code_ethics_list=mysqli_fetch_array($sel_code_ethics))
{ 
$SNo = $SNo + 1; 
$row_id=$row_code_ethics_list['id'];
$topic=$row_code_ethics_list['topic'];

?>
<tr id="<?php echo $row_id; ?>">
<td class="dot-btn"><? if($sort==''){ ?><img src="assets/images/Our/dots-w.png" class="dot-img op-6"><?}else{echo $SNo;}?>
</td>
<td><?=$topic;?></td></tr>
<?}?>
</tbody>
</table>
</div>
</div>


</div>
</div>
<? } }else{
echo "No Records Found!!";
}?>
</div>
<div id="output"></div>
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
            url: 'ajaxEthics.php',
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
<?php
}
include 'template.php';
?>
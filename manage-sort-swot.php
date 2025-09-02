<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$Type=$_GET['type'];
$tmobile = $_SESSION['PHNUMBER'];
$select_swot=mysqli_query($conn,"select * from swot where mobile='$tmobile' and type='$Type' order by sorting_order  asc ");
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

<div class="col-12 mb-3 ">
	<a href="list-swot.php" class="btn btn-danger"><i class="fadeIn animated lni lni-arrow-left-circle ft-25"></i></a>
</div>
<div class="row justify-content-center">
<div class="card col-8">
<div class="card-body">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>

<th>#</th>

<th class="text-center">Topic</th>
</tr>
</thead>
<tbody class="row_position" style="cursor: move;">
<?   
$SNo = 0;
while($row_swot=mysqli_fetch_array($select_swot))
{ 
$SNo = $SNo + 1; 
$swot_id=$row_swot['id'];
$topic=$row_swot['topic'];

?>
<tr  id="<?php echo $swot_id; ?>">

<td class="dot-btn"><img src="assets/images/Our/dots-w.png" class="dot-img op-6"></td>
<td><?=$topic; ?></td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
<p class="" id='outs'></p>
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
url: 'ajaxswot.php',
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

<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$ACT=$_GET['act'];
$sort=$_GET['soritng_star'];
$UserName = $_SESSION['USERNAME'];
$MobileNo = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
if($sort!=''){
	 $subqry="and num_stars='".$sort."'";
}
if($Submit=='Save')
{

$insert_khm=mysqli_query($conn,"insert problem set  mobile='$MobileNo', problem_name='$problem_name', description='$description', num_stars='$num_stars', created_datetime='$currentTime'");
if($insert_khm)
{
$msg = 'Problems Added Successfully';
header('Location:list-problems.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}

if($Submit=='Update'){

$update_prob=mysqli_query($conn,"update problem set  problem_name='$problem_name', description='$description', num_stars='$num_stars', modified_datetime ='$currentTime' where id='$MenuId' ");

if($update_prob)
{
$msg = 'Problems Updated Successfully';
header('Location:list-problems.php?msg='.$msg);

}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}

}

if($ACT != ''){
	 $delete_group_khm = mysqli_query($conn,"delete from problem where id ='$ID' and mobile='$MobileNo' ");
	 
	 if($delete_group_khm){
	 	$msg = 'Problems Deleted Successfully';
	 }
	 else{
	 	$alert_msg = 'Could not able to delete try once again!!!';
	 }

}
$currentTime = date('Y-m-d H:i:s');

$select_count=mysqli_query($conn,"select * from problem where mobile='$MobileNo' $subqry order by sorting_order asc");
$count_num = mysqli_num_rows($select_count);
?>

 <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/jquery-ui.min.js"></script>

<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bx-check-circle"></i>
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
<div class="font-35 text-white"><i class="bx bx-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Error</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($count_num>>0 || $sort!=''){?>


<div class="page-breadcrumb gap-2 gap-2 d-flex flex-wrap mb-4 flex-wrap align-items-center title-wob star-size">
<a href="list-problems.php?soritng_star=1" class="wow fadeInLeft btn btn<? if($sort==1) { ?>-outline<?}?>-red padx-5 radius-10"> 1 </a>
<a href="list-problems.php?soritng_star=2" class="wow fadeInLeft btn btn<? if($sort==2){?>-outline<?}?>-yellow padx-5 radius-10" data-wow-delay=".2s"> 2 </a>
<a href="list-problems.php?soritng_star=3" class="wow fadeInLeft btn btn<? if($sort==3){?>-outline<?}?>-green padx-5 radius-10" data-wow-delay=".4s"> 3 </a>
<a href="list-problems.php?soritng_star=4" class="wow fadeInLeft btn btn<? if($sort==4){?>-outline<?}?>-orange padx-5 radius-10" data-wow-delay=".6s"> 4</a>
<a href="list-problems.php?soritng_star=5" class="wow fadeInLeft btn btn<? if($sort==5){?>-outline<?}?>-blue padx-5 radius-10" data-wow-delay=".8s"> 5 </a>
<a href="list-problems.php" class="wow fadeInLeft btn btn<? if($sort==''){?>-outline<?}?>-all padx-5 radius-10" data-wow-delay="1s">All </a>

</div>


<? } ?>

<? if($count_num !=0 ){ ?>
    <div class="row justify-content-center">
<div class="card col-9 wow fadeInUp">
<div class="card-body">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="txt-cent" ><i class="bx bx-sort"></i></th>
<!-- <th>#</th> -->
<th class="text-center">Problem's</th>
<th class="text-center">Description</th>
<th class="text-center">Urgency & Importance</th>
<th class="text-center">Action</th>
</tr>
</thead>
<tbody <? if($sort==''){ ?>class="row_position" style="cursor: move;"<?}?>>
<?   
$SNo = 0;
while($row_khm=mysqli_fetch_array($select_count))
{ 
$SNo = $SNo + 1; 
$row_id=$row_khm['id'];
$problem_name=$row_khm['problem_name'];
$description=$row_khm['description'];
$num_stars=$row_khm['num_stars'];
?>
<tr id="<?php echo $row_id; ?>">
<td class="dot-btn"><? if($sort==''){ ?><img src="assets/images/Our/dots-w.png" class="dot-img op-6"><?}else{echo $SNo;}?></td>
<!-- <td><?=$SNo; ?></td> -->
<td><?=$problem_name; ?></td>
<td><?=wordwrap($description, 12, "<br />\n"); ?></td>
<td class="w-10 color-urgent-<?=$num_stars;?>"><?for ($x = 1; $x <= $num_stars; $x++) {
	echo "<i class=\"bx bxs-circle\"></i>";
} ?></td>
<td class="w-10">
<div class="d-flex order-actions">
	
<a href="#" class="btn btn-add btn-sm ms-2" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$row_id; ?>)"><i class="bx bxs-edit"></i></a>
<?  
$select_title=mysqli_query($conn,"select * from khm where phone_number='$MobileNo'and khm_group='$khm_group' "); 
$num_count = mysqli_num_rows($select_title);

if($num_count == 0){ ?>
 <a href="#" class="ms-2" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-problems.php?act=delete&id=<?=$row_id ?>' }"><i class="bx bxs-trash"></i></a>
<? } ?>
</div>
</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
<? } else{
  echo "No Records Found";
} ?>

</div>
<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-l">
<div class="modal-content bg-theme">
<div class="modal-header">
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="card bg-theme-li border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div id="output"></div>
</div>
</div>
</div>

</div>
</div>
</div>
<script>

function getedit(val){

$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=problem",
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
            url: 'ajaxProblem.php',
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
    function checkForm(){
        if(! $('input[name="num_stars"]:checked').val()) {
            $('#category').addClass('alert-radio');
            event.preventDefault();return 
        } 
    }
</script>
<?php
}
include 'template.php';
?>

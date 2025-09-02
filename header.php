<? $Pagename=basename($_SERVER['PHP_SELF']); 
$MobileNo = $_SESSION['PHNUMBER'];
$Category=$_GET['category'];
$Khm_group=$_GET['khm_group'];
$Edit=$_GET['edit'];
$Khm_title=$_GET['khm_title'];

$sel_survey = mysqli_query($conn,"select id from form_answer where type='Survey' and mobile='$MobileNo'");
if($Pagename != 'survey.php'){
if(mysqli_num_rows($sel_survey) == 0){
header('Location:survey.php');
}
}
?>
<header>
<div class="topbar d-flex align-items-center">
<nav class="navbar navbar-expand">
<div class="mobile-toggle-menu"><i class='bx bx-menu'></i>
</div>
<div class="mob-on" style="<? if($Pagename=='view-claritysheet.php' || $Pagename=='sub-khm.php' || $Pagename=='add-khm.php' || $Pagename=='add-khm-step2.php' || $Pagename=='add-khm-step3.php') echo "display: none!important;";?>">
	<a href="home.php">	<img src="assets/images/Our/logo.png" style="width:70px;margin-left: 10px;"></a>
</div>
<? 
if($Pagename == 'add-khm.php' || $Pagename == 'add-khm-step2.php' || $Pagename == 'add-khm-step3.php'){ 
?>
<div id="timer" class="timer" <? if($Pagename == 'add-khm.php') { ?> style="visibility: hidden;" <? } ?>>
<i class="bx bx-time div-i"></i>
<ul type="none">
<li><span class="js-timeout" id="exttime" style="display: block;">00:00</span></li>
</ul>
</div>
<div class="txt-cent" id="submit" name="smt"  style="<? if($Pagename == 'add-khm.php') { ?>visibility: hidden;<? } ?> margin-left: 10px;" ><a href="javascript:void();" class="btn btn-danger" onclick="onsubmitform();" style="margin-top: 10px;">Complete</a>
</div>

<? } ?>
<? if($Pagename == 'sub-khm.php' || $Pagename == 'add-subkhm-step2.php' || $Pagename == 'add-subkhm-step3.php'){ ?>
<div id="timer" class="timer" >
<i class="bx bx-time div-i"></i>
<ul type="none">
<li><span class="js-timeout" id="exttime" style="display: block;">00:00</span></li>
</ul>
</div>
<div class="txt-cent ms-3" name="smt"><a href="javascript:void();" class="btn btn-danger" onclick="onsubmitform();" style="margin-top: 10px;">Complete</a>
</div>

<? } ?>
<? if($Pagename == 'answer.php'){

 ?>
<div class="wid-100">
<a href="view-claritysheet.php" class="btn btn-success flt-right">View Affirmation</a>
</div>

<? } if($Pagename == 'list-wop.php' || $Pagename == 'wop.php' || $Pagename == 'view-wop.php' ){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item active  wow slideInLeft" aria-current="page"><span class="txt-org"> Wheel</span> of Process</li>
</ol>
</nav>
</div>
<div class="ms-auto wow bounceIn">
<div class="col">
<?if($Pagename == 'wop.php' || $Pagename == 'view-wop.php' || $Pagename == 'view-wop.php' ){?>
	<a href="list-wop.php" class="btn btn-danger"><i class="fadeIn animated lni lni-arrow-left-circle ft-25"></i></a>
	<?}else{?>
<a href="add-wop.php" class="btn btn-primary"><i class="fadeIn animated bx bx-add-to-queue ft-25"></i></a>
<?}?>
</div>
</div>

</div>

<? } if($Pagename == 'manage-charity.php' || $Pagename == 'add-charity.php' ){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item active  wow slideInLeft" aria-current="page">Charity</li>
</ol>
</nav>
</div>
<div class="ms-auto wow bounceIn">
<div class="col">
<button type="button" class="flt-right kht-group-btn btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="getedit(0)"><i class="fadeIn animated bx bx-add-to-queue ft-25"></i></button>
</div>
</div>

</div>

<? } 
 if($Pagename == 'list-code-ethics.php'  || $Pagename == 'add-code-ethics.php'  || $Pagename == 'view-code-ethics.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item active  wow slideInLeft" aria-current="page"><span class="txt-org"> Code</span> of Ethics</li>
</ol>
</nav>
</div>
<div class="ms-auto wow bounceIn">
<div class="col">
<?if($Pagename == 'view-code-ethics.php'){?>
	<a href="list-code-ethics.php" class="btn btn-danger"><i class="fadeIn animated lni lni-arrow-left-circle ft-25"></i></a>
	<?}elseif($Pagename == 'list-code-ethics.php'){?>
<a href="add-code-ethics.php" class="btn btn-primary"><i class="fadeIn animated bx bx-add-to-queue ft-25"></i></a>
<?}?>
</div>
</div>

</div>

<? }if($Pagename == 'group-keyan-chart.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item active wow slideInLeft" aria-current="page"> Group Keyan's<span class="txt-org"> Chart</span> </li>
</ol>
</nav>
</div>
<div class="ms-auto wow bounceIn">
<div class="col">
<?

$MobileNum = $_SESSION['PHNUMBER'];
$select_num_counts=mysqli_query($conn,"select * from group_keyan_chart where mobile='$MobileNum' and topic_name!='' order by id  desc ");
$countnum = mysqli_num_rows($select_num_counts);
?>
<button type="button" class="kht-group-btn btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="getedit(0)"><i class="fadeIn animated bx bx-group ft-25"></i></button>
<?if($countnum>>0){?>
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="getedit(0,'topic')"><i class="fadeIn animated bx bx-add-to-queue ft-25"></i></button>
<?}?>
</div>
</div>
</div>

<? } if($Pagename == 'group-khm.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<!-- <li class="breadcrumb-item" aria-current="page">Home</li> -->
<!-- <li class="breadcrumb-item active  wow slideInLeft" aria-current="page"> KHM</li> -->
</ol>
</nav>
</div>
<div class="ms-auto wow bounceIn">
<div class="col">
<!-- Button trigger modal -->
<button type="button" class="kht-group-btn btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)"><i class="fadeIn animated bx bx-group ft-25"></i></button>
<a href="add-khm.php" class="kht-btn btn btn-primary"><i class="fadeIn animated bx bx-task ft-25"></i></a>

<!-- Modal -->
</div>
</div>
</div>

<? }  if($Pagename == 'bulb-on.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="mob-off">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

<li class="breadcrumb-item active  wow slideInLeft" aria-current="page"><span class="txt-org">Bulb </span> On</li>
</ol>
</nav>
</div>
<div class="ms-auto wow bounceIn">
<div class="col">
<!-- Button trigger modal -->
<button type="button" class="kht-group-btn btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)"><i class="fadeIn animated bx bx-book-add ft-25"></i></button>

</div>
</div>
</div>

<? }
if($Pagename == 'budget-master.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="mob-off">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

<li class="breadcrumb-item active  wow slideInLeft" aria-current="page"><span class="txt-org">SWEET FM </span> Master</li>
</ol>
</nav>
</div>
<div class="ms-auto wow bounceIn">
<div class="col">
<!-- Button trigger modal -->
<button type="button" class="kht-group-btn btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)"><i class="fadeIn animated bx bx-book-add ft-25"></i></button>

</div>
</div>
</div>

<? }
if($Pagename == 'list-hr.php'|| $Pagename == 'add-hr.php'){
$Type = $_GET['type'];
if($Type==''){
	$Type='Pillars';
}	
 ?>

<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="mob-off">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

<li class="breadcrumb-item active  wow slideInLeft" aria-current="page">HR - JD</li>
</ol>
</nav>
</div>
<?if($Pagename == 'list-hr.php'){?>
<div class="ms-auto wow bounceIn">
<div class="col">
<a href="add-hr.php?type=<?=$Type; ?>" class="flt-right kht-group-btn btn btn-primary"><i class="fadeIn animated bx bx-add-to-queue ft-25"></i></a>
</div>
</div>
<?}?>
</div>

<? } if($Pagename == 'monthly-theme.php' || $Pagename == 'weekly-theme.php' || $Pagename == 'yearly-theme.php' || $Pagename == 'quarterly-theme.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="mob-off">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

<li class="breadcrumb-item active  wow slideInLeft" aria-current="page">Themes</li>
</ol>
</nav>
</div>
</div>
<?  } if($Pagename == 'milestone.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="mob-off">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

<li class="breadcrumb-item active  wow slideInLeft" aria-current="page"><span class="txt-org">PASS</span> for a Milestone</li>
</ol>
</nav>
</div>
</div>
<?  }  if($Pagename == 'infinites.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="mob-off">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

<li class="breadcrumb-item active  wow slideInLeft" aria-current="page">Infinites</li>
</ol>
</nav>
</div>
</div>
<?  }  if($Pagename == 'manage-traffic-group.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="mob-off">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

<li class="breadcrumb-item active  wow slideInLeft" aria-current="page"><span class="txt-org">Performance </span> Measurement</li>
</ol>
</nav>
</div>
<div class="ms-auto wow bounceIn">
<div class="col">
<!-- Button trigger modal -->
<button type="button" class="kht-group-btn btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)"><i class="fadeIn animated bx bx-add-to-queue ft-25"></i></button>

</div>
</div>
</div>
<? } if($Pagename == 'add-keyan-chart.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="mob-off">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

<li class="breadcrumb-item active fs-6  wow slideInLeft" aria-current="page"><a href="group-keyan-chart.php" class="color-000"> Group Keyan's <span class="txt-org">Chart</span></a></li>
<li class="breadcrumb-item active fs-6  wow slideInLeft" aria-current="page"> Keyan <span class="txt-org">Chart</span></li>
</ol>
</nav>
</div>
<div class="ms-auto wow bounceIn">
<div class="col">
<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)"><i class="fadeIn animated bx bx-add-to-queue ft-25"></i></button>

<!-- <a href="group-keyan-chart.php" class="btn btn-danger"><i class="fadeIn animated lni lni-arrow-left-circle ft-25"></i></a> -->
</div>
</div>
</div>
<? }if($Pagename == 'core-values.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="mob-off">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

<li class="breadcrumb-item active  wow slideInLeft" aria-current="page"><span class="txt-org">Core</span> Values</li>
</ol>
</nav>
</div>
</div>

<? } if($Pagename == 'list-problems.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="mob-off">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

<li class="breadcrumb-item active  wow slideInLeft" aria-current="page"> <span class="txt-org">101</span> Problems</li>
</ol>
</nav>
</div>
<div class="ms-auto wow bounceIn">
<div class="col">
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)">Add</button>

</div>
</div>
</div>

<? } ?>

<? if($Pagename == 'manage-sort-swot.php'){

 ?>
<div class="wid-100">
<a href="list-swot.php" class="btn btn-success" style="margin-top: 10px;">Update</a></div>

<? } if($Pagename == 'khm.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<!-- <li class="breadcrumb-item" aria-current="page">Home</li> -->
<!-- <li class="breadcrumb-item active  wow slideInLeft" aria-current="page"> KHM</li> -->
</ol>
</nav>
</div>
<div class="ms-auto wow bounceIn">
<div class="col">
<!-- Button trigger modal -->
<a href="add-khm.php?khm_group=<?=$khm_group; ?>" class="kht-btn btn btn-primary"><i class="fadeIn animated bx bx-task ft-25"></i></a>

<a href="group-khm.php" class="kht-group-btn btn btn-primary"><i class="fadeIn animated lni lni-arrow-left-circle  ft-25"></i></a>


<!-- Modal -->
</div>
</div>
</div>

<? } if($Pagename == 'view-khm.php'){

 ?>
<div class="wid-100 page-breadcrumb  d-flex align-items-center">
 <div class="text-uppercase khm-head"> </div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<!-- <li class="breadcrumb-item" aria-current="page">Home</li> -->
<!-- <li class="breadcrumb-item active  wow slideInLeft" aria-current="page"> KHM</li> -->
</ol>
</nav>
</div>
<div class="ms-auto wow bounceIn">
<div class="col">
<!-- Button trigger modal -->
<a href="edit-khm.php?edit=edit&khm_group=<?=$Khm_group; ?>&khm_title=<?=$khm_title; ?>&category=<?=$Category; ?>" class="kht-btn btn btn-primary"><i class="fadeIn animated bx bx-pencil ft-25"></i></a>

<a href="khm.php?khm_group=<?=$Khm_group ?>" class="kht-group-btn btn btn-primary"><i class="fadeIn animated lni lni-arrow-left-circle  ft-25"></i></a>


<!-- Modal -->
</div>
</div>
</div>

<? } if($Pagename == 'view-claritysheet.php'){ ?>

<div class="row md-flex dd-none ">
<div class="col-xl-2 "></div>
<div class="col-xl-8 col-msm-75 self-center">
<h4 class="clarity-sheet-main clarity-title">Affirmation</h4> </div><div class="col-xl-2 col-msm-25"><a href="answer.php" class="btn btn-success ">Edit</a></div></div>



<? }  if($Pagename == 'group-khm.php' || $Pagename == 'khm.php' || $Pagename == 'add-khm.php' || $Pagename == 'view-khm.php' || $Pagename == 'edit-khm.php' || $Pagename == 'sub-view-khm.php' || $Pagename == 'sub-edit-khm.php' || $Pagename == 'sub-khm.php'){ ?>
<label class="progreeing-lbl"><b></b></label>
<? } 
 ?>
<div class="top-menu ms-auto">
<ul class="navbar-nav align-items-center">
<li class="nav-item mobile-search-icon">
<a class="nav-link" href="#">	<i class='bx bx-search'></i>
</a>
</li>
<li class="nav-item dropdown dropdown-large">
<div class="dropdown-menu dropdown-menu-end">
<div class="row row-cols-3 g-3 p-3">
<div class="col text-center">
<div class="app-box mx-auto bg-gradient-cosmic text-white"><i class='bx bx-group'></i>
</div>
<div class="app-title">Teams</div>
</div>
<div class="col text-center">
<div class="app-box mx-auto bg-gradient-burning text-white"><i class='bx bx-atom'></i>
</div>
<div class="app-title">Projects</div>
</div>
<div class="col text-center">
<div class="app-box mx-auto bg-gradient-lush text-white"><i class='bx bx-shield'></i>
</div>
<div class="app-title">Tasks</div>
</div>
<div class="col text-center">
<div class="app-box mx-auto bg-gradient-kyoto text-dark"><i class='bx bx-notification'></i>
</div>
<div class="app-title">Feeds</div>
</div>
<div class="col text-center">
<div class="app-box mx-auto bg-gradient-blues text-dark"><i class='bx bx-file'></i>
</div>
<div class="app-title">Files</div>
</div>
<div class="col text-center">
<div class="app-box mx-auto bg-gradient-moonlit text-white"><i class='bx bx-filter-alt'></i>
</div>
<div class="app-title">Alerts</div>
</div>
</div>
</div>
</li>
<li class="nav-item dropdown dropdown-large">
<div class="dropdown-menu dropdown-menu-end">
<a href="javascript:;">
<div class="msg-header">
<p class="msg-header-title">Notifications</p>
<p class="msg-header-clear ms-auto">Marks all as read</p>
</div>
</a>
<div class="header-notifications-list">
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="notify bg-light-primary text-primary"><i class="bx bx-group"></i>
</div>
<div class="flex-grow-1">
<h6 class="msg-name">New Customers<span class="msg-time float-end">14 Sec
ago</span></h6>
<p class="msg-info">5 new user registered</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="notify bg-light-danger text-danger"><i class="bx bx-cart-alt"></i>
</div>
<div class="flex-grow-1">
<h6 class="msg-name">New Orders <span class="msg-time float-end">2 min
ago</span></h6>
<p class="msg-info">You have recived new orders</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="notify bg-light-success text-success"><i class="bx bx-file"></i>
</div>
<div class="flex-grow-1">
<h6 class="msg-name">24 PDF File<span class="msg-time float-end">19 min
ago</span></h6>
<p class="msg-info">The pdf files generated</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="notify bg-light-warning text-warning"><i class="bx bx-send"></i>
</div>
<div class="flex-grow-1">
<h6 class="msg-name">Time Response <span class="msg-time float-end">28 min
ago</span></h6>
<p class="msg-info">5.1 min avarage time response</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="notify bg-light-info text-info"><i class="bx bx-home-circle"></i>
</div>
<div class="flex-grow-1">
<h6 class="msg-name">New Product Approved <span
class="msg-time float-end">2 hrs ago</span></h6>
<p class="msg-info">Your new product has approved</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="notify bg-light-danger text-danger"><i class="bx bx-message-detail"></i>
</div>
<div class="flex-grow-1">
<h6 class="msg-name">New Comments <span class="msg-time float-end">4 hrs
ago</span></h6>
<p class="msg-info">New customer comments recived</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="notify bg-light-success text-success"><i class='bx bx-check-square'></i>
</div>
<div class="flex-grow-1">
<h6 class="msg-name">Your item is shipped <span class="msg-time float-end">5 hrs
ago</span></h6>
<p class="msg-info">Successfully shipped your item</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="notify bg-light-primary text-primary"><i class='bx bx-user-pin'></i>
</div>
<div class="flex-grow-1">
<h6 class="msg-name">New 24 authors<span class="msg-time float-end">1 day
ago</span></h6>
<p class="msg-info">24 new authors joined last week</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="notify bg-light-warning text-warning"><i class='bx bx-door-open'></i>
</div>
<div class="flex-grow-1">
<h6 class="msg-name">Defense Alerts <span class="msg-time float-end">2 weeks
ago</span></h6>
<p class="msg-info">45% less alerts last 4 weeks</p>
</div>
</div>
</a>
</div>
<a href="javascript:;">
<div class="text-center msg-footer">View All Notifications</div>
</a>
</div>
</li>
<li class="nav-item dropdown dropdown-large">
<div class="dropdown-menu dropdown-menu-end">
<a href="javascript:;">
<div class="msg-header">
<p class="msg-header-title">Messages</p>
<p class="msg-header-clear ms-auto">Marks all as read</p>
</div>
</a>
<div class="header-message-list">
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="user-online">
</div>
<div class="flex-grow-1">
<h6 class="msg-name">Daisy Anderson <span class="msg-time float-end">5 sec
ago</span></h6>
<p class="msg-info">The standard chunk of lorem</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="user-online">
</div>
<div class="flex-grow-1">
<h6 class="msg-name">Althea Cabardo <span class="msg-time float-end">14
sec ago</span></h6>
<p class="msg-info">Many desktop publishing packages</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="user-online">
</div>
<div class="flex-grow-1">
<h6 class="msg-name">Oscar Garner <span class="msg-time float-end">8 min
ago</span></h6>
<p class="msg-info">Various versions have evolved over</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="user-online">
</div>
<div class="flex-grow-1">
<h6 class="msg-name">Katherine Pechon <span class="msg-time float-end">15
min ago</span></h6>
<p class="msg-info">Making this the first true generator</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="user-online">
</div>
<div class="flex-grow-1">
<h6 class="msg-name">Amelia Doe <span class="msg-time float-end">22 min
ago</span></h6>
<p class="msg-info">Duis aute irure dolor in reprehenderit</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="user-online">
</div>
<div class="flex-grow-1">
<h6 class="msg-name">Cristina Jhons <span class="msg-time float-end">2 hrs
ago</span></h6>
<p class="msg-info">The passage is attributed to an unknown</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="user-online">
</div>
<div class="flex-grow-1">
<h6 class="msg-name">James Caviness <span class="msg-time float-end">4 hrs
ago</span></h6>
<p class="msg-info">The point of using Lorem</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="user-online">
</div>
<div class="flex-grow-1">
<h6 class="msg-name">Peter Costanzo <span class="msg-time float-end">6 hrs
ago</span></h6>
<p class="msg-info">It was popularised in the 1960s</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="user-online">
</div>
<div class="flex-grow-1">
<h6 class="msg-name">David Buckley <span class="msg-time float-end">2 hrs
ago</span></h6>
<p class="msg-info">Various versions have evolved over</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="user-online">
</div>
<div class="flex-grow-1">
<h6 class="msg-name">Thomas Wheeler <span class="msg-time float-end">2 days
ago</span></h6>
<p class="msg-info">If you are going to use a passage</p>
</div>
</div>
</a>
<a class="dropdown-item" href="javascript:;">
<div class="d-flex align-items-center">
<div class="user-online">
</div>
<div class="flex-grow-1">
<h6 class="msg-name">Johnny Seitz <span class="msg-time float-end">5 days
ago</span></h6>
<p class="msg-info">All the Lorem Ipsum generators</p>
</div>
</div>
</a>
</div>
<a href="javascript:;">
<div class="text-center msg-footer">View All Messages</div>
</a>
</div>
</li>
</ul>
</div>
<div class="user-box dropdown " style="<? if( $Pagename=='sub-khm.php' || $Pagename=='view-khm.php' || $Pagename=='khm.php' || $Pagename=='group-khm.php' || $Pagename=='answer.php' || $Pagename=='add-khm.php' || $Pagename=='add-khm-step2.php' || $Pagename=='add-khm-step3.php' || $Pagename == 'manage-traffic-group.php' || $Pagename == 'add-keyan-chart.php' || $Pagename == 'bulb-on.php' || $Pagename == 'list-problems.php' || $Pagename == 'list-wop.php' || $Pagename == 'wop.php' || $Pagename == 'view-wop.php' || $Pagename=='group-keyan-chart.php' || $Pagename == 'view-code-ethics.php' || $Pagename == 'list-code-ethics.php' || $Pagename == 'manage-charity.php' || $Pagename == 'list-hr.php' ) echo "display: none!important;";?>">
<a class="d-flex align-items-center nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
<div class="user-info ps-3  wow bounceIn">
<p class="user-name mb-0">Hi <? if($_SESSION['USERTYPE'] == 0) { echo 'Super Admin';  } else { echo $_SESSION['USERNAME']; } ?>
</p>
</div>
</a>
<ul class="dropdown-menu dropdown-menu-end">

<li><a class="dropdown-item" href="logout.php"><i class='bx bx-log-out-circle'></i><span>Logout</span></a>
</li>
</ul>
</div>
</nav>
</div>
</header>
<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');

?>
<body>


<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label">

<div class="col-xl-12 ">

<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">API Document</h5>
<hr/>
</div>
<hr>
<div class="row g-3">

<div class="col-md-3">


<table class="table-api">
<thead>
<tr role="row">
<th >Value</th>
<th >Example </th>
</tr>
</thead>
<tbody>


<tr>
<td>name</td>
<td>Sujith</td>
 </tr>
 
 <tr>
<td>mobile</td>
<td>9585528168</td>
 </tr>
 
 <tr>
<td>email</td>
<td>info@mistsolutions.in</td>
 </tr>
 
 <tr>
<td>plan</td>
<td>Plan A</td>
 </tr>
  
 <tr>
<td>API Link</td>
<td>  https://polestar.fmc.support/registration-api.php </td>
 </tr>

 
</tbody>

</table>
</div>


</div>

</div>  
</div>
</div>                 
</div>
</form>

<?php
}
include 'template.php';
?>
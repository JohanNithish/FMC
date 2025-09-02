<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');


if(isset($_POST['Submit']))
{
$password=$_POST['password'];
$select_user_contact=mysqli_query($conn,"select * from  registration where phone_number = '$password' ");
if(mysqli_num_rows($select_user_contact) == 0){
if($Submit=='Add')
{

$encrypted_password = encrypt_decrypt('encrypt', $password );
$insert_user=mysqli_query($conn,"insert into registration set user_type='1', name='$name', phone_number='$password', email='$email', password='$encrypted_password', status='1', created_datetime= '$currentTime'");

    if($insert_user)
 {

    $msg = 'User Added Successfully';
    header('Location:create-user.php?msg='.$msg);
 }
 else
 {
    $alert_msg = 'Could not able to add try once again!!!';
 }
}
}
else
 {
    $alert_msg = 'User already exists!!!';
 }
 


if($Submit=='Update')
{
$encrypted_password = encrypt_decrypt('encrypt', $password );
$update_user=mysqli_query($conn,"update registration set name='$name', phone_number='$password', email='$email', password='$encrypted_password', status='1', modified_datetime= '$currentTime' where id='$ID' ");
      if($update_user)
   {
      $msg = 'User Updated Successfully';
      header('Location:create-user.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
    
   }

}

}


if($act=='delete' && $ID>0) 
{
$delete_user = mysqli_query($conn,"delete from registration where id ='$ID' ");
if($delete_user)
{
$alert_msg = 'User Deleted Successfully';
header('Location:create-user.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:create-user.php?alert_msg='.$alert_msg);
}
}

if($ID !='') {
$select_om=mysqli_query($conn,"select * from registration where id='$ID' "); 
$fetch_om_R=mysqli_fetch_array($select_om);
foreach($fetch_om_R as $K1=>$V1) $$K1 = $V1;
}


?>



<script src="crop/bootstrap.min.js"></script>

<link rel="stylesheet" href="crop/croppie.css"/>
  <body>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
               <div class="breadcrumb-title pe-3">Manage User</div>
               <div class="ps-3">
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Manage User</li>
                     </ol>
                  </nav>
               </div>
          
            </div>

           <form action="#" method="post" enctype="multipart/form-data" name="form1">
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
               <div class="col-xl-9 ">
                 
                  <div class="card border-top border-0 border-4 border-primary">
                     <div class="card-body p-5">
                        <div class="card-title d-flex align-items-center">
                           
                          <h5 class="mb-0 text-uppercase">Add User</h5>
                  <hr/>
                        </div>
                        <hr>
                        <div class="row g-3">
                          
                           <div class="col-md-4">
                              <label for="inputtext" class="form-label"> Name</label>
                              <input type="text" class="form-control red-input" id="name" name="name" placeholder="Name" value="<?=$name; ?>" required>
                           </div>
                          



<div class="col-md-3">
   <label for="inputtext" class="form-label">Contact Number</label>
   <input type="text" class="form-control red-input" id="phone_number" name="password" placeholder="Contact Number" oninput="this.value=this.value.replace(/[^0-9]/g,'');" pattern=".{10,10}"  maxlength="10" value="<?=$phone_number; ?>" required >
</div>
<div class="col-md-5">
   <label for="inputtext" class="form-label">Email</label>
   <input type="email" class="form-control red-input" id="email" name="email" placeholder="Email" value="<?=$email; ?>"required >
</div>

                        </div>
                     
                  
                    <div class="col-12 mar-t-13">
                    
                     <input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
                  </div>
               </div>  
   </div>
       </div>                 
            </div>
            </form>
<div id="uploadimageModal" class="modal" role="dialog">
<div class="modal-dialog cropimg">
<div class="modal-content">
<div class="modal-body">
    <a href="Javascript:void" class="btn-cropclose" onclick="modalclose();"><img src="https://icones.pro/wp-content/uploads/2022/05/icone-fermer-et-x-rouge.png" width="25px"></a>

<div class="row">
<div class="col-md-12 text-center">
<div id="image_demo" style="width:100%;"></div>
</div>
<input type="hidden" id="idval">
<div class="col-md-12 text-center mb-1">
<button type="button" class="btn btn-success crop_image">Upload</button>
</div>
</div>
</div>
</div>
</div>
</div>


 <hr/>
<?  $select_user=mysqli_query($conn,"select * from  registration  where 1=1 $subqry order by id desc "); 
                        if(mysqli_num_rows($select_user)>>0){ 
                         ?>
<div class="card">

          <div class="card-body">

            <div class="table-responsive">
              <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                  <th style="display:none">SNO </th>
                   
                           <th >Name</th>
                           <th >Contact Number</th>
                           <th >Email ID</th>            
                           <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?   
                                 $SNo = 0;
                                 while($row_user=mysqli_fetch_array($select_user))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                 $user_id=$row_user['id'];
                                 $user_name=$row_user['name'];
                                 $user_number=$row_user['phone_number'];
                             $user_email=$row_user['email'];
                                 $status=$row_user['status'];
                                 $created_datetime=$row_student['created_datetime'];
                                 ?>
                  <tr>
                    <td style="display:none"><?=$SNo;?></td>
                    
                     <td><?=$user_name?></td>
                     <td><?=$user_number;?></td>
                     <td><?=$user_email;?></td>
                      
                   <td>
                      <div class="d-flex order-actions">
                         <a href="create-user.php?id=<?=$user_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a>

                        <a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='create-user.php?act=delete&id=<?=$user_id ?> ' }"><i class="bx bxs-trash"></i></a>
                      </div>
                    </td> 
                  </tr>
                  <? } ?>
                  
                </tbody>
                
              </table>
            </div>
          </div>
     </div>
 <? } else { echo "No Records Found";  } ?>




<?php
}
include 'template.php';
?>
<?php
// Database connection details
$servername = "localhost"; // Your database server
$username = "mistcv87_fmcpolestar_user"; // Your database username
$password = "v=N_UdqHqcVf"; // Your database password
$dbname = "mistcv87_fmcpolstar_db"; // Your database name
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Allow access from Pabbly (CORS header)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/x-www-form-urlencoded");

$name = isset($_POST['name']) ? $_POST['name'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$mobile = isset($_POST['mobile']) ? $_POST['mobile'] : '';
$plan = isset($_POST['plan']) ? $_POST['plan'] : '';

// Check if data is received
if ($name && $email && $mobile) {
 // Prepare and bind

$sel_plans = mysqli_query($conn,"select * from plan where plan='$plan'");
$row_plans = mysqli_fetch_array($sel_plans);
$Days = $row_plans['days'];
$Expiry_date = date('Y-m-d', strtotime('+'.$Days.' days'));

$select_user_contact=mysqli_query($conn,"select * from  registration where phone_number = '$mobile' ");
if(mysqli_num_rows($select_user_contact) == 0){
    
//function for pwd encryption & decryption starts
function encrypt_decrypt($action, $string) {
$output = false;
$encrypt_method = "AES-256-CBC";
$secret_key = 'AllisWEll-123CBE';
$secret_iv = 'AllisWEll-123CBE';
// hash
$key = hash('sha256', $secret_key);

// iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
$iv = substr(hash('sha256', $secret_iv), 0, 16);
if ( $action == 'encrypt' ) {
$output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
$output = base64_encode($output);
} else if( $action == 'decrypt' ) {
$output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
}
return $output;
}

$encrypted_password = encrypt_decrypt('encrypt', $mobile );

//function for pwd encryption & decryption ends
   
$insert_user=mysqli_query($conn,"insert into registration set user_type='1', name='$name', phone_number='$mobile', email='$email', days='$Days', end_date='$Expiry_date', start_date='$currentDate', plan='$plan', password='$encrypted_password', status='1', created_datetime= '$currentTime'");

// $insert_user=mysqli_query($conn,"insert into api_register set  name='$name', mobile='$mobile', email='$email', created_datetime= '$currentTime'");

} else{
$insert_user=mysqli_query($conn,"update registration set name='$name', email='$email', days='$Days', plan='$plan', end_date='$Expiry_date', start_date='$currentDate', status='1', modified_datetime= '$currentTime'  where phone_number='$mobile' ");
}
    // Execute the statement
    if ($insert_user) {
        // Respond with success
        echo 'Data received and inserted successfully.';
    } else {
        // Respond with an error if insertion fails
        echo 'Error: ';
    }


} else {
    // Respond with an error if data is missing
    echo 'Error: Invalid data received';
}

// Close the database connection
$conn->close();
?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Google Apps Script URL (replace with your script URL)
    $url = 'https://script.google.com/macros/s/AKfycbz6GDNaRHIwRwUhsBNtGsofmfaqXeqdYVJ1_u3dlNsX7_6x6yPczwl7uN5OVmQxqbTv/exec';

    // Prepare the data to be sent
    $data = array(
        'name' => $name,
        'email' => $email,
        'message' => $message,
    );

    // Use cURL to send POST request to the Google Apps Script
    $options = array(
        CURLOPT_URL => $url,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($data),
        CURLOPT_RETURNTRANSFER => true,
    );

    $ch = curl_init();
    curl_setopt_array($ch, $options);
    $response = curl_exec($ch);
    
    if ($response === false) {
        // Handle error
        echo 'Error: ' . curl_error($ch);
    } else {
        // Handle success
        echo 'Form submitted successfully: ' . $response;
    }

    curl_close($ch);
}
?>

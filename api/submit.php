<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'website_db';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $company = $_POST['company'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $service_type = $_POST['service_type'] ?? '';
    $city = $_POST['city'] ?? '';
    $country = $_POST['country'] ?? '';
    $message = $_POST['message'] ?? '';
    
    $sql = "INSERT INTO contacts (name, email, phone, company, subject, service_type, city, country, message) 
            VALUES ('$name', '$email', '$phone', '$company', '$subject', '$service_type', '$city', '$country', '$message')";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Message sent successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Only POST method allowed']);
}

mysqli_close($conn);
?>
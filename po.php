<?php
require 'op.php'; // Include QR code library

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "shop_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch QR code data from database
$sql = "SELECT data FROM qrcodes ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$conn->close();

$data = $row['data']; // Data to be encoded in QR code

// Generate QR Code
//$qrCode = QrCode::create($data)
  //  ->setSize(200)
    //->setMargin(10)
    //->setWriter(new PngWriter());

//header('Content-Type: '.$qrCode->getContentType());
//echo $qrCode->writeString();
?>
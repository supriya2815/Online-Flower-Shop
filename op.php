
        <!---- <option value="" class="btn">Scan the QRCODE to pay</option>
            <img src="op.jpeg" alt="" style=" width: 300px; height: auto; ">-->
     <html>
            <style>
                .image-container {
                  display: flex;
                  justify-content: center;
                  align-items: center;
                  height: 90vh; /* Adjust as needed */
                }
                .resized-image {
                  width: 300px;
                  height: auto;
                }
                
              </style>
              <body>
                <marquee direction ="bgcolor="pink" height="70"width="100%""loop">
                    <h2 algin ="center">Scan the QRCODE to pay</h2></marquee><br><br>
              <div class="image-container">
                <img src="op.jpeg" class="resized-image">

              </div>
              
               </body>
               </html>
                 <?php
$servername = "localhost";
$username = "root"; // Change if needed
$password = "";
$dbname = "shop_db"; // Change to your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert example data
$data = "https://yourwebsite.com";
$sql = "INSERT INTO qrcodes (data) VALUES ('$data')";

//if ($conn->query($sql) === TRUE) {
  //  echo "QR Code Data Inserted";
//} else {
  //  echo "Error: " . $conn->error;
//}

$conn->close();
?>
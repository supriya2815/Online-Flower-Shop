<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

if(isset($_POST['order_btn'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $number = $_POST['number'];
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $method = mysqli_real_escape_string($conn, $_POST['method']);
   $razorpay_payment_id = isset($_POST['razorpay_payment_id']) ? $_POST['razorpay_payment_id'] : '';
   $address = mysqli_real_escape_string($conn, 'flat no. '. $_POST['flat'].', '. $_POST['street'].', '. $_POST['city'].', '. $_POST['country'].' - '. $_POST['pin_code']);
   $placed_on = date('d-M-Y');
   $razorpay_payment_id = $_POST['razorpay_payment_id'] ?? '';

   $cart_total = 0;
   $cart_products[] = '';

   $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
   if(mysqli_num_rows($cart_query) > 0){
      while($cart_item = mysqli_fetch_assoc($cart_query)){
         $cart_products[] = $cart_item['name'].' ('.$cart_item['quantity'].') ';
         $sub_total = ($cart_item['price'] * $cart_item['quantity']);
         $cart_total += $sub_total;
      }
   }

   $total_products = implode(',',$cart_products);

   $order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE name = '$name' AND number = '$number' AND email = '$email' AND method = '$method' AND address = '$address' AND total_products = '$total_products' AND total_price = '$cart_total'") or die('query failed');

   if($cart_total == 0){
      $message[] = 'Your cart is empty';
   }else{
      if(mysqli_num_rows($order_query) > 0){
         $message[] = 'Order already placed!'; 
      }else{
         if($method === 'razorpay' && empty($razorpay_payment_id)){
            $message[] = 'Razorpay payment failed. Order not placed.';
            return; // Stop further execution         
         } else {
            $payment_status = ($method === 'razorpay') ? 'paid' : 'pending';

           // Generate custom order ID
           $get_last_id = mysqli_query($conn, "SELECT id FROM orders ORDER BY id DESC LIMIT 1");
           $row = mysqli_fetch_assoc($get_last_id);
           $next_id = $row ? $row['id'] + 1 : 1;
           
           $order_id = 'ORD' . (1000 + $next_id);
           
           // Better tracking number: TRK + YYYYMMDD + padded ID
           $tracking_number = 'TRK' . date('Ymd') . str_pad($next_id, 4, '0', STR_PAD_LEFT);
           

// Insert order with custom order_id
mysqli_query($conn, "INSERT INTO `orders` (
   user_id, name, number, email, method, address, total_products, total_price,
   placed_on, payment_status, payment_method, razorpay_payment_id
) VALUES (
   '$user_id', '$name', '$number', '$email', '$method', '$address', '$total_products', '$cart_total',
   '$placed_on', '$payment_status', '$method', '$razorpay_payment_id'
)") or die('query failed');

$message[] = 'Order placed successfully!';

// Email notification to customer
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer\PHPMailer\PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'phalkeshantanu21@gmail.com'; // <-- your email
    $mail->Password   = 'xpwm xxfv ksum kvol'; // <-- 16-char app password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('phalkeshantanu21@gmail.com', 'Online Flower Shop');
    $mail->addAddress($email, $name); // Send to user who placed order

    $mail->Subject = 'Order Confirmation';
    $mail->Body = "Dear $name,\n\nThank you for your order!\n\nAddress: $address\nTotal: Rs. $cart_total/-\n\nRegards,\nOnline Flower Team";

    $mail->send();
} catch (Exception $e) {
    $message[] = "Email sending failed. Error: {$mail->ErrorInfo}";
}

mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
         }
      }
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Checkout</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
   <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>

<?php include 'header.php'; ?>

<div class="heading">
   <h3>Checkout</h3>
   <p> <a href="home.php">Home</a> / Checkout </p>
</div>

<section class="display-order">
   <?php  
      $grand_total = 0;
      $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select_cart) > 0){
         while($fetch_cart = mysqli_fetch_assoc($select_cart)){
            $total_price = ($fetch_cart['price'] * $fetch_cart['quantity']);
            $grand_total += $total_price;
   ?>
   <p> <?php echo $fetch_cart['name']; ?> <span>(<?php echo 'Rs. '.$fetch_cart['price'].'/-'.' x '. $fetch_cart['quantity']; ?>)</span> </p>
   <?php
      }
   }else{
      echo '<p class="empty">Your cart is empty</p>';
   }
   ?>
   <div class="grand-total"> Grand Total : <span>Rs. <?php echo $grand_total; ?>/-</span> </div>
</section>

<section class="checkout">

   <form id="order-form" action="" method="post">
      <h3>Place Your Order</h3>
      <div class="flex">
         <div class="inputBox">
            <span>Your Name :</span>
            <input type="text" name="name" required placeholder="Enter your name">
         </div>
         <div class="inputBox">
            <span>Your Number :</span>
            <input type="number" name="number" required placeholder="Enter your number">
         </div>
         <div class="inputBox">
            <span>Your Email :</span>
            <input type="email" name="email" required placeholder="Enter your email">
         </div>
         <div class="inputBox">
            <span>Payment Method :</span>
            <select name="method" id="payment-method" required>
               <option value="cash on delivery">Cash on Delivery</option>
               <option value="razorpay">Razorpay</option>
            </select>
         </div>
         <div class="inputBox">
            <span>Address Line 01 :</span>
            <input type="number" min="0" name="flat" required placeholder="e.g. Flat no.">
         </div>
         <div class="inputBox">
            <span>Street :</span>
            <input type="text" name="street" required placeholder="e.g. Street name">
         </div>
         <div class="inputBox">
            <span>City :</span>
            <input type="text" name="city" required placeholder="e.g. Mumbai">
         </div>
         <div class="inputBox">
            <span>State :</span>
            <input type="text" name="state" required placeholder="e.g. Maharashtra">
         </div>
         <div class="inputBox">
            <span>Country :</span>
            <input type="text" name="country" required placeholder="e.g. India">
         </div>
         <div class="inputBox">
            <span>Pin Code :</span>
            <input type="number" min="0" name="pin_code" required placeholder="e.g. 123456">
         </div>
      </div>
      
      <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
      <input type="hidden" name="order_btn" value="1" id="razorpay-order-btn">
      <input type="submit" value="Order Now (COD)" class="btn" name="order_btn" id="cod-btn">
      
      <button type="button" class="btn" id="razorpay-btn">Pay with Razorpay</button>
      </form>

</section>

<?php include 'footer.php'; ?>
<script src="js/script.js"></script>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
   const paymentMethod = document.querySelector("select[name='method']");
   const razorpayBtn = document.getElementById("razorpay-btn");
   const form = document.getElementById("order-form");
   const orderBtn = document.querySelector("input[name='order_btn']");

   const razorpayOptions = {
      key: "rzp_test_GxPcQRJO31H06E", // Replace this with your actual Razorpay Key ID
      amount: <?php echo $grand_total * 100; ?>, // amount in paise
      currency: "INR",
      name: "Online Flower Shop",
      description: "Purchase",
      handler: function (response) {
         document.getElementById("razorpay_payment_id").value = response.razorpay_payment_id;
         form.submit(); // Submit the form after successful payment
      },
      prefill: {
         name: "",
         email: ""
      },
      theme: {
         color: "#F37254"
      }
   };

   // Razorpay Button Click
   razorpayBtn.addEventListener("click", function (e) {
      e.preventDefault();
      const rzp = new Razorpay(razorpayOptions);
      rzp.open();
   });

   // If user tries to submit via Order Now (COD) while Razorpay is selected
   orderBtn.addEventListener("click", function (e) {
      const selectedMethod = paymentMethod.value;
      if (selectedMethod === "razorpay") {
         e.preventDefault(); // prevent normal form submission
         const rzp = new Razorpay(razorpayOptions);
         rzp.open();
      }
   });

   // Toggle buttons based on method
   paymentMethod.addEventListener("change", function () {
      if (this.value === "razorpay") {
         razorpayBtn.style.display = "block";
         orderBtn.style.display = "none";
      } else {
         razorpayBtn.style.display = "none";
         orderBtn.style.display = "block";
      }
   });

   // Initial state
   if (paymentMethod.value === "razorpay") {
      razorpayBtn.style.display = "block";
      orderBtn.style.display = "none";
   } else {
      razorpayBtn.style.display = "none";
      orderBtn.style.display = "block";
   }
});
</script>

</body>
</html>

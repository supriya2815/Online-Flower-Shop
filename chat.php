<?php
require_once "phpqrcode/qrlib.php";
include 'cart.php';
// Values you can change
$upi_id = "merchantid@icici"; // Your UPI ID (PhonePe or any)
$payee_name = "My Shop"; // Your business or name

// Optional: get amount from URL or form
$amount = isset($_GET['amount']) ? $_GET['amount'] : '';

// UPI URL
$upi_link = "upi://pay?pa=$upi_id&pn=$payee_name&am=$amount&cu=INR";

// Generate QR Code on the fly (no saving needed)
ob_start();
QRcode::png($upi_link, null, QR_ECLEVEL_L, 5);
$image = base64_encode(ob_get_contents());
ob_end_clean();
?>

<html>
<head>
    <title>UPI Payment QR</title>
</head>
<body>
    <h2>Scan to Pay via PhonePe / UPI</h2>
    <form method="get">
        <input type="number" name="amount" step="0.01" placeholder="Enter Amount in INR" required>
        <!--<button type="submit">Generate QR</button>-->
        <p>QR code : <span>Rs.<?php echo $grand_total; ?>/-</span></p>
    </form>

    <?php if ($amount): ?>
        <h3>Amount: ₹<?php echo htmlspecialchars($amount); ?></h3>
        <img src="data:image/png;base64,<?php echo $image; ?>" alt="UPI QR">
    <?php endif; ?>
</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $method = $_POST['method'];

    if ($method == "Phonepe") {
        header("Location: po.php"); // Redirect to PhonePe payment page
        exit();
    } elseif ($method == "credit card") {
        header("Location: p.html"); // Redirect to credit card payment page
        exit();
    } elseif ($method == "paytm") {
        header("Location: paytm_payment.php"); // Redirect to Paytm payment page
        exit();
    } else {
        echo "Selected Payment Method: " . htmlspecialchars($method);
    }
}
?>
<?php

include_once './src/Razorpay.php';
use Razorpay\Api\Api;

$api_key = 'rzp_test_FzD2tyTnk173nR';
$api_secret = 'xhb8Hz4JpuJ5A0bhopT290vh';
if (isset($_POST['ORDER_ID'])) {
    $order_id = $_POST['ORDER_ID'];
    $amount = $_POST['TXN_AMOUNT'];
}
try {
    $api = new Api($api_key, $api_secret);
    $orderData = [
        'receipt' => $order_id,
        'amount' => (int)($amount * 100),
        'currency' => 'INR',
        'notes' => array(
            'plan' => 'hello'
        )
    ];
    $payment_order = $api->order->create($orderData);
    echo json_encode(array(
        'order_id:' => $payment_order['id'],
        'amount' => $payment_order['amount'],
        ));
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
    exit;
}
?>



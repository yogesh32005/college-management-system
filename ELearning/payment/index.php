<?php
include_once './src/Razorpay.php';
use Razorpay\Api\Api;
$api_key = 'rzp_test_FzD2tyTnk173nR';
$api_secret = 'xhb8Hz4JpuJ5A0bhopT290vh';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['ORDER_ID'])) {
        $order_id = $_POST['ORDER_ID'];
        $amount = $_POST['TXN_AMOUNT'];
        $user_email = $_POST['CUST_ID'];
        $user_type = $_POST['INDUSTRY_TYPE_ID'];
        $chanel_name = $_POST['CHANNEL_ID'];
        ?>
        <script src="../js/jquery.min.js"></script>
        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
        <script>
    $(document).ready(function () {
                $.ajax({
                    url: './payment2.php',
                    type: 'POST',
                    data: {
                        ORDER_ID: '<?php echo $order_id; ?>',
                        TXN_AMOUNT: '<?php echo $amount; ?>',
                    },
                    success: function (response) {
                        var payment_order = JSON.parse(response);
                        startPayment(payment_order['order_id'], payment_order['amount'], '<?php echo $user_email; ?>', '<?php echo $user_email; ?>');
                    },
                    error: function (xhr, status, error) {
                        alert('An error occurred while processing the payment.');
                        console.error(error); // Log the error for debugging
                    }
                });
            });
            function startPayment(order_id, amount, user_name, user_email) {
                var options = {
                    key: 'rzp_test_FzD2tyTnk173nR',
                    amount: (amount),
                    currency: "INR",
                    name: "Acme Corp",
                    description: "Test transaction",
                    image: "https://cdn.razorpay.com/logos/GhRQcyean79PqE_medium.png",
                    order_id: order_id, // This is a sample Order ID. Pass the `id` obtained in the response of Step 1
                    prefill: {
                        name: user_name,
                        email: user_email,
                        contact: 10000000000
                    },
                    notes: {
                        address: "Satya Corporate Office"
                    },
                    theme: {
                        "color": "#3399cc"
                    },
                    "handler": function (response) {
                        $.ajax({
                            url: './pgResponse.php',
                            type: 'POST',
                            data: {
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_signature: response.razorpay_signature,
                                ORDER_ID: '<?php echo $order_id; ?>',
                                TXN_AMOUNT: '<?php echo $amount; ?>',
                                STATUS: 'TXN_SUCCESS',
                                RESPMSG: 'Transaction successful',
                                TXNDATE: new Date().toISOString().slice(0, 19).replace('T', ' '),
                            },
                            success: function (response) {
                                // alert('Payment processed successfully!');
                                console.log(response); // Log the response for debugging
                                var payment_order = JSON.parse(response);
                                console.log(payment_order);
                                if (payment_order.status === 'success') {
                                    setTimeout(() => {
                                        window.location.href = '../Student/myCourse.php';
                                    }, 1500);
                                } else {
                                    alert('Payment failed!');
                                    window.location.href = '../Student/myCourse.php';
                                }
                            },
                            error: function (xhr, status, error) {
                                alert('An error occurred while processing the payment.');
                                console.error(error); // Log the error for debugging
                            }
                        });
                    }
                };
                var rzp = new Razorpay(options);
                rzp.open();
                rzp.on('payment.failed', function (response) {
                    alert(response.error.reason);
                });
            }
        </script>
        <?php
    } else {
        echo 'not set id';
    }
} else {
    echo "bad request";
}
?>
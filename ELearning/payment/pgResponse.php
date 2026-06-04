<?php

include('../dbConnection.php');
session_start();
$paytmChecksum = "";
$paramList = array();

	if ($_POST["STATUS"] == "TXN_SUCCESS") {
		if(isset($_POST['ORDER_ID']) && isset($_POST['TXN_AMOUNT'])){
			$order_id = $_POST['ORDER_ID'];
			$stu_email = $_SESSION['stuLogEmail'];
			$course_id = $_SESSION['course_id'];
			$status = $_POST['STATUS'];
			$respmsg = $_POST['RESPMSG'];
			$amount = $_POST['TXN_AMOUNT'];
			$date = $_POST['TXNDATE'];

			$sql = "INSERT INTO courseorder(order_id, stu_email, course_id, status, respmsg, amount, order_date) VALUES ('$order_id', '$stu_email', '$course_id', '$status', '$respmsg', '$amount', '$date')";
			
				if($conn->query($sql) == TRUE){
					
				echo json_encode(array(
					'status' => 'success',
					'message' => 'Payment successful!',
					));
				}
				else{
					echo json_encode(array(
						'status' => 'error',
						'message' => 'query failed!',
						));
				}
		}
			
	}
	else {
		echo json_encode(array(
			'status' => 'error',
			'message' => 'Payment failed!',
			));
	}

	
	



?>
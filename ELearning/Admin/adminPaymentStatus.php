<?php
  define('TITLE', 'Payment Status');
  define('PAGE', 'paymentstatus');
  include('./adminInclude/header.php'); 
 
  include('../dbConnection.php');
	$ORDER_ID = "";
	$requestParamList = array();
	$responseParamList = array();

	if (isset($_POST["ORDER_ID"]) && $_POST["ORDER_ID"] != "") {
 
		$ORDER_ID = $_POST["ORDER_ID"];
	} 
include('./adminInclude/footer.php'); 
?> 

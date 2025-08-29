<?php
// Start a session
session_start();

// Database connection
include "../connection.php"; 

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index");
    exit();
}

$userid = $_SESSION['user_id'];
?>


<!DOCTYPE html>
<html lang="en">

<head>

	<title> Coaching Center Admin </title>
	
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="description" content="" />
	<meta name="keywords" content="">
	<meta name="author" content="" />
	<style>
	table, th, td {
	  border: 1px solid black;
	  border-collapse: collapse;
	  padding:5px;
	  text-align:center;
	}
	</style>
	

</head>

<body class="">
	<!-- [ Pre-loader ] start -->
	<div class="loader-bg">
		<div class="loader-track">
			<div class="loader-fill"></div>
		</div>
	</div>
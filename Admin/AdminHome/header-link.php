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


 $SmsApiUrl="http://bulksmsbd.net/api/smsapi";
 $SmsApiKey="1DQljmPMigakSPYouT3P";
 $SmsSenderId="NHMCH Info";


/*

$sql = "SELECT COUNT(*) AS LoanRequest FROM loan_request WHERE status = 'Pending'";
$stmt = $con->prepare($sql);
$stmt->execute();
$stmt->bind_result($LoanRequest);
$stmt->fetch();
$stmt->close();

// Set a default value if there are no pending records
$LoanRequest = $LoanRequest ?? 0; 

*/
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

	<!-- Favicon icon -->
	<link rel="icon" href="assets/images/favicon1.svg" type="image/x-icon">
	<!-- fontawesome icon -->
	<link rel="stylesheet" href="assets/fonts/fontawesome/css/fontawesome-all.min.css">
	<!-- animation css -->
	<link rel="stylesheet" href="assets/plugins/animation/css/animate.min.css">
	
	<!-- notification css -->
	<link rel="stylesheet" href="assets/plugins/notification/css/notification.min.css">
	
	 <!-- data tables css -->
    <link rel="stylesheet" href="assets/plugins/data-tables/css/datatables.min.css">

	<!-- vendor css -->
	<link rel="stylesheet" href="assets/css/style.css">
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			// Handle all buttons with sweet-multiple class
			document.querySelectorAll('.sweet-multiple').forEach(button => {
				button.addEventListener('click', function(e) {
					e.preventDefault();
					
					Swal.fire({
						title: 'Are you sure?',
						text: "You won't be able to revert this!",
						icon: 'warning',
						showCancelButton: true,
						confirmButtonColor: '#3085d6',
						cancelButtonColor: '#d33',
						confirmButtonText: 'Yes!'
					}).then((result) => {
						if (result.isConfirmed) {
							// If confirmed, submit the form
							const form = this.closest('form');
							if (form) {
								form.submit();
							} else {
								// Alternative action if not in a form
								window.location.href = this.getAttribute('data-url') || '#';
							}
						}
					});
				});
			});
		});
	</script>
	
	

</head>

<body class="">
	<!-- [ Pre-loader ] start -->
	<div class="loader-bg">
		<div class="loader-track">
			<div class="loader-fill"></div>
		</div>
	</div>
<?php
session_start(); // Start the session
include 'connection.php';

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// If user is already logged in (via session or cookie), redirect to admin home page
if (isset($_SESSION['user_id']) || (isset($_COOKIE['user_id']) && !empty($_COOKIE['user_id']))) {
    if (isset($_COOKIE['user_id'])) {
        $_SESSION['user_id'] = $_COOKIE['user_id'];
    }
    header("Location: AdminHome/index");
    exit();
}



// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['user'];
    $password = $_POST['password'];

    // Check if input fields are empty
    if (empty($username) || empty($password)) {
        $error_message = "Username and password are required.";
    } else {
        // Prepare and bind the query
        $stmt = $con->prepare("SELECT * FROM admin_login WHERE admin_name = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // If user exists, verify password
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Here, you should hash the password, but for now, let's check it directly
            if ($password === $user['password'] && $username === $user['admin_name']) {
                $_SESSION['user_id'] = $user['user_id']; // Store the userid in the session

                // Set a cookie that lasts for 30 days
                setcookie("user_id", $user['user_id'], time() + (30 * 24 * 60 * 60), "/");

                header("Location: AdminHome/index");
                exit();
            } else {
                $error_message = "Invalid Credentials ! ";
            }
        } else {
            $error_message = "Invalid username.";
        }

        // Close statement
        $stmt->close();
    }
}

$con->close();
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
	<link rel="icon" href="assets/images/favicon.svg" type="image/x-icon">
	<!-- fontawesome icon -->
	<link rel="stylesheet" href="assets/fonts/fontawesome/css/fontawesome-all.min.css">
	<!-- animation css -->
	<link rel="stylesheet" href="assets/plugins/animation/css/animate.min.css">
	<!-- vendor css -->
	<link rel="stylesheet" href="assets/css/style.css">

</head>

<!-- [ signin-img-tabs ] start -->
<div class="blur-bg-images"></div>
<div class="auth-wrapper">
	<div class="auth-content container">
		<div class="card">
			<div class="row align-items-center">
				<div class="col-md-6">
					<div class="card-body">
						<h2 class="mb-4"> Welcome to <br/><span class="text-c-blue"> Coaching Center Admin </span></h2>
						
						<div class="toggle-block">
							<ol class="position-relative carousel-indicators justify-content-start">
								<li class=""></li>
								<li class="active"></li>
							</ol>

							<?php if (isset($error_message)): ?>
								<p class="error-message bg-danger text-light p-3"><?= $error_message; ?></p>
        					<?php endif; ?>

							<form method="POST" action="">
								<div class="form-group mb-2">
									<label class="form-label">Enter Username </label>
									<input type="text" name="user" class="form-control" placeholder="Your Username">
								</div>
								<div class="form-group mb-3">
									<label class="form-label">Enter Password</label>
									<input type="password" name="password" class="form-control" placeholder="Your Password">
								</div>
								<div class="form-group text-start">
									<div class="checkbox checkbox-primary d-inline">
										<input type="checkbox"  id="checkbox-fill-a1" checked="">
										<label for="checkbox-fill-a1" class="cr"> Save credentials</label>
									</div>
								</div>
								<button type="submit" class="btn btn-primary mb-4 btf">Login</button>
							</form>
							
						</div>
						
					</div>
				</div>
				<div class="col-md-6 d-none d-md-block">
					<img src="assets/images/auth/img-auth-2.jpg" alt=""
						class="img-fluid bd-placeholder-img bd-placeholder-img-lg d-block w-100">
				</div>
			</div>
		</div>
	</div>
</div>
</body>


</html>
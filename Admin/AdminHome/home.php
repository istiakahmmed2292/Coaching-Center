
<!-- [ Main Content ] start -->
<div class="pcoded-main-container">
	<div class="pcoded-wrapper">
		<div class="pcoded-content">
			<div class="pcoded-inner-content">
				<div class="main-body">
					<div class="page-wrapper">
						<!-- [ breadcrumb ] start -->
						<div class="page-header">
							<div class="page-block">
								<div class="row align-items-center">
									<div class="col-md-12">
										<div class="page-header-title">
											<h5>Home</h5>
										</div>
										<ul class="breadcrumb">
											
										</ul>
									</div>
								</div>
							</div>
						</div>
						<!-- [ breadcrumb ] end -->
						<!-- [ Main Content ] start -->
						<div class="row">
							
							<div class="col-xl-12 col-md-12">
								<div class="row">
									<div class="col-md-4">
										<div class="card bg-c-blue order-card">
											<div class="card-body">
												<?php 
													// Correct date format
													$TodayDate = date('Y-m-d');

													// Use placeholder in query
													$stmt = $con->prepare("SELECT SUM(total_collc_fees) as today_collc_fees FROM fees_collect WHERE fees_entry_date = ?");
													$stmt->bind_param("s", $TodayDate);
													$stmt->execute();

													$result = $stmt->get_result();
													$today_collc_fees = $result->fetch_assoc();
													$total_today_fees = $today_collc_fees['today_collc_fees'] ?? 0;

													$stmt->close();
												?>

												<h6 class="m-b-20">Today Fees Collection (Monthly Fees) </h6>
												<h2 class="text-start">
													<span><?php echo number_format($total_today_fees,2); ?> ৳ </span>
													<i class="feather icon-shopping-cart float-end"></i>
												</h2>
											</div>

										</div>
									</div>
									<div class="col-md-4">
										<div class="card bg-c-green order-card">
											<div class="card-body">
												<?php 
													// Correct date format
													$TodayDate = date('Y-m-d');

													// Use placeholder in query
													$stmt = $con->prepare("SELECT SUM(exp_amount) as today_exp_amount FROM expense WHERE exp_date = ?");
													$stmt->bind_param("s", $TodayDate);
													$stmt->execute();

													$result = $stmt->get_result();
													$today_exp = $result->fetch_assoc();
													$total_today_exp = $today_exp['exp_amount'] ?? 0;

													$stmt->close();
												?>
												<h6 class="m-b-20">  Today Expenses </h6>
												<h2 class="text-start"><span><?php echo number_format($total_today_exp,2); ?> ৳</span><i
														class="feather icon-users float-end"></i></h2>
												<!-- <p class="m-b-0 text-end"> Request <span class="float-start">213</span>
												</p> -->
											</div>
										</div>
									</div>
									
									<div class="col-md-4">
										<div class="card bg-c-purple order-card">
											<div class="card-body">
												<?php 
													// Correct date format
													$TodayDate = date('Y-m-d');

													// Use placeholder in query
													$stmt = $con->prepare("SELECT SUM(total_pay_sal) as today_pay_sal FROM pay_salary WHERE sal_entry_date = ?");
													$stmt->bind_param("s", $TodayDate);
													$stmt->execute();

													$result = $stmt->get_result();
													$today_salary_pay = $result->fetch_assoc();
													$total_today_salary_pay = $today_exp['total_pay_sal'] ?? 0;

													$stmt->close();
												?>
												<h6 class="m-b-20"> Today Staff Salary Paid </h6>
												<h2 class="text-start"><span><?php echo number_format($total_today_salary_pay,2); ?> ৳</span><i
														class="feather icon-users float-end"></i></h2>
												<!-- <p class="m-b-0 text-end"> Request <span class="float-start">213</span>
												</p> -->
											</div>
										</div>
									</div>
									
									
									<div class="col-md-4">
										<div class="card bg-c-yellow order-card">
											<div class="card-body">
												<?php 
													// Start and end dates for the current month
													$startDate = date('Y-m-01'); // First day of the month
													$endDate = date('Y-m-d');    // Today

													// Use placeholders for prepared statement
													$stmt = $con->prepare("SELECT SUM(total_collc_fees) as month_collc_fees FROM fees_collect WHERE fees_entry_date BETWEEN ? AND ?");
													$stmt->bind_param("ss", $startDate, $endDate);
													$stmt->execute();

													$result = $stmt->get_result();
													$month_collc_fees = $result->fetch_assoc();
													$total_month_fees = $month_collc_fees['month_collc_fees'] ?? 0;

													$stmt->close();
												?>

												<h6 class="m-b-20">This Month's Fees Collection (Monthly Fees)</h6>
												<h2 class="text-start">
													<span><?php echo number_format($total_month_fees, 2); ?> ৳</span>
													<i class="feather icon-shopping-cart float-end"></i>
												</h2>
											</div>

										</div>
									</div>
									
									<div class="col-md-4">
										<div class="card bg-c-blue order-card">
											<div class="card-body">
												<?php 
													// Start and end dates for the current month
													$startDate = date('Y-m-01'); // First day of the month
													$endDate = date('Y-m-d');    // Today

													// Use placeholders for prepared statement
													$stmt = $con->prepare("SELECT SUM(exp_amount) as month_exp_amount FROM expense WHERE exp_date BETWEEN ? AND ?");
													$stmt->bind_param("ss", $startDate, $endDate);
													$stmt->execute();

													$result = $stmt->get_result();
													$month_exp = $result->fetch_assoc();
													$total_month_exp = $month_exp['month_exp_amount'] ?? 0;

													$stmt->close();
												?>

												<h6 class="m-b-20">This Month's Expenses</h6>
												<h2 class="text-start">
													<span><?php echo number_format($total_month_exp, 2); ?> ৳</span>
													<i class="feather icon-users float-end"></i>
												</h2>
											</div>

										</div>
									</div>
									
									<div class="col-md-4">
										<div class="card bg-c-green order-card">
											<div class="card-body">
												<?php 
													// Start and end dates for the current month
													$startDate = date('Y-m-01'); // First day of the month
													$endDate = date('Y-m-d');    // Today's date

													// Use placeholders for prepared statement
													$stmt = $con->prepare("SELECT SUM(total_pay_sal) as month_pay_sal FROM pay_salary WHERE sal_entry_date BETWEEN ? AND ?");
													$stmt->bind_param("ss", $startDate, $endDate);
													$stmt->execute();

													$result = $stmt->get_result();
													$month_salary_pay = $result->fetch_assoc();
													$total_month_salary_pay = $month_salary_pay['month_pay_sal'] ?? 0;

													$stmt->close();
												?>

												<h6 class="m-b-20">This Month's Staff Salary Paid</h6>
												<h2 class="text-start">
													<span><?php echo number_format($total_month_salary_pay, 2); ?> ৳</span>
													<i class="feather icon-users float-end"></i>
												</h2>
											</div>

										</div>
									</div>
								<div class="d-none">	
									<div class="col-md-4">
										<div class="card mrr-card">
											<div class="card-body mb-3">
												<span class="d-flex align-items-center"><i
														class="fa fa-user text-c-blue f-22 m-r-5"></i> User Level </span>
											</div>
											<div id="average-chart11" class="position-absolute bottom-chart"
												style="height:145px;width:100%;"></div>
											<div class="card-body">
												<h3 class="m-0"> Upward</h3>
												<span>Progressive</span>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="card mrr-card">
											<div class="card-body mb-3">
												<span class="d-flex align-items-center"><i
														class="fab fa-ethereum text-c-green f-22 m-r-5"></i>Visitor Flow</span>
											</div>
											<div id="average-chart12" class="position-absolute bottom-chart"
												style="height:145px;width:100%;"></div>
											<div class="card-body">
												<h3 class="m-0">High</h3>
												<span>Impressive</span>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="card table-card widget-primary-card bg-c-blue">
											<div class="row-table">
												<div class="col-4 card-body-big">
													<i class="feather icon-star-on"></i>
												</div>
												<div class="col-8">
													<h4>4000 +</h4>
													<h6>Ratings Received</h6>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-4">
										<div class="card table-card widget-purple-card bg-c-yellow">
											<div class="row-table">
												<div class="col-4 card-body-big">
													<i class="fas fa-trophy"></i>
												</div>
												<div class="col-8">
													<h4>593</h4>
													<h6>Happy Customer</h6>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="col-md-12 col-xl-4 d-none">
								<div class="card card-social">
									<div class="card-block border-bottom">
										<div class="row align-items-center justify-content-center">
											<div class="col-auto">
												<i class="fab fa-facebook-f text-primary f-36"></i>
											</div>
											<div class="col text-end">
												<h3>12,281</h3>
												<h5 class="text-c-blue mb-0">+7.2% <span class="text-muted">Total
														Likes</span></h5>
											</div>
										</div>
									</div>
									<div class="card-block">
										<div class="row align-items-center justify-content-center card-active">
											<div class="col-6">
												<h6 class="text-center m-b-10"><span
														class="text-muted m-r-5">Target:</span>35,098</h6>
												<div class="progress">
													<div class="progress-bar progress-c-blue progress-primary"
														role="progressbar" style="width:60%;height:6px;"
														aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
												</div>
											</div>
											<div class="col-6">
												<h6 class="text-center  m-b-10"><span
														class="text-muted m-r-5">Duration:</span>350</h6>
												<div class="progress">
													<div class="progress-bar progress-c-green" role="progressbar"
														style="width:45%;height:6px;" aria-valuenow="45"
														aria-valuemin="0" aria-valuemax="100"></div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="col-md-6 col-xl-4 d-none">
								<div class="card card-social">
									<div class="card-block border-bottom">
										<div class="row align-items-center justify-content-center">
											<div class="col-auto">
												<i class="fab fa-twitter text-c-info f-36"></i>
											</div>
											<div class="col text-end">
												<h3>11,200</h3>
												<h5 class="text-c-info mb-0">+6.2% <span class="text-muted">Total
														Likes</span></h5>
											</div>
										</div>
									</div>
									<div class="card-block">
										<div class="row align-items-center justify-content-center card-active">
											<div class="col-6">
												<h6 class="text-center m-b-10"><span
														class="text-muted m-r-5">Target:</span>34,185</h6>
												<div class="progress">
													<div class="progress-bar progress-c-blue bg-primary"
														role="progressbar" style="width:40%;height:6px;"
														aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
												</div>
											</div>
											<div class="col-6">
												<h6 class="text-center  m-b-10"><span
														class="text-muted m-r-5">Duration:</span>800</h6>
												<div class="progress">
													<div class="progress-bar progress-c-green" role="progressbar"
														style="width:70%;height:6px;" aria-valuenow="70"
														aria-valuemin="0" aria-valuemax="100"></div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="col-md-6 col-xl-4 d-none">
								<div class="card card-social">
									<div class="card-block border-bottom">
										<div class="row align-items-center justify-content-center">
											<div class="col-auto">
												<i class="fab fa-google-plus-g text-c-red f-36"></i>
											</div>
											<div class="col text-end">
												<h3>10,500</h3>
												<h5 class="text-c-red mb-0">+5.9% <span class="text-muted">Total
														Likes</span></h5>
											</div>
										</div>
									</div>
									<div class="card-block">
										<div class="row align-items-center justify-content-center card-active">
											<div class="col-6">
												<h6 class="text-center m-b-10"><span
														class="text-muted m-r-5">Target:</span>25,998</h6>
												<div class="progress">
													<div class="progress-bar progress-c-blue bg-primary"
														role="progressbar" style="width:80%;height:6px;"
														aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
												</div>
											</div>
											<div class="col-6">
												<h6 class="text-center  m-b-10"><span
														class="text-muted m-r-5">Duration:</span>900</h6>
												<div class="progress">
													<div class="progress-bar progress-c-green" role="progressbar"
														style="width:50%;height:6px;" aria-valuenow="50"
														aria-valuemin="0" aria-valuemax="100"></div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<!-- sessions-section start -->

							<!-- sessions-section end -->

						</div>
						<div class="col-xl-12 col-md-12">
						  <div class="card">
								<div class="card-header">
								  <h5>Currently active session</h5>
								</div>
								<div class="card-body">
								  <div id="map-container">
									<div id="session-map" style="height:40vh"></div>
								  </div>
								  <div id="session-info" class="mt-3">
									<p class="mb-1"><strong>IP Address:</strong> <span id="session-ip">Loading...</span></p>
									<p class="mb-1"><strong>Location:</strong> <span id="session-location">Loading...</span></p>
									<p class="mb-1"><strong>Coordinates:</strong> <span id="session-coords">Loading...</span></p>
								  </div>
								</div>
						  </div>
						</div>
						<!-- Required Leaflet CSS -->
						<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

						<!-- Required Leaflet JS -->
						<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

						<!-- Your custom location JS -->
						<script src="session-location.js"></script>
						<!-- [ Main Content ] end -->
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- [ Main Content ] end -->
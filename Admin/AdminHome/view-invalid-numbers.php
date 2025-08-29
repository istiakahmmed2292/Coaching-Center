<?php
ob_start();

// Include necessary files
include 'header-link.php';
include 'nav-bar.php';
include 'header-top-chat.php';

// Check if invalid numbers data exists in session
if (!isset($_SESSION['invalid_numbers'])) {
    $_SESSION['error_message'] = "No invalid numbers data found. Please send an SMS first.";
    header("Location: send-sms-all-students");
    exit();
}

// Get the invalid numbers data from session
$invalid_numbers = $_SESSION['invalid_numbers'];
$invalid_count = $_SESSION['invalid_count'];
?>
	
<!-- [ Main Content ] start -->
<section class="pcoded-main-container">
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
                                            <div class="alret bg-primary w-50 mx-auto text-center p-2">
                                                <h5 class="m-b-10 text-light"> Invalid Number  List </h5>
                                            </div>
                                        </div>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ breadcrumb ] end -->
                        <!-- [ Main Content ] start -->

                      
                        <div class="row">
                           
                            <!-- Default ordering table start -->
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5> <a href="class-section-add" class="btn btn-primary" ><span class="pcoded-micon"><i	class="feather icon-plus-square"></i></span> Add New </a> </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="dt-responsive table-responsive">
                                            <table id="order-table" class="table table-striped table-bordered nowrap text-center">
                                                <thead>
                                                    <tr>
														<th>Student ID</th>
														<th>Name</th>
														<th>Mobile Number</th>
														<th>Issue</th>
													</tr>
                                                </thead>
                                                <tbody>
													<?php foreach ($invalid_numbers as $invalid): ?>
													<tr>
														<td><?php echo htmlspecialchars($invalid['id']); ?></td>
														<td><?php echo htmlspecialchars($invalid['name']); ?></td>
														<td><?php echo htmlspecialchars($invalid['number']); ?></td>
														<td>
															<?php 
															$number = '88' . preg_replace('/[^0-9]/', '', $invalid['number']);
															if (!preg_match('/^8801[3-9]/', $number)) {
																echo '<span class="issue-badge badge-warning">Invalid operator code</span>';
															} elseif (strlen($number) != 13) {
																echo '<span class="issue-badge badge-danger">Incorrect length (' . (strlen($number)-2) . ' digits)</span>';
															} else {
																echo '<span class="issue-badge badge-danger">Invalid format</span>';
															}
															?>
														</td>
													</tr>
													<?php endforeach; ?>
												</tbody>
                                                <thead>
                                                    <tr>
														<th>Student ID</th>
														<th>Name</th>
														<th>Mobile Number</th>
														<th>Issue</th>
													</tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Default ordering table end -->
                            
                        </div>
                        <!-- [ Main Content ] end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
<?php ob_end_flush(); ?>
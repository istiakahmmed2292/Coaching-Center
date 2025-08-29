<?php 
include 'header-link.php';
include 'nav-bar.php';
include 'header-top-chat.php';

// Initialize variables
$success_message = '';
$error_message = '';
$has_data = false;

// Check if form is submitted
if (isset($_POST['getExpenseReport'])) {
    $StartDate = $_POST['StartDate'];
    $EndDate = $_POST['EndDate'];
    
    try {
        $sql = "SELECT * from expense                             
        
        left join exp_category on exp_category.exp_cat_id=expense.cat_id
        where exp_date >= '$StartDate' AND exp_date <= '$EndDate'";
		
        $query = $con->query($sql);

        if ($query->num_rows > 0) {
            $has_data = true;
            $success_message = "Report generated successfully!";
        } else {
            $success_message = "No data found for the selected criteria!";
        }

    } catch (Exception $e) {
        $error_message = "Error generating report: " . $e->getMessage();
    }
} else {
    // If someone tries to access this page directly without submitting the form
    header("Location: cash-report-form.php");
    exit();
}
?>

<!-- [ Main Content ] start -->
<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <!-- [ breadcrumb ] start -->
                        <div class="page-header text-center">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="page-header-title">
                                            <div class="alret bg-primary w-50 mx-auto text-center p-2">
                                                <h5 class="m-b-10 text-light">Expense Report Result</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ Main Content ] start -->
                        <div class="row justify-content-center">
                            <div class="col-lg-10">
                                <?php if (!empty($success_message)): ?>
                                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                                <?php endif; ?>
                                <?php if (!empty($error_message)): ?>
                                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                                <?php endif; ?>
                                
                                <?php if ($has_data): ?>
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5>Expense Report Summary  </h5>
										<span>From <?php echo date('d M Y', strtotime($_POST['StartDate'])); ?> to <?php echo date('d M Y', strtotime($EndDate)); ?></span>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped text-center">
                                                <thead class="thead-light">
                                                    <tr>
														<th>#</th>
														<th> Category </th>
														<th> Recipt No </th>
														<th> Expense </th>
														<th> Amount </th>
														<th> Reference </th>
														<th> Entry Date </th>
														
													</tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $sl = 0;    
                                                   
                                                    $TotalAmt = 0;
                                                    
                                                    while ($result = $query->fetch_assoc()): 
                                                       
                                                        $TotalAmt += $result['exp_amount'];
                                                    ?>
                                                    <tr>
                                                        <td class="text-center"><?php echo ++$sl; ?></td>
														<td><?php echo $result['exp_cat_name']; ?></td>
														<td><?php echo $result['memo_no']; ?></td>
														<td><?php echo $result['exp_name']; ?></td>
														<td><?php echo $result['exp_amount']; ?></td>
														<td><?php echo $result['exp_reference']; ?></td>
														<td><?php echo $result['exp_date']; ?></td>
                                                    </tr>
                                                    <?php endwhile; ?>
                                                    
                                                    <tr class="font-weight-bold">
                                                        <td colspan="4" class="text-right">Total = </td>
                                                        
                                                        <td class="text-center"><?php echo $TotalAmt; ?></td>
                                                        <td colspan="2"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                        <div class="text-center mt-3">
                                            <button class="btn btn-primary me-2 print-table">
                                                <i class="fas fa-print"></i> Print Report
                                            </button>
                                            <a href="cash-report-form" class="btn btn-secondary">
                                                <i class="fas fa-arrow-left"></i> Back
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- [ Main Content ] end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- [ Main Content ] end -->

<?php include 'footer.php' ?>
<?php 
include 'header-link.php';
include 'nav-bar.php';
include 'header-top-chat.php';

// Initialize variables
$success_message = '';
$error_message = '';
$has_data = false;

// Check if form is submitted
if (isset($_POST['getCollReport'])) {
    $Class = $_POST['Class'];
    $Year = $_POST['Year'];
    $Month = $_POST['Month'];
    
    try {
        $sql = "SELECT * from fees_collect                             
                left join student_list on student_list.stu_id=fees_collect.stu_id
                left join payment_method on payment_method.mtd_id=fees_collect.paym_method
               
                where class='$Class' AND year='$Year' AND month='$Month'";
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
                                                <h5 class="m-b-10 text-light">Fees Collection Report Result</h5>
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
                                        <h5>Fees Collection Report Summary</h5>
										<span>
											<?php 
											   
											   $pq=mysqli_query($con,"select distinct class_id,class_name from class_section  where class_id = '$Class' ");
											   while($pqrow=mysqli_fetch_array($pq)){
											?>
											Class: <?php echo $pqrow['class_name']; ?>, 
											<?php  }?>
											
											<?php 
											   
											   $pq=mysqli_query($con,"select distinct mnth_id,month_name from month_list  where mnth_id = '$Month' ");
											   while($pqrow=mysqli_fetch_array($pq)){
											?>
											Month: <?php echo $pqrow['month_name']; ?>, 
											<?php  }?>
											
											<?php 
											   
											   $pq=mysqli_query($con,"select distinct year_id,year_name from year_list  where year_id = '$Year' ");
											   while($pqrow=mysqli_fetch_array($pq)){
											?>
											Year: <?php echo $pqrow['year_name']; ?>
											<?php  }?>
										</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Student ID</th>
                                                        <th>Student Name</th>
                                                        <th>Guardian</th>
                                                        <th>Contact/SMS No.</th>
                                                        <th>Monthly Fees</th>
                                                        <th>Stipend/Discount</th>
                                                        <th>Total Paid</th>
                                                        <th>Payment Date</th>
                                                        <th>Payment Type</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $sl = 0;    
                                                    $MonthlyFees = 0;    
                                                    $Discount = 0;    
                                                    $TotalPaid = 0;
                                                    
                                                    while ($result = $query->fetch_assoc()): 
                                                        $MonthlyFees += $result['init_fees'];
                                                        $Discount += $result['fee_discount'];
                                                        $TotalPaid += $result['total_collc_fees'];
                                                    ?>
                                                    <tr>
                                                        <td class="text-center"><?php echo ++$sl; ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($result['stu_code']); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($result['stu_name']); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($result['father_name']); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($result['mobile_no']); ?></td>
                                                        <td class="text-center"><?php echo $result['init_fees']; ?></td>
                                                        <td class="text-center"><?php echo $result['fee_discount']; ?></td>
                                                        <td class="text-center"><?php echo $result['total_collc_fees']; ?></td>
                                                        <td class="text-center"><?php echo date("d-M-Y", strtotime($result['fees_entry_date'])); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($result['mtd_name']); ?></td>
                                                    </tr>
                                                    <?php endwhile; ?>
                                                    
                                                    <tr class="font-weight-bold">
                                                        <td colspan="5" class="text-right">Total = </td>
                                                        <td class="text-center"><?php echo $MonthlyFees; ?></td>
                                                        <td class="text-center"><?php echo $Discount; ?></td>
                                                        <td class="text-center"><?php echo $TotalPaid; ?></td>
                                                        <td colspan="2"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                        <div class="text-center mt-3">
                                            <button class="btn btn-primary me-2 print-table">
                                                <i class="fas fa-print"></i> Print Report
                                            </button>
                                            <a href="cash-report-form.php" class="btn btn-secondary">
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
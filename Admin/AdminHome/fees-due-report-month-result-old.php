<?php 
include 'header-link.php';
include 'nav-bar.php';
include 'header-top-chat.php';

// Initialize variables
$success_message = '';
$error_message = '';
$has_data = false;

// Check if form is submitted
if (isset($_POST['getDueReport'])) {
    $Class = $_POST['Class'];
    $Year = $_POST['Year'];
    $Month = $_POST['Month'];
    
    try {
        // Query to find students who are in the class but haven't paid fees for the selected month/year
        $sql = "SELECT s.*, cs.class_name, cs.student_fee
        FROM student_list s
        LEFT JOIN class_section cs ON s.stu_class = cs.class_id
        WHERE s.stu_class = '$Class' 
        AND s.stu_id NOT IN (
            SELECT f.stu_id 
            FROM fees_collect f
            WHERE f.class = '$Class' 
            AND f.year = '$Year' 
            AND f.month = '$Month'
        )";
        
        $query = $con->query($sql);

        if ($query->num_rows > 0) {
            $has_data = true;
            $success_message = "Due fees report generated successfully!";
        } else {
            $success_message = "No due fees found for the selected criteria!";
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
                                                <h5 class="m-b-10 text-light"> Fees Due Report </h5>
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
                                        <h5>Fees Due Report - Class: <?php echo $Class; ?>, Month: <?php echo $Month; ?>, Year: <?php echo $Year; ?></h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped text-center">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Student ID</th>
                                                        <th>Student Name</th>
                                                        <th>Guardian</th>
                                                        <th>Contact/SMS No.</th>
                                                        <th>Monthly Fees</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $sl = 0;    
                                                    while ($result = $query->fetch_assoc()): 
                                                    ?>
                                                    <tr>
                                                        <td class="text-center"><?php echo ++$sl; ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($result['stu_code']); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($result['stu_name']); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($result['father_name']); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($result['mobile_no']); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($result['student_fee']); ?></td>
                                                    </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                        <div class="text-center mt-3">
                                            <button onclick="window.print()" class="btn btn-primary me-2">
                                                <i class="fas fa-print"></i> Print Report
                                            </button>
                                            <button type="submit" name="SendSms" class="btn btn-secondary">
                                                <i class="fas fa-file"></i> Send SMS
                                            </button>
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
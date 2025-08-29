<?php 
include 'header-link.php';
include 'nav-bar.php';
include 'header-top-chat.php';

// Initialize variables
$success_message = '';
$error_message = '';
$report_data = null;

// Check if form is submitted
if (isset($_POST['getCashReport'])) {
    $startDate = $_POST['StartDate'];
    $endDate = $_POST['EndDate'];
    
    try {
        // Get total collected fees
		 $stmt = $con->prepare("SELECT SUM(total_exam_fees) as total_exam_fees FROM exam_fees_collect 
                              WHERE exam_fees_entry_date BETWEEN ? AND ?");
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $exam_fees_result = $stmt->get_result()->fetch_assoc();
        $total_exam_fees = $exam_fees_result['total_exam_fees'] ?? 0;
        $stmt->close();
		
		
        $stmt = $con->prepare("SELECT SUM(total_ssn_fees) as total_session_fees FROM session_fees_collect 
                              WHERE ssn_fees_pay_date BETWEEN ? AND ?");
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $session_fees_result = $stmt->get_result()->fetch_assoc();
        $total_session_fees = $session_fees_result['total_session_fees'] ?? 0;
        $stmt->close();
		
		$stmt = $con->prepare("SELECT SUM(total_collc_fees) as total_fees FROM fees_collect 
                              WHERE fees_entry_date BETWEEN ? AND ?");
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $fees_result = $stmt->get_result()->fetch_assoc();
        $total_fees = $fees_result['total_fees'] ?? 0;
        $stmt->close();

        // Get total salary payments
        $stmt = $con->prepare("SELECT SUM(total_pay_sal) as total_salary FROM pay_salary 
                              WHERE sal_entry_date BETWEEN ? AND ?");
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $salary_result = $stmt->get_result()->fetch_assoc();
        $total_salary = $salary_result['total_salary'] ?? 0;
        $stmt->close();

        // Get total expenses
        $stmt = $con->prepare("SELECT SUM(exp_amount) as total_expenses FROM expense 
                              WHERE exp_date BETWEEN ? AND ?");
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $expense_result = $stmt->get_result()->fetch_assoc();
        $total_expenses = $expense_result['total_expenses'] ?? 0;
        $stmt->close();
		
		$total_income = $total_exam_fees + $total_session_fees + $total_fees;
		$total_cost = $total_salary + $total_expenses;

        // Calculate cash report
        $cash_report = $total_income - $total_cost;

        // Prepare report data
        $report_data = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_exam_fees' => $total_exam_fees,
            'total_session_fees' => $total_session_fees,
            'total_fees' => $total_fees,
            'total_salary' => $total_salary,
            'total_expenses' => $total_expenses,
            'cash_report' => $cash_report
        ];

        $success_message = "Report generated successfully!";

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
                                                <h5 class="m-b-10 text-light">Cash Report Result</h5>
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
                                
                                <?php if ($report_data): ?>
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5>Cash Report Summary</h5>
                                        <span>From <?php echo date('d M Y', strtotime($_POST['StartDate'])); ?> to <?php echo date('d M Y', strtotime($_POST['EndDate'])); ?></span>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Description</th>
                                                        <th class="text-right">Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Total Session Fees Collected</td>
                                                        <td class="text-right"><?php echo number_format($report_data['total_session_fees'], 2); ?></td>
                                                    </tr>
													<tr>
                                                        <td>Total Monthly Fees Collected</td>
                                                        <td class="text-right"><?php echo number_format($report_data['total_fees'], 2); ?></td>
                                                    </tr>
													<tr>
                                                        <td>Total Exam Fees Collected</td>
                                                        <td class="text-right"><?php echo number_format($report_data['total_exam_fees'], 2); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Total Salary Paid</td>
                                                        <td class="text-right"><?php echo number_format($report_data['total_salary'], 2); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Total Expenses</td>
                                                        <td class="text-right"><?php echo number_format($report_data['total_expenses'], 2); ?></td>
                                                    </tr>
                                                    <tr class="font-weight-bold" style="background-color: #f8f9fa;">
                                                        <td>Net Cash Flow</td>
                                                        <td class="text-right <?php echo ($report_data['cash_report'] >= 0) ? 'text-success' : 'text-danger'; ?>">
                                                            <?php echo number_format($report_data['cash_report'], 2); ?>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                        <div class="text-center mt-3">
                                            <button class="btn btn-primary me-2 print-table">
                                                <i class="fas fa-print"></i> Print Report
                                            </button>
                                            <a href="cash-report-form" class="btn btn-secondary">
                                                <i class="fas fa-arrow-left"></i> Back to Form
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
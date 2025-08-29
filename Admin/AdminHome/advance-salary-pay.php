<?php include 'header-link.php' ?>


<?php 
    // Check if the form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $StaffId = $_POST['StaffId'];
        $Amount = $_POST['Amount'];
        $PaymentDate = $_POST['PaymentDate'];
        $Month = $_POST['Month'];
        $Year = $_POST['Year'];
        $PaymMthd = $_POST['PaymMthd'];
        $Notes = $_POST['Notes'];
        $Status = "Advance Paid";
        
        // Initialize error flag
        $error_flag = false;
        $error_message = "";
        
        // 1. Validate amount is positive
        if ($Amount <= 0) {
            $error_message .= "Advance amount must be greater than 0!<br>";
            $error_flag = true;
        }
        
        // 2. Get staff's basic salary
        $salaryQuery = "SELECT stuff_salary FROM staff_list WHERE stuff_id = '$StaffId'";
        $salaryResult = mysqli_query($GLOBALS['con'], $salaryQuery);
        $staffSalary = mysqli_fetch_array($salaryResult)[0];
        
        // 3. Validate advance doesn't exceed 50% of salary in single payment
        if ($Amount > ($staffSalary * 0.5)) {
            $error_message .= "Single advance cannot exceed 50% of basic salary!<br>";
            $error_flag = true;
        }
        
        // 4. Check if regular salary already fully paid for this month/year
        $regularPaidQuery = "SELECT COUNT(*) FROM pay_salary 
                            WHERE stuff_id = '$StaffId' 
                            AND year = '$Year' 
                            AND month = '$Month' 
                            AND payment_type = 'regular'
                            AND is_full_paid = TRUE";
        $regularPaidResult = mysqli_query($GLOBALS['con'], $regularPaidQuery);
        $regularPaidCount = mysqli_fetch_array($regularPaidResult)[0];
        
        if ($regularPaidCount > 0) {
            $error_message .= "Regular salary already fully paid for this month/year!<br>";
            $error_flag = true;
        }
        
        // 5. Calculate total advances already paid for this month/year
        $totalAdvancesQuery = "SELECT SUM(total_pay_sal) FROM pay_salary 
                              WHERE stuff_id = '$StaffId' 
                              AND year = '$Year' 
                              AND month = '$Month' 
                              AND payment_type = 'advance'";
        $totalAdvancesResult = mysqli_query($GLOBALS['con'], $totalAdvancesQuery);
        $totalAdvances = mysqli_fetch_array($totalAdvancesResult)[0] ?? 0;
        
        // 6. Validate that new advance + existing advances don't exceed full salary
        if (($totalAdvances + $Amount) > $staffSalary) {
            $remaining = $staffSalary - $totalAdvances;
            $error_message .= "Total advances cannot exceed full salary!<br>";
            $error_message .= "You can pay maximum ".number_format($remaining, 2)." as advance for this month.<br>";
            $error_flag = true;
        }
        
        // Only proceed with insertion if all checks passed
        if (!$error_flag) {
            // Insert the advance payment
            $insertSql = "INSERT INTO pay_salary 
                (stuff_id, year, month, init_salary, bonus_salary, total_pay_sal, sal_entry_date, paym_method, ps_status, payment_type, notes, is_full_paid) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'advance', ?, FALSE)";
            
            $stmt = $con->prepare($insertSql);
            $zero = 0; // For bonus_salary which is 0 for advances
            $stmt->bind_param("ssssssssss", $StaffId, $Year, $Month, $Amount, $zero, $Amount, $PaymentDate, $PaymMthd, $Status, $Notes);

            if ($stmt->execute()) {
                // Check if total advances now equal full salary
                $newTotalAdvances = $totalAdvances + $Amount;
                if (abs($newTotalAdvances - $staffSalary) < 0.01) { // Floating point comparison
                    // Mark all advance payments for this month as full paid
                    $updateSql = "UPDATE pay_salary SET is_full_paid = TRUE 
                                 WHERE stuff_id = '$StaffId' 
                                 AND year = '$Year' 
                                 AND month = '$Month' 
                                 AND payment_type = 'advance'";
                    mysqli_query($GLOBALS['con'], $updateSql);
                }
                
                $_SESSION['success_message'] = "Advance Salary Paid Successfully.";
                header("Location: ".$_SERVER['PHP_SELF']);
                exit();
            } else {
                $error_message = "Error: " . $stmt->error;
            }

            $stmt->close();
        }
    }
    
    $success_message = '';
    if (isset($_SESSION['success_message'])) {
        $success_message = $_SESSION['success_message'];
        unset($_SESSION['success_message']);
    }
?>

<!-- Rest of your HTML form remains the same -->
	
<?php include 'nav-bar.php' ?>
<?php include 'header-top-chat.php' ?>
	
<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <div class="page-header text-center">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="page-header-title">
                                            <div class="alret bg-primary w-50 mx-auto text-center p-2">
                                                    <h5 class="m-b-10 text-light">Record Advance Salary Payment</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Advance Payment Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <?php if (!empty($success_message)): ?>
                                            <div class="alert alert-success"><?php echo $success_message; ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($error_message)): ?>
                                            <div class="alert alert-danger"><?php echo $error_message; ?></div>
                                        <?php endif; ?>
                                    
                                        <form action="" method="POST">
                                            <div class="form-group">
                                                <label class="form-label">Choose Staff</label>
                                                <select class="form-control" name="Staff" id="Staff" onchange="getStaffInfo(this.value)" required>
                                                    <option value="">Select Staff</option>
                                                    <?php 
                                                        $sql = "SELECT stuff_id, stuff_code, stuff_role, stuff_name, stuff_mobile FROM staff_list";
                                                        $result = $con->query($sql);
                                                        while($row = $result->fetch_array()) {
                                                            echo "<option value='".$row[0]."'>".$row[1]." - ".$row[3]."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div> 
                                            
                                            <div class="form-group">
                                                <label class="form-label">Staff Code</label>
                                                <input type="text" name="Code" id="Code" class="form-control" placeholder="Staff Code" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Staff Name</label>
                                                <input type="text" name="Name" id="Name" class="form-control" placeholder="Staff Name" required readonly>
                                                <input type="hidden" name="StaffId" id="StaffId" class="form-control">
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Basic Salary</label>
                                                <input type="text" name="Salary" id="Salary" class="form-control" placeholder="Basic Salary" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Advance Amount (Max 50%)</label>
                                                <input type="number" name="Amount" id="Amount" class="form-control" placeholder="Advance Amount" step="0.01" required>
                                                <small class="text-muted">Maximum advance: 50% of basic salary</small>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">For Month</label>
                                                <select class="form-control" name="Month" required>
                                                    <option value="">Select Month</option>
                                                    <?php 
                                                        $sql = "SELECT mnth_id, month_name FROM month_list";
                                                        $result = $con->query($sql);
                                                        while($row = $result->fetch_array()) {
                                                            echo "<option value='".$row[0]."'>".$row[1]."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">For Year</label>
                                                <select class="form-control" name="Year" required>
                                                    <option value="">Select Year</option>
                                                    <?php 
                                                        $sql = "SELECT year_id, year_name FROM year_list ORDER BY year_id DESC";
                                                        $result = $con->query($sql);
                                                        while($row = $result->fetch_array()) {
                                                            echo "<option value='".$row[0]."'>".$row[1]."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Payment Method</label>
                                                <select class="form-control" name="PaymMthd" required>
                                                    <option value="">Select Payment Method</option>
                                                    <?php 
                                                        $sql = "SELECT mtd_id, mtd_name FROM payment_method";
                                                        $result = $con->query($sql);
                                                        while($row = $result->fetch_array()) {
                                                            echo "<option value='".$row[0]."'>".$row[1]."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Payment Date</label>
                                                <input type="date" name="PaymentDate" class="form-control" value="<?php echo date('Y-m-d')?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Notes</label>
                                                <textarea name="Notes" class="form-control" placeholder="Reason for advance"></textarea>
                                            </div>
                                            
                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary me-2"> Submit </button>
                                                <a href="salary-pay-history" class="btn btn-light">View List</a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function getStaffInfo(staffId) {
    if (staffId) {
        fetch(`get_staff_info.php?staff_id=${staffId}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    document.getElementById('StaffId').value = data.stuff_id;
                    document.getElementById('Code').value = data.stuff_code;
                    document.getElementById('Name').value = data.stuff_name;
                    document.getElementById('Salary').value = data.stuff_salary;
                    // Set max amount to 50% of salary
                    document.getElementById('Amount').max = data.stuff_salary * 0.5;
                } else {
                    alert(data.message);
                    clearStaffFields();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to fetch staff data');
                clearStaffFields();
            });
    } else {
        clearStaffFields();
    }
}

function clearStaffFields() {
    document.getElementById('StaffId').value = '';
    document.getElementById('Code').value = '';
    document.getElementById('Name').value = '';
    document.getElementById('Salary').value = '';
    document.getElementById('Amount').value = '';
    document.getElementById('Amount').max = '';
}
</script>

<?php include 'footer.php' ?>
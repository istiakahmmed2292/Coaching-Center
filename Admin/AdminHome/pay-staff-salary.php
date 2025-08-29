<?php include 'header-link.php' ?>


<?php 
    // Check if the form is submitted
	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $StaffId = $_POST['StaffId'];
        $Year = $_POST['Year'];
        $Month = $_POST['Month'];
        $Salary = $_POST['Salary'];
        $Bonus = $_POST['Bonus'];
        $TotalSalary = $_POST['TotalSalary'];
        $PaymMthd = $_POST['PaymMthd'];
        $Date = $_POST['Date'];
        $Status = "Full Paid";
        
        // Initialize error flag
        $error_flag = false;
        $error_message = "";
        
        // 1. Check if regular salary already paid for this staff/year/month
        $regularPaidQuery = "SELECT COUNT(*) FROM pay_salary 
                           WHERE stuff_id = '$StaffId' 
                           AND year = '$Year' 
                           AND month = '$Month' 
                           AND payment_type = 'regular'";
        $regularPaidResult = mysqli_query($GLOBALS['con'], $regularPaidQuery);
        $regularPaidCount = mysqli_fetch_array($regularPaidResult)[0];
        
        if ($regularPaidCount > 0) {
            $error_message .= "Regular salary already paid for this month/year!<br>";
            $error_flag = true;
        }
        
        // 2. Check if advances have already fully covered the salary
        $advanceStatusQuery = "SELECT is_full_paid FROM pay_salary 
                              WHERE stuff_id = '$StaffId' 
                              AND year = '$Year' 
                              AND month = '$Month' 
                              AND payment_type = 'advance'
                              LIMIT 1";
        $advanceStatusResult = mysqli_query($GLOBALS['con'], $advanceStatusQuery);
        $advanceStatus = mysqli_fetch_assoc($advanceStatusResult);
        
        if ($advanceStatus && $advanceStatus['is_full_paid']) {
            $error_message .= "Salary already fully paid via advance payments!<br>";
            $error_flag = true;
        }
        
        // 3. Calculate total advances already paid
        $totalAdvancesQuery = "SELECT SUM(total_pay_sal) FROM pay_salary 
                              WHERE stuff_id = '$StaffId' 
                              AND year = '$Year' 
                              AND month = '$Month' 
                              AND payment_type = 'advance'";
        $totalAdvancesResult = mysqli_query($GLOBALS['con'], $totalAdvancesQuery);
        $totalAdvances = mysqli_fetch_array($totalAdvancesResult)[0] ?? 0;
        
        // Deduct advances from total salary
        $AmountToPay = $TotalSalary - $totalAdvances;
        
        if ($AmountToPay <= 0) {
            $error_message .= "No amount left to pay after deducting advances!<br>";
            $error_flag = true;
        }
        
        if (!$error_flag) {
            // Insert the regular salary payment
            $insertSql = "INSERT INTO pay_salary 
                (stuff_id, year, month, init_salary, bonus_salary, total_pay_sal, sal_entry_date, paym_method, ps_status, payment_type, is_full_paid) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'regular', TRUE)";
            
            $stmt = $con->prepare($insertSql);
            $stmt->bind_param("sssssssss", $StaffId, $Year, $Month, $Salary, $Bonus, $AmountToPay, $Date, $PaymMthd, $Status);

            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Salary Paid successfully.";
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
        unset($_SESSION['success_message']); // Clear the message after displaying
    }
?>
	
<?php include 'nav-bar.php' ?>
<?php include 'header-top-chat.php' ?>
	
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
                                                    <h5 class="m-b-10 text-light">Pay Staff Salary</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ Main Content ] start -->
                        <div class="row justify-content-center">
                            <!-- [ form-element ] start -->
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Staff Payment Info</h5>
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
                                                <label class="form-label">Mobile</label>
                                                <input type="text" name="Mobile" id="Mobile" class="form-control" placeholder="Mobile" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Role</label>
                                                <input type="text" name="Role" id="Role" class="form-control" placeholder="Role" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Select Year</label>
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
                                                <label class="form-label">Select Month</label>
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
                                                <label class="form-label">Salary Amount</label>
                                                <input type="text" name="Salary" id="Salary" class="form-control" oninput="calculateTotalSalary()" placeholder="Salary Amount" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Bonus</label>
                                                <input type="text" name="Bonus" id="Bonus" class="form-control" oninput="calculateTotalSalary()" placeholder="Bonus" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Total Payable Amount</label>
                                                <input type="text" name="TotalSalary" id="TotalSalary" class="form-control" placeholder="Total Payable Amount" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Select Payment Method</label>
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
                                                <input type="date" name="Date" class="form-control" value="<?php echo date('Y-m-d')?>" required>
                                            </div>
                                            
                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary me-2">Submit</button>
                                                <a href="salary-pay-history" class="btn btn-light">View</a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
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
                    document.getElementById('Mobile').value = data.stuff_mobile;
                    document.getElementById('Role').value = data.stuff_role;
                    document.getElementById('Salary').value = data.stuff_salary;
                    calculateTotalSalary(); // Calculate total after setting salary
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
    document.getElementById('Mobile').value = '';
    document.getElementById('Role').value = '';
    document.getElementById('Salary').value = '';
    document.getElementById('Bonus').value = '';
    document.getElementById('TotalSalary').value = '';
}

function calculateTotalSalary() {
    const salary = parseFloat(document.getElementById('Salary').value) || 0;
    const bonus = parseFloat(document.getElementById('Bonus').value) || 0;
    const total = salary + bonus;
    document.getElementById('TotalSalary').value = total.toFixed(2);
}
</script>

<?php include 'footer.php' ?>
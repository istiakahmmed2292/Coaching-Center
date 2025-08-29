<?php include 'header-link.php' ?>

<?php 
    // Check if the form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $StuID = $_POST['StuID'];
        $ClassId = $_POST['ClassId'];
        $Year = $_POST['Year'];
       
        $SessionFees = $_POST['SessionFees'];
        $Discount = $_POST['Discount'];
        $TotalFees = $_POST['TotalFees'];
        $PaymMthd = $_POST['PaymMthd'];
        $Date = $_POST['Date'];
        $Status = "1";
        
        // Initialize error flag
        $error_flag = false;
        $error_message = "";
        
        // Check if fees already paid for this student, year and month
        $query = "SELECT COUNT(*) FROM session_fees_collect WHERE stu_id = '$StuID' AND year = '$Year'";
        $result = mysqli_query($GLOBALS['con'], $query);
        $count = mysqli_fetch_array($result)[0];
        
        if ($count > 0) {
            $error_message .= " Session Fees already paid for this student for selected year!";
            $error_flag = true;
        }
        
        // Only proceed with insertion if all checks passed
        if (!$error_flag) {
            // Insert the new fees data into the database
            $insertSql = "INSERT INTO session_fees_collect 
            (stu_id, class, year, init_ssn_fees, ssn_fee_discount, total_ssn_fees, ssn_fees_pay_date, paym_method, ssnf_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $con->prepare($insertSql);
            $stmt->bind_param("sssssssss", $StuID, $ClassId, $Year, $SessionFees, $Discount, $TotalFees, $Date, $PaymMthd, $Status);

            if ($stmt->execute()) {
               $_SESSION['success_message'] = "Fees collected successfully.";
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
                                                    <h5 class="m-b-10 text-light">Session Fees Collection</h5>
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
                                        <h5>Student Payment Info</h5>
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
                                                <label class="form-label">Choose Student</label>
                                                <select class="form-control select-search" name="StuID" id="StuID" required onchange="getStudentInfo(this.value)">
                                                    <option value="">Select Student</option>
                                                    <?php 
                                                        $sql = "SELECT stu_id, stu_code, stu_class, stu_name, mobile_no FROM student_list";
                                                        $result = $con->query($sql);
                                                        while($row = $result->fetch_array()) {
                                                            echo "<option value='".$row[0]."'>".$row[1]." - ".$row[3]."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div> 
                                            
                                            <div class="form-group">
                                                <label class="form-label">Student Name</label>
                                                <input type="text" name="StuName" id="StuName" class="form-control" placeholder="Student Name" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Class & Section</label>
                                                <input type="text" name="ClassSec" id="ClassSec" class="form-control" placeholder="Class & Section" required readonly>
												<input type="hidden" name="ClassId" id="ClassId" class="form-control" placeholder="Class & Section" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Select Year</label>
                                                <select class="form-control select-search" name="Year" id="Year" required>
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
                                                <label class="form-label">Fees Amount</label>
                                                <input type="text" name="SessionFees" id="SessionFees" class="form-control" oninput="CalcTotalFees()" placeholder="Fees Amount" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Wavier/Discount (Tk)</label>
                                                <input type="number" name="Discount" id="Discount" class="form-control" oninput="CalcTotalFees()" placeholder="Discount" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Total Payable Fees</label>
                                                <input type="text" name="TotalFees" id="TotalFees" class="form-control" placeholder="Total Payable Fees" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Select Payment Method</label>
                                                <select class="form-control select-search" name="PaymMthd" required>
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
                                                <a href="session-fees-collection-list" class="btn btn-light">View</a>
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

<script>
		function getStudentInfo(studentId) {
			if (studentId) {
				fetch(`get_student_info.php?stu_id=${studentId}`)
					.then(response => response.json())
					.then(data => {
						if (data.status === 'success') {
							document.getElementById('StuName').value = data.stu_name;
							document.getElementById('ClassSec').value = data.class_name;
							document.getElementById('SessionFees').value = data.session_fee;
							// Store class_id in a hidden field if needed later
							document.getElementById('ClassId').value = data.class_id;
							CalcTotalFees();
						} else {
							alert(data.message);
							clearStudentFields();
						}
					})
					.catch(error => {
						console.error('Error:', error);
						alert('Failed to fetch student data');
						clearStudentFields();
					});
			} else {
				clearStudentFields();
			}
		}

		function clearStudentFields() {
			document.getElementById('StuName').value = '';
			document.getElementById('ClassSec').value = '';
			document.getElementById('SessionFees').value = '';
			document.getElementById('ClassId').value = '';
			document.getElementById('TotalFees').value = '';
		}

    function CalcTotalFees() {
        const fees = parseFloat(document.getElementById('SessionFees').value) || 0;
        const discount = parseFloat(document.getElementById('Discount').value) || 0;
        
        // Calculate total
        const total = fees - discount;
        
        // Display the result
        document.getElementById('TotalFees').value = total.toFixed(2);
    }
</script>

<?php include 'footer.php' ?>
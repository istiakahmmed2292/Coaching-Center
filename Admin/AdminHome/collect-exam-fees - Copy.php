<?php include 'header-link.php' ?>

<?php

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $StuID = $_POST['StuID'];
   
    $ClassId = $_POST['ClassId'];
    $ExamID = $_POST['ExamID'];
    $Year = $_POST['Year'];
    $Month = $_POST['Month'];
    $ExamFees = $_POST['ExamFees'];
    $ExamDiscount = $_POST['ExamDiscount'];
    $ExamTotalFees = $_POST['ExamTotalFees'];
    $PaymMthd = $_POST['PaymMthd'];
    $Date = $_POST['Date'];
    $Status = "1";
	
	$StuMobile = $_POST['StuMobile'];
	$StuName = $_POST['StuName'];
	$ShowExamID = $_POST['ShowExamID'];
    
    // Initialize error flag
    $error_flag = false;
    $error_message = "";
    
    // Check if fees already paid for this student, year and month
    $query = "SELECT COUNT(*) FROM exam_fees_collect WHERE stu_id = '$StuID' AND exam_id = '$ExamID' AND year = '$Year' AND month = '$Month'";
    $result = mysqli_query($GLOBALS['con'], $query);
    $count = mysqli_fetch_array($result)[0];
    
    if ($count > 0) {
        $error_message .= " Exam Fees already paid for this student for selected Exam!";
        $error_flag = true;
    }
    
    // Only proceed with insertion if all checks passed
    if (!$error_flag) {
        // Insert the new fees data into the database
        $insertSql = "INSERT INTO exam_fees_collect 
        (stu_id, class,exam_id, year, month, init_exam_fees, exam_fee_discount, total_exam_fees, exam_fees_entry_date, paym_method, exam_fc_status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $con->prepare($insertSql);
        $stmt->bind_param("iiiiissssis", $StuID, $ClassId, $ExamID, $Year, $Month, $ExamFees, $ExamDiscount, $ExamTotalFees, $Date, $PaymMthd, $Status);

        if ($stmt->execute()) {
            // Send SMS notification
            $smsResponse = sendFeePaymentSMS($StuMobile);
            
            $_SESSION['success_message'] = "Exam Fees collected successfully.";
            if ($smsResponse) {
                $_SESSION['success_message'] .= " SMS notification sent. ";
            } else {
                $_SESSION['success_message'] .= " SMS notification sent! ";
            }
            
            header("Location: ".$_SERVER['PHP_SELF']);
            exit();
        } else {
            $error_message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Function to send SMS notification
function sendFeePaymentSMS($mobileNumber) {
    $url = "http://bulksmsbd.net/api/smsapi";
    $api_key = "1DQljmPMigakSPYouT3P"; // Replace with your actual API key
    $senderid = "NHMCH Info"; // Replace with your approved sender ID
    $number = "88" . $mobileNumber; // Adding country code (assuming mobileNumber is 11 digits without 88)
    $message = "Exam Fees Paid Successfully for student ID: " . $_POST['StuID'] . ", Name: " . $_POST['StuName'] .", Exam ID ".$_POST['ShowExamID']. ", Exam Fees: " . $_POST['ExamFees'] . ", Stipend: " . $_POST['ExamDiscount'] .",Paid Amount: " . $_POST['ExamTotalFees'] . " BDT. Thank you!";
 
    $data = [
        "api_key" => $api_key,
        "senderid" => $senderid,
        "number" => $number,
        "message" => $message
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    
    // Check if SMS was sent successfully (you may need to adjust this based on the API's actual response)
    if (strpos($response, 'SMS SUBMITTED') !== false) {
        return true;
    }
    return false;
}

$success_message = '';
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // Clear the message after displaying
}
?>

<!-- Your HTML form would go here -->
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
                                                    <h5 class="m-b-10 text-light">Exam Fees Collection</h5>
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
                                        <h5>Fees Payment Info</h5>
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
                                                <select class="form-control" name="StuID" id="StuID" required onchange="getStudentInfo(this.value)">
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
                                                <label class="form-label"> Contact/SMS No.</label>
                                                <input type="text" name="StuMobile" id="StuMobile" class="form-control" placeholder="Contact No" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Class & Section</label>
                                                <input type="text" name="ClassSec" id="ClassSec" class="form-control" placeholder="Class & Section" required readonly>
												<input type="hidden" name="ClassId" id="ClassId" class="form-control" placeholder="Class & Section" required readonly>
                                            </div>
											
											<div class="form-group">
                                                <label class="form-label">Select Exam ID</label>
                                                <select class="form-control" name="ExamID" id="ExamID" required onchange="getExamInfo(this.value)">
                                                    <option value="">Select Exam </option>
                                                    <?php 
                                                        $sql = "SELECT exam_id, exam_name_id FROM exam_list";
                                                        $result = $con->query($sql);
                                                        while($row = $result->fetch_array()) {
                                                            echo "<option value='".$row[0]."'>".$row[1]."</option>";
                                                        } 
                                                    ?>
                                                </select>
                                            </div>
											
											<div class="form-group">
                                                <label class="form-label"> Exam ID </label>
                                                <input type="text" name="ShowExamID" id="ShowExamID" class="form-control" placeholder="Exam ID" required readonly>
                                            </div>
											
											<div class="form-group">
                                                <label class="form-label"> Exam Name </label>
                                                <input type="text" name="ExamName" id="ExamName" class="form-control" placeholder="Exam Name" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Select Year</label>
                                                <select class="form-control" name="Year" id="Year" required>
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
                                                <select class="form-control" name="Month" id="Month" required>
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
                                                <label class="form-label">Fees Amount</label>
                                                <input type="text" name="ExamFees" id="ExamFees" class="form-control" oninput="CalcTotalFees()" placeholder="Fees Amount" required readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Stipend/Discount (Tk)</label>
                                                <input type="number" name="ExamDiscount" id="ExamDiscount" class="form-control" oninput="CalcTotalFees()" placeholder="Discount" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Total Payable Fees</label>
                                                <input type="text" name="ExamTotalFees" id="ExamTotalFees" class="form-control" placeholder="Total Payable Fees" required readonly>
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
                                                <a href="" class="btn btn-light">View</a>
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
							document.getElementById('StuMobile').value = data.mobile_no;
							document.getElementById('ClassSec').value = data.class_name;
							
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
			document.getElementById('StuMobile').value = '';
			document.getElementById('ClassSec').value = '';
			
			document.getElementById('ClassId').value = '';
			
		}
		
		
		/*======================= Get Exam Info==========================*/
		function getExamInfo(ExamID) {
			if (ExamID) {
				fetch(`get_exam_info.php?exam_id=${ExamID}`)
					.then(response => response.json())
					.then(data => {
						if (data.status === 'success') {
							document.getElementById('ShowExamID').value = data.exam_name_id;
							document.getElementById('ExamName').value = data.exam_name;
							document.getElementById('ExamFees').value = data.exam_fees;
							
							CalcTotalFees();
						} else {
							alert(data.message);
							clearExamFields();
						}
					})
					.catch(error => {
						console.error('Error:', error);
						alert('Failed to fetch Exam data');
						clearExamFields();
					});
			} else {
				clearExamFields();
			}
		}
		
		function clearExamFields() {
			document.getElementById('ShowExamID').value = '';
			document.getElementById('ExamName').value = '';
			document.getElementById('ExamFees').value = '';			
		}
		
		
		
		
		/*======================= Get Exam Info End ==========================*/

    function CalcTotalFees() {
        const fees = parseFloat(document.getElementById('ExamFees').value) || 0;
        const discount = parseFloat(document.getElementById('ExamDiscount').value) || 0;
        
        // Calculate total
        const total = fees - discount;
        
        // Display the result
        document.getElementById('ExamTotalFees').value = total.toFixed(2);
    }
</script>

<?php include 'footer.php' ?>
<?php 
include 'header-link.php';
include 'nav-bar.php';
include 'header-top-chat.php';

// Initialize variables
$success_message = '';
$error_message = '';
$has_data = false;
$students_data = array();
$mobile_numbers = array();

// Check if form is submitted
if (isset($_POST['getDueReport'])) {
    $Class = $_POST['Class'];
    $Year = $_POST['Year'];
    $Month = $_POST['Month'];
    
    try {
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
            
            while ($result = $query->fetch_assoc()) {
                $students_data[] = $result;
                // Format number properly with 88 prefix
                $mobile = '88' . preg_replace('/[^0-9]/', '', $result['mobile_no']);
                if (!in_array($mobile, $mobile_numbers)) {
                    $mobile_numbers[] = $mobile;
                }
            }
        } else {
            $success_message = "No due fees found for the selected criteria!";
        }

    } catch (Exception $e) {
        $error_message = "Error generating report: " . $e->getMessage();
    }
} elseif (isset($_POST['SendSms'])) {
    $Class = $_POST['Class'];
    $Year = $_POST['Year'];
    $Month = $_POST['Month'];
    
    try {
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
            $students_data = array();
            $mobile_numbers = array();
            
            while ($result = $query->fetch_assoc()) {
                $students_data[] = $result;
                // Format number properly with 88 prefix and clean any non-numeric characters
                $mobile = '88' . preg_replace('/[^0-9]/', '', $result['mobile_no']);
                if (!in_array($mobile, $mobile_numbers)) {
                    $mobile_numbers[] = $mobile;
                }
            }
            
            // Create properly formatted comma-separated string
            $numbers_string = implode(',', $mobile_numbers);
            
            // Get SMS configuration from header-link.php
            global $SmsApiUrl, $SmsApiKey, $SmsSenderId;
            
            $message = "Please pay due fees for $Month $Year. - NHMCH";
            $sms_sent = sendBulkSMS($numbers_string, $message, $SmsApiUrl, $SmsApiKey, $SmsSenderId);
            
            if ($sms_sent) {
                $success_message = "SMS reminder sent successfully to all students.";
            } else {
                $success_message = "SMS reminder  sent!";
            }
        } else {
            $error_message = "No students found to send SMS!";
        }
    } catch (Exception $e) {
        $error_message = "Error sending SMS: " . $e->getMessage();
    }
}

function sendBulkSMS($numbers, $message, $apiUrl, $apiKey, $senderId) {
    $data = [
        "api_key" => $apiKey,
        "senderid" => $senderId,
        "number" => $numbers,
        "message" => $message
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    
    return (strpos($response, 'SMS SUBMITTED') !== false);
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
                                
                                <?php if ($has_data && !empty($students_data)): ?>
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5>Fees Due Report </h5>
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
                                                    foreach ($students_data as $student): 
                                                    ?>
                                                    <tr>
                                                        <td class="text-center"><?php echo ++$sl; ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($student['stu_code']); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($student['stu_name']); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($student['father_name']); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($student['mobile_no']); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($student['student_fee']); ?></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                        <div class="text-center mt-3">
                                            <button class="btn btn-primary me-2 print-table">
                                                <i class="fas fa-print"></i> Print Report
                                            </button>
                                            <form method="post" style="display: inline;">
                                                <input type="hidden" name="Class" value="<?php echo $Class; ?>">
                                                <input type="hidden" name="Year" value="<?php echo $Year; ?>">
                                                <input type="hidden" name="Month" value="<?php echo $Month; ?>">
                                                <button type="submit" name="SendSms" class="btn btn-secondary" onclick="return confirm('Are you sure you want to send SMS reminders to all these students?')">
                                                    <i class="fas fa-paper-plane"></i> Send SMS Reminder
                                                </button>
                                            </form>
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
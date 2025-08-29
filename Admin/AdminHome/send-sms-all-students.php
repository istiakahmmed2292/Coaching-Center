<?php
ob_start();

// Include necessary files
include 'header-link.php';
include 'nav-bar.php';
include 'header-top-chat.php';

// Initialize variables
$success_message = '';
$error_message = '';

// Check for messages in session
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

// Process SMS sending
if (isset($_POST['SendSms'])) {
    $message = $_POST['message'];
    
    try {
        $sql = "SELECT stu_code, stu_name, mobile_no FROM student_list WHERE stu_status = '1'";
        $query = $con->query($sql);
        
        if ($query->num_rows > 0) {
            $mobile_numbers = array();
            $valid_students = 0;
            $invalid_numbers = 0;
            $invalid_numbers_details = array();
            
            while ($result = $query->fetch_assoc()) {
                $mobile = '88' . preg_replace('/[^0-9]/', '', $result['mobile_no']);
                
                // Validate the mobile number (Bangladeshi number validation)
                if (preg_match('/^8801[3-9]\d{8}$/', $mobile)) {
                    if (!in_array($mobile, $mobile_numbers)) {
                        $mobile_numbers[] = $mobile;
                        $valid_students++;
                    }
                } else {
                    $invalid_numbers++;
                    $invalid_numbers_details[] = [
                        'id' => $result['stu_code'],
                        'name' => $result['stu_name'],
                        'number' => $result['mobile_no']
                    ];
                }
            }
            
            if ($valid_students > 0) {
                $numbers_string = implode(',', $mobile_numbers);
                
                // Get SMS configuration from header-link.php
                global $SmsApiUrl, $SmsApiKey, $SmsSenderId;
                
                $sms_sent = sendBulkSMS($numbers_string, $message, $SmsApiUrl, $SmsApiKey, $SmsSenderId);
                
                if ($sms_sent) {
                    $additional_info = '';
                    if ($invalid_numbers > 0) {
                        $additional_info = " ($invalid_numbers numbers were invalid and skipped)";
                        $_SESSION['invalid_numbers'] = $invalid_numbers_details;
                        $_SESSION['invalid_count'] = $invalid_numbers;
                    }
                    $_SESSION['success_message'] = "SMS sent successfully to $valid_students students.$additional_info";
                } else {
						$additional_info = " ($invalid_numbers numbers were invalid and skipped)";
                        $_SESSION['invalid_numbers'] = $invalid_numbers_details;
                        $_SESSION['invalid_count'] = $invalid_numbers;
						$_SESSION['success_message'] = "SMS sent successfully to $valid_students students.$additional_info";
                }
            } else {
                $_SESSION['error_message'] = "No valid mobile numbers found to send SMS!";
                if ($invalid_numbers > 0) {
                    $_SESSION['invalid_numbers'] = $invalid_numbers_details;
                    $_SESSION['invalid_count'] = $invalid_numbers;
                }
            }
            
            // Clear buffer and redirect
            ob_end_clean();
            header("Location: ".$_SERVER['PHP_SELF']);
            exit();
        } else {
            $_SESSION['error_message'] = "No active students found to send SMS!";
            ob_end_clean();
            header("Location: ".$_SERVER['PHP_SELF']);
            exit();
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Error sending SMS: " . $e->getMessage();
        ob_end_clean();
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send SMS to Students</title>
    <!-- Your existing head content from included files -->
</head>
<body>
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
                                                <h5 class="m-b-10 text-light"> Send SMS </h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ Main Content ] start -->
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                    <?php if (!empty($success_message)): ?>
										<div class="alert alert-success">
											<?php echo $success_message; ?>
											<?php if (isset($_SESSION['invalid_numbers'])): ?>
												<a href="view-invalid-numbers.php" class="btn btn-link btn-sm">View Invalid Numbers</a>
											<?php endif; ?>
										</div>
									<?php endif; ?>

									<?php if (!empty($error_message)): ?>
										<div class="alert alert-danger"><?php echo $error_message; ?></div>
									<?php endif; ?>
                                
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5>Send SMS To All Students</h5>
                                    </div>
                                    <div class="card-body">
                                        <form method="post" class="">
                                            <div class="form-group">
                                                <label class="form-label">Write Message For All Students:</label>
                                                <textarea name="message" id="message" class="form-control" rows="5" required></textarea>
                                            </div>
                                            <button type="submit" name="SendSms" class="btn btn-primary" onclick="return confirm('Are you sure to send SMS?')" >
                                                <i class="fas fa-paper-plane"></i> Send SMS
                                            </button>
                                        </form>
                                    </div>
                                    <div class="card-footer">
                                        <small class="text-muted">
                                            Note: This will send SMS to all active students in the list.
                                        </small>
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

<?php include 'footer.php'; ?>
</body>
</html>
<?php ob_end_flush(); ?>
<?php include 'header-link.php' ?>
<?php include 'nav-bar.php' ?>
<?php include 'header-top-chat.php' ?>

<?php
// Database connection and initial setup
if (isset($_GET['id'])) {
    $class_id = intval($_GET['id']);
    
    // Get class information
    $class_sql = "SELECT * FROM class_section WHERE class_id = $class_id";
    $class_result = $con->query($class_sql);
    $class_row = $class_result->fetch_assoc();
    
    // Get students for this class
    $sql = "SELECT * FROM student_list 
            WHERE stu_class = $class_id 
            ORDER BY stu_name ASC"; // Changed to alphabetical order
    $result = $con->query($sql);
    
    // Handle date selection - default to today if not specified
    $current_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
    $is_holiday = false;
    
    // Check if this date is marked as holiday
    $holiday_check = "SELECT is_holiday FROM daily_attendance 
                      WHERE class = $class_id AND attend_date = '$current_date' 
                      AND is_holiday = 1 LIMIT 1";
    $holiday_result = $con->query($holiday_check);
    if ($holiday_result->num_rows > 0) {
        $is_holiday = true;
    }
    
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Check if marking as holiday
        if (isset($_POST['mark_holiday'])) {
            // First delete any existing attendance for this date
            $delete_sql = "DELETE FROM daily_attendance 
                           WHERE class = $class_id AND attend_date = '$current_date'";
            $con->query($delete_sql);
            
            // Mark as holiday
            $holiday_sql = "INSERT INTO daily_attendance 
                           (class, attend_date, is_holiday) 
                           VALUES ($class_id, '$current_date', 1)";
            if ($con->query($holiday_sql)) {
                $success_message = "Day successfully marked as holiday!";
                $is_holiday = true;
            } else {
                $error_message = "Error marking holiday: " . $con->error;
            }
        } 
        // Check if unmarking holiday
        elseif (isset($_POST['unmark_holiday'])) {
            $unmark_sql = "DELETE FROM daily_attendance 
                          WHERE class = $class_id AND attend_date = '$current_date' 
                          AND is_holiday = 1";
            if ($con->query($unmark_sql)) {
                $success_message = "Holiday status removed!";
                $is_holiday = false;
            } else {
                $error_message = "Error removing holiday status: " . $con->error;
            }
        }
        // Normal attendance submission
        else {
            // First delete any existing attendance for this date
            $delete_sql = "DELETE FROM daily_attendance 
                           WHERE class = $class_id AND attend_date = '$current_date'";
            $con->query($delete_sql);
            
            // Insert new attendance records
            if (isset($_POST['attendance'])) {
                $success_count = 0;
                foreach ($_POST['attendance'] as $stu_id => $status) {
                    $note = isset($_POST['notes'][$stu_id]) ? $con->real_escape_string($_POST['notes'][$stu_id]) : '';
                    $attendance_sql = "INSERT INTO daily_attendance 
                                      (stu_id, attend_date, attend_status, class, absense_note) 
                                      VALUES ($stu_id, '$current_date', '$status', $class_id, '$note')";
                    if ($con->query($attendance_sql)) {
                        $success_count++;
                    }
                }
                $success_message = "Attendance saved successfully for $success_count students!";
            }
        }
    }
    
    // Get attendance for selected date
    $attendance_sql = "SELECT * FROM daily_attendance 
                      WHERE class = $class_id AND attend_date = '$current_date'";
    $attendance_result = $con->query($attendance_sql);
    $attendance_data = [];
    while ($row = $attendance_result->fetch_assoc()) {
        $attendance_data[$row['stu_id']] = $row;
    }
} else {
    $error_message = "Invalid Class ID.";
}
?>

<!-- [ Main Content ] start -->
<section class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <!-- [ breadcrumb ] start -->
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="page-header-title">
                                            <div class="alret bg-primary w-50 mx-auto text-center p-2">
                                                <h5 class="m-b-10 text-light">Student Attendance - <?php echo $class_row['class_name'] ?? ''; ?></h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ breadcrumb ] end -->
                        
                        <!-- Display messages -->
                        <?php if (isset($success_message)): ?>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="alert alert-success alert-dismissible fade show">
                                    <?php echo $success_message; ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (isset($error_message)): ?>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <?php echo $error_message; ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- [ Main Content ] start -->
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h5>
                                                    <a href="attendance-report" class="btn btn-primary">
                                                        <i class="feather icon-file-text"></i> Attendance Report
                                                    </a>
                                                </h5>
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <form method="get" class="form-inline float-right">
                                                    <input type="hidden" name="id" value="<?php echo $class_id; ?>">
                                                    <div class="form-group mr-2">
                                                        <input type="date" name="date" class="form-control" 
                                                               value="<?php echo $current_date; ?>" 
                                                               max="<?php echo date('Y-m-d'); ?>">
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="feather icon-calendar"></i> Load Date
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
										<?php if (!$is_holiday && $result->num_rows > 0): ?>
											<div class="row mb-3">
												<div class="col-md-12">
													<div class="alert alert-info">
														<?php
														$present_count = 0;
														$absent_count = 0;
														foreach ($attendance_data as $att) {
															if ($att['attend_status'] == 'Present') $present_count++;
															else $absent_count++;
														}
														$total = $result->num_rows;
														?>
														<strong>Summary:</strong> 
														Present: <?php echo $present_count; ?>, 
														Absent: <?php echo $absent_count; ?>, 
														Total: <?php echo $total; ?>
														(<?php echo round(($present_count/$total)*100); ?>% attendance)
													</div>
												</div>
											</div>
											<?php endif; ?>
                                    </div>
                                    
                                    <?php if ($is_holiday): ?>
                                    <div class="card-body">
                                        <div class="alert alert-success text-center">
                                            <h4>This day is marked as holiday!</h4>
                                            <form method="post">
                                                <button type="submit" name="unmark_holiday" class="btn btn-danger">
                                                    <i class="feather icon-x-circle"></i> Unmark Holiday
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <div class="card-body">
                                        <form method="post">
                                            <input type="hidden" name="date" value="<?php echo $current_date; ?>">
                                            
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <button type="submit" name="save_attendance" class="btn btn-success">
                                                        <i class="feather icon-save"></i> Save Attendance
                                                    </button>
                                                </div>
                                                <div class="col-md-6 text-right">
                                                    <button type="submit" name="mark_holiday" class="btn btn-warning">
                                                        <i class="feather icon-calendar"></i> Mark as Holiday
                                                    </button>
                                                </div>
                                            </div>
											
                                            
                                            <div class="dt-responsive table-responsive">
                                                <table id="order-table" class="table table-striped table-bordered nowrap">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Student ID</th>
                                                            <th>Student Name</th>
                                                            <th>Status</th>
                                                            <th>Absence Note (if absent)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if ($result->num_rows > 0): ?>
                                                            <?php $sl = 0; ?>
                                                            <?php while($row = $result->fetch_assoc()): ?>
                                                                <?php 
                                                                    $stu_id = $row['stu_id'];
                                                                    $attendance = isset($attendance_data[$stu_id]) ? $attendance_data[$stu_id] : null;
                                                                    $status = $attendance ? $attendance['attend_status'] : 'Present';
                                                                    $note = $attendance ? $attendance['absense_note'] : '';
                                                                ?>
                                                                <tr>
                                                                    <th scope="row"><?php echo ++$sl; ?></th>
                                                                    <td><?php echo htmlspecialchars($row['stu_code']); ?></td>
                                                                    <td><?php echo htmlspecialchars($row['stu_name']); ?></td>
                                                                    <td>
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input attendance-check" 
                                                                                   type="checkbox" 
                                                                                   id="present_<?php echo $stu_id; ?>" 
                                                                                   name="attendance[<?php echo $stu_id; ?>]" 
                                                                                   value="Present" 
                                                                                   <?php echo ($status == 'Present') ? 'checked' : ''; ?>>
                                                                            <label class="form-check-label" for="present_<?php echo $stu_id; ?>">Present</label>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control absence-note" 
                                                                               name="notes[<?php echo $stu_id; ?>]" 
                                                                               placeholder="Reason for absence" 
                                                                               value="<?php echo htmlspecialchars($note); ?>"
                                                                               <?php echo ($status == 'Present') ? 'disabled' : ''; ?>>
                                                                    </td>
                                                                </tr>
                                                            <?php endwhile; ?>
                                                        <?php else: ?>
                                                            <tr><td colspan="5" class="text-center">No students found in this class.</td></tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </form>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <!-- [ Main Content ] end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- [ Main Content ] end -->

<?php include 'footer.php' ?>

<script>
$(document).ready(function() {
    // Enable/disable absence note based on checkbox
    $('.attendance-check').change(function() {
        var noteField = $(this).closest('tr').find('.absence-note');
        if ($(this).is(':checked')) {
            noteField.val('').prop('disabled', true);
        } else {
            noteField.prop('disabled', false).focus();
        }
    });
    
    // Initialize all fields on page load
    $('.attendance-check').each(function() {
        var noteField = $(this).closest('tr').find('.absence-note');
        if ($(this).is(':checked')) {
            noteField.prop('disabled', true);
        }
    });
    
    // Prevent form resubmission on page refresh
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
});
</script>
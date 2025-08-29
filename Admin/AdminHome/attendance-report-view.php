<?php include 'header-link.php' ?>
<?php include 'nav-bar.php' ?>
<?php include 'header-top-chat.php' ?>

<?php
// Process report filters
$class_id = $_GET['class_id'] ?? 0;
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';

// Get class name
$class_sql = "SELECT class_name FROM class_section WHERE class_id = $class_id";
$class_result = $con->query($class_sql);
$class_row = $class_result->fetch_assoc();
?>

<section class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="page-header-title">
                                            <div class="alret bg-primary w-50 mx-auto text-center p-2">
                                                <h5 class="m-b-10 text-light">
                                                    Attendance Report: <?php echo $class_row['class_name']; ?>
                                                    (<?php echo date('d M Y', strtotime($from_date)); ?> to <?php echo date('d M Y', strtotime($to_date)); ?>)
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="dt-responsive table-responsive">
                                            <table class="table table-striped table-bordered nowrap">
                                                <thead>
                                                    <tr>
                                                        <th>Student ID</th>
                                                        <th>Student Name</th>
                                                        <?php
                                                        // Generate date columns
                                                        $current = $from_date;
                                                        while (strtotime($current) <= strtotime($to_date)) {
                                                            echo "<th>".date('d M', strtotime($current))."</th>";
                                                            $current = date('Y-m-d', strtotime($current . ' +1 day'));
                                                        }
                                                        ?>
                                                        <th>Total Present</th>
                                                        <th>Total Absent</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    // Get all students in this class
                                                    $students_sql = "SELECT * FROM student_list WHERE stu_class = $class_id ORDER BY stu_name";
                                                    $students_result = $con->query($students_sql);
                                                    
                                                    while ($student = $students_result->fetch_assoc()) {
                                                        echo "<tr>";
                                                        echo "<td>{$student['stu_code']}</td>";
                                                        echo "<td>{$student['stu_name']}</td>";
                                                        
                                                        $total_present = 0;
                                                        $total_absent = 0;
                                                        
                                                        // Check attendance for each date
                                                        $current = $from_date;
                                                        while (strtotime($current) <= strtotime($to_date)) {
                                                            // Check if holiday first
                                                            $holiday_sql = "SELECT is_holiday FROM daily_attendance 
                                                                           WHERE class = $class_id AND attend_date = '$current' 
                                                                           AND is_holiday = 1 LIMIT 1";
                                                            $holiday_result = $con->query($holiday_sql);
                                                            
                                                            if ($holiday_result->num_rows > 0) {
                                                                echo "<td class='bg-warning text-center'>H</td>";
                                                            } else {
                                                                // Check student attendance
                                                                $attendance_sql = "SELECT attend_status FROM daily_attendance 
                                                                                  WHERE stu_id = {$student['stu_id']} 
                                                                                  AND attend_date = '$current' LIMIT 1";
                                                                $attendance_result = $con->query($attendance_sql);
                                                                
                                                                if ($attendance_result->num_rows > 0) {
                                                                    $attendance = $attendance_result->fetch_assoc();
                                                                    if ($attendance['attend_status'] == 'Present') {
                                                                        echo "<td class='bg-success text-white text-center'>P</td>";
                                                                        $total_present++;
                                                                    } else {
                                                                        echo "<td class='bg-danger text-white text-center'>A</td>";
                                                                        $total_absent++;
                                                                    }
                                                                } else {
                                                                    echo "<td class='text-center'>-</td>";
                                                                }
                                                            }
                                                            
                                                            $current = date('Y-m-d', strtotime($current . ' +1 day'));
                                                        }
                                                        
                                                        echo "<td class='text-center'><strong>$total_present</strong></td>";
                                                        echo "<td class='text-center'><strong>$total_absent</strong></td>";
                                                        echo "</tr>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="card-footer text-right">
                                        <button class="btn btn-primary print-table">
                                            <i class="feather icon-printer"></i> Print Report
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php' ?>
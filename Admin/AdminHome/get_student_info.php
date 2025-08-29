<?php
include "../connection.php";

header('Content-Type: application/json');

if (isset($_GET['stu_id'])) {
    $stu_id = $_GET['stu_id'];
    
    // Query using cls_id alias for class_id
    $query = "SELECT s.stu_name,s.mobile_no, c.class_id AS cls_id, c.class_name, c.student_fee,c.session_fee 
              FROM student_list s 
              JOIN class_section c ON s.stu_class = c.class_id 
              WHERE s.stu_id = ?";
    
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $stu_id);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            echo json_encode([
                'status' => 'success',
                'stu_name' => $row['stu_name'],
                'mobile_no' => $row['mobile_no'],
                'class_id' => $row['cls_id'], // Using the alias here
                'class_name' => $row['class_name'],
                'student_fee' => $row['student_fee'],
                'session_fee' => $row['session_fee']
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Student not found'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database query failed'
        ]);
    }
    
    $stmt->close();
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Student ID not provided'
    ]);
}
?>
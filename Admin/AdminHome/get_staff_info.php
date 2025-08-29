<?php
include "../connection.php";

header('Content-Type: application/json');

if (isset($_GET['staff_id'])) {
    $staff_id = $_GET['staff_id'];
    
    $query = "SELECT stuff_id, stuff_code, stuff_role, stuff_name, stuff_mobile, stuff_salary
              FROM staff_list 
              WHERE stuff_id = ?";
    
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $staff_id);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            echo json_encode([
                'status' => 'success',
                'stuff_id' => $row['stuff_id'],
                'stuff_code' => $row['stuff_code'],
                'stuff_role' => $row['stuff_role'],
                'stuff_name' => $row['stuff_name'],
                'stuff_mobile' => $row['stuff_mobile'],
                'stuff_salary' => $row['stuff_salary']
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Staff not found'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database query failed: ' . $stmt->error
        ]);
    }
    
    $stmt->close();
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Staff ID not provided'
    ]);
}
?>
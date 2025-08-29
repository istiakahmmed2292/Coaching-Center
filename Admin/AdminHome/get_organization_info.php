<?php
include 'config.php'; // Your database connection file

header('Content-Type: application/json');

try {
    $sql = "SELECT * FROM invoice_info LIMIT 1";
    $query = $con->query($sql);
    
    if ($query->num_rows > 0) {
        $row = $query->fetch_assoc();
        echo json_encode([
            'name' => $row['org_name'] ?? 'Organization Name',
            'address' => $row['address'] ?? 'Organization Address',
            'mobile' => $row['mobile'] ?? 'Mobile Number',
            'email' => $row['email'] ?? 'Email Address'
        ]);
    } else {
        echo json_encode([
            'name' => 'Organization Name',
            'address' => 'Organization Address',
            'mobile' => 'Mobile Number',
            'email' => 'Email Address'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'name' => 'Organization Name',
        'address' => 'Organization Address',
        'mobile' => 'Mobile Number',
        'email' => 'Email Address'
    ]);
}
?>
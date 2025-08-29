<?php
include "../connection.php";
header('Content-Type: application/json');

if (isset($_GET['class_id'])) {
    $class_id = $_GET['class_id'];

    $query = "SELECT stu_id, stu_code, stu_name FROM student_list WHERE stu_class = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $class_id);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $students = [];

        while ($row = $result->fetch_assoc()) {
            $students[] = [
                'stu_id' => $row['stu_id'],
                'stu_code' => $row['stu_code'],
                'stu_name' => $row['stu_name']
            ];
        }

        echo json_encode(['status' => 'success', 'students' => $students]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database query failed']);
    }

    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Class ID not provided']);
}
?>

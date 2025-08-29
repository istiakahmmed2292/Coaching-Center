<?php
include "../connection.php";
header('Content-Type: application/json');

if (isset($_GET['exam_id'])) {
    $exam_id = $_GET['exam_id'];

    $query = "SELECT el.exam_name_id, el.exam_name, el.exam_class, el.exam_fees, cs.class_name 
              FROM exam_list el
              JOIN class_section cs ON cs.class_id = el.exam_class
              WHERE el.exam_id = ?";

    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $exam_id);

    if ($stmt->execute()) {
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            echo json_encode([
                'status' => 'success',
                'exam_name_id' => $row['exam_name_id'],
                'exam_name' => $row['exam_name'],
                'exam_class' => $row['exam_class'],
                'class_name' => $row['class_name'],
                'exam_fees' => $row['exam_fees']
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Exam not found']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database query failed']);
    }

    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Exam ID not provided']);
}
?>

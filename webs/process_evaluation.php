<?php
require_once 'db_con.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $insert_query = "INSERT INTO evaluations (
        qr_code_data, event_name, attendee_name, attendance_id, overall_rating,
        content_rating, speaker_rating, venue_rating, 
        organization_rating, comments
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param(
        "sssiiiiiss",
        $_POST['qr_code_data'],
        $_POST['event_name'],
        $_POST['attendee_name'],
        $_POST['attendance_id'],
        $_POST['overall_rating'],
        $_POST['content_rating'],
        $_POST['speaker_rating'],
        $_POST['venue_rating'],
        $_POST['organization_rating'],
        $_POST['comments']
    );
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Evaluation submitted successfully!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error submitting evaluation: ' . $conn->error
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>
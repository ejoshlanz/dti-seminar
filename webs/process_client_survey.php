<?php
require_once 'db_con.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set header to JSON
header('Content-Type: application/json');

// Log all POST data for debugging
$log_file = 'debug_eval.log';
file_put_contents($log_file, date('Y-m-d H:i:s') . " - POST Data:\n" . print_r($_POST, true) . "\n", FILE_APPEND);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

try {
    // Get device_id from POST
    $device_id = isset($_POST['device_id']) ? $_POST['device_id'] : '';
    
    if (empty($device_id)) {
        throw new Exception('Device ID is required');
    }
    
    // Check required fields
    if (empty($_POST['qr_code_data']) || empty($_POST['training_title']) || empty($_POST['participant_name'])) {
        throw new Exception('Missing required fields');
    }
    
    // First, ensure the participant_sessions table exists
    $create_sessions_table = "CREATE TABLE IF NOT EXISTS participant_sessions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        qr_code_data VARCHAR(255),
        device_id VARCHAR(255),
        attendance_completed BOOLEAN DEFAULT FALSE,
        evaluation_completed BOOLEAN DEFAULT FALSE,
        attendance_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_participant (qr_code_data, device_id)
    )";
    $conn->query($create_sessions_table);
    
    // Check if this device has already completed evaluation for this QR
    $check_session_query = "SELECT * FROM participant_sessions 
                           WHERE qr_code_data = ? AND device_id = ?";
    $check_session_stmt = $conn->prepare($check_session_query);
    $check_session_stmt->bind_param("ss", $_POST['qr_code_data'], $device_id);
    $check_session_stmt->execute();
    $session_result = $check_session_stmt->get_result();
    
    if ($session_result->num_rows > 0) {
        $session = $session_result->fetch_assoc();
        if ($session['evaluation_completed']) {
            throw new Exception('You have already completed the evaluation for this event.');
        }
    }
    
    // IMPORTANT: Include ALL columns from your table except 'id' (auto_increment)
    // Note: created_at has a DEFAULT CURRENT_TIMESTAMP, so we don't include it
    $insert_query = "INSERT INTO client_surveys (
        qr_code_data, 
        attendance_id, 
        training_title, 
        evaluation_date, 
        participant_name,
        speaker1_name, 
        speaker1_q1, 
        speaker1_q2, 
        speaker1_q3, 
        speaker1_q4, 
        speaker1_q5, 
        speaker1_q6, 
        speaker1_q7,
        speaker2_name, 
        speaker2_q1, 
        speaker2_q2, 
        speaker2_q3, 
        speaker2_q4, 
        speaker2_q5,
        quality_q1, 
        quality_q2, 
        quality_q3, 
        quality_q4,
        timeliness, 
        timeliness_q1, 
        timeliness_q2,
        activities, 
        achievement, 
        capability, 
        overall_quality,
        interesting_thing, 
        improvement_suggestion, 
        additional_comments,
        device_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    // Count the placeholders: 35 placeholders (34 ? plus NOW() for created_at, plus ? for device_id)
    
    $stmt = $conn->prepare($insert_query);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }
    
    // Prepare all values with proper defaults
    $qr_code_data = $_POST['qr_code_data'];
    $attendance_id = isset($_POST['attendance_id']) && !empty($_POST['attendance_id']) ? (int)$_POST['attendance_id'] : 0;
    $training_title = $_POST['training_title'];
    $evaluation_date = $_POST['evaluation_date'];
    $participant_name = $_POST['participant_name'];
    
    $speaker1_name = isset($_POST['speaker1_name']) ? $_POST['speaker1_name'] : '';
    $speaker1_q1 = isset($_POST['speaker1_q1']) ? (int)$_POST['speaker1_q1'] : 0;
    $speaker1_q2 = isset($_POST['speaker1_q2']) ? (int)$_POST['speaker1_q2'] : 0;
    $speaker1_q3 = isset($_POST['speaker1_q3']) ? (int)$_POST['speaker1_q3'] : 0;
    $speaker1_q4 = isset($_POST['speaker1_q4']) ? (int)$_POST['speaker1_q4'] : 0;
    $speaker1_q5 = isset($_POST['speaker1_q5']) ? (int)$_POST['speaker1_q5'] : 0;
    $speaker1_q6 = isset($_POST['speaker1_q6']) ? (int)$_POST['speaker1_q6'] : 0;
    $speaker1_q7 = isset($_POST['speaker1_q7']) ? (int)$_POST['speaker1_q7'] : 0;
    
    $speaker2_name = isset($_POST['speaker2_name']) ? $_POST['speaker2_name'] : '';
    $speaker2_q1 = isset($_POST['speaker2_q1']) ? (int)$_POST['speaker2_q1'] : 0;
    $speaker2_q2 = isset($_POST['speaker2_q2']) ? (int)$_POST['speaker2_q2'] : 0;
    $speaker2_q3 = isset($_POST['speaker2_q3']) ? (int)$_POST['speaker2_q3'] : 0;
    $speaker2_q4 = isset($_POST['speaker2_q4']) ? (int)$_POST['speaker2_q4'] : 0;
    $speaker2_q5 = isset($_POST['speaker2_q5']) ? (int)$_POST['speaker2_q5'] : 0;
    
    $quality_q1 = isset($_POST['quality_q1']) ? (int)$_POST['quality_q1'] : 0;
    $quality_q2 = isset($_POST['quality_q2']) ? (int)$_POST['quality_q2'] : 0;
    $quality_q3 = isset($_POST['quality_q3']) ? (int)$_POST['quality_q3'] : 0;
    $quality_q4 = isset($_POST['quality_q4']) ? (int)$_POST['quality_q4'] : 0;
    
    $timeliness = isset($_POST['timeliness']) ? (int)$_POST['timeliness'] : 0;
    $timeliness_q1 = isset($_POST['timeliness_q1']) ? (int)$_POST['timeliness_q1'] : 0;
    $timeliness_q2 = isset($_POST['timeliness_q2']) ? (int)$_POST['timeliness_q2'] : 0;
    
    $activities = isset($_POST['activities']) ? (int)$_POST['activities'] : 0;
    $achievement = isset($_POST['achievement']) ? (int)$_POST['achievement'] : 0;
    $capability = isset($_POST['capability']) ? (int)$_POST['capability'] : 0;
    $overall_quality = isset($_POST['overall_quality']) ? (int)$_POST['overall_quality'] : 0;
    
    $interesting_thing = isset($_POST['interesting_thing']) ? $_POST['interesting_thing'] : '';
    $improvement_suggestion = isset($_POST['improvement_suggestion']) ? $_POST['improvement_suggestion'] : '';
    $additional_comments = isset($_POST['additional_comments']) ? $_POST['additional_comments'] : '';
    
    // Now bind the parameters - we have 34 parameters to bind
    // Type string for the 34 parameters (excluding created_at which uses DEFAULT)
    $type_string = "sissssiiiiiiisiiiiiiiiiiiiiiiissss"; // Removed one 'i' (Now exactly 34 characters)
    
    $stmt->bind_param(
        $type_string,
        $qr_code_data,
        $attendance_id,
        $training_title,
        $evaluation_date,
        $participant_name,
        $speaker1_name,
        $speaker1_q1,
        $speaker1_q2,
        $speaker1_q3,
        $speaker1_q4,
        $speaker1_q5,
        $speaker1_q6,
        $speaker1_q7,
        $speaker2_name,
        $speaker2_q1,
        $speaker2_q2,
        $speaker2_q3,
        $speaker2_q4,
        $speaker2_q5,
        $quality_q1,
        $quality_q2,
        $quality_q3,
        $quality_q4,
        $timeliness,
        $timeliness_q1,
        $timeliness_q2,
        $activities,
        $achievement,
        $capability,
        $overall_quality,
        $interesting_thing,
        $improvement_suggestion,
        $additional_comments,
        $device_id
    );
    
    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }
    
    // Update or create participant session
    if ($session_result->num_rows > 0) {
        $update_session = "UPDATE participant_sessions 
                          SET evaluation_completed = TRUE 
                          WHERE qr_code_data = ? AND device_id = ?";
        $update_stmt = $conn->prepare($update_session);
        $update_stmt->bind_param("ss", $qr_code_data, $device_id);
        $update_stmt->execute();
        $update_stmt->close();
    } else {
        $insert_session = "INSERT INTO participant_sessions 
                          (qr_code_data, device_id, attendance_id, attendance_completed, evaluation_completed) 
                          VALUES (?, ?, ?, TRUE, TRUE)";
        $insert_stmt = $conn->prepare($insert_session);
        $insert_stmt->bind_param("ssi", $qr_code_data, $device_id, $attendance_id);
        $insert_stmt->execute();
        $insert_stmt->close();
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your evaluation has been submitted successfully.'
    ]);
    
    $stmt->close();
    $check_session_stmt->close();
    
} catch (Exception $e) {
    file_put_contents($log_file, "ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$conn->close();
?>
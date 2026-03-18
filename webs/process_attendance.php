<?php
require_once 'db_con.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get device_id
    $device_id = isset($_POST['device_id']) ? $_POST['device_id'] : '';
    
    if (empty($device_id)) {
        echo json_encode([
            'success' => false,
            'message' => 'Device ID is required'
        ]);
        exit();
    }
    
    // Get event name and find event_id
    $event_name = $_POST['event_name'];
    $event_query = "SELECT id FROM events WHERE event_name = ?";
    $stmt = $conn->prepare($event_query);
    $stmt->bind_param("s", $event_name);
    $stmt->execute();
    $event_result = $stmt->get_result();
    $event = $event_result->fetch_assoc();
    $event_id = $event['id'];
    
    // Check if this device already has attendance for this QR
    $check_query = "SELECT * FROM participant_sessions 
                    WHERE qr_code_data = ? AND device_id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("ss", $_POST['qr_code_data'], $device_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $session = $check_result->fetch_assoc();
        if ($session['attendance_completed']) {
            echo json_encode([
                'success' => false,
                'message' => 'You have already completed attendance'
            ]);
            exit();
        }
    }
    
    // Insert attendance record
    $insert_query = "INSERT INTO attendance (
        qr_code_data, event_id, time_in, title, first_name, middle_name, 
        last_name, suffix, sex, age, employer_type, employment_status, 
        company_office, address, email, device_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param(
        "sisssssssissssss",
        $_POST['qr_code_data'],
        $event_id,
        $_POST['time_in'],
        $_POST['title'],
        $_POST['first_name'],
        $_POST['middle_name'],
        $_POST['last_name'],
        $_POST['suffix'],
        $_POST['sex'],
        $_POST['age'],
        $_POST['employer'],
        $_POST['employment_status'],
        $_POST['company'],
        $_POST['address'],
        $_POST['email'],
        $device_id
    );
    
    if ($stmt->execute()) {
        $attendance_id = $conn->insert_id;
        
        // Insert or update participant session
        if ($check_result->num_rows === 0) {
            $session_query = "INSERT INTO participant_sessions 
                            (qr_code_data, device_id, attendance_completed, attendance_id) 
                            VALUES (?, ?, TRUE, ?)";
            $session_stmt = $conn->prepare($session_query);
            $session_stmt->bind_param("ssi", $_POST['qr_code_data'], $device_id, $attendance_id);
            $session_stmt->execute();
        } else {
            $update_query = "UPDATE participant_sessions 
                           SET attendance_completed = TRUE, attendance_id = ? 
                           WHERE qr_code_data = ? AND device_id = ?";
            $update_stmt = $conn->prepare($update_query);
            $update_stmt->bind_param("iss", $attendance_id, $_POST['qr_code_data'], $device_id);
            $update_stmt->execute();
        }
        
        // Insert social classifications (your existing code)
        if (isset($_POST['classification']) && is_array($_POST['classification'])) {
            // ... your existing classification code
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Attendance recorded successfully',
            'attendance_id' => $attendance_id
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error recording attendance: ' . $stmt->error
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>
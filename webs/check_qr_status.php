<?php
require_once 'db_con.php';

header('Content-Type: application/json');

$qr_code    = $_GET['qr']        ?? '';
$device_id  = $_GET['device_id'] ?? '';
$event_name = $_GET['event']     ?? '';

// Default response
$response = [
    'status'               => 'success',
    'attendance_completed' => false,
    'evaluation_completed' => false,
    'attendance_id'        => null,
    'attendee_name'        => null,
    'device_found'         => false,
    'message'              => 'No record found',
];

if (empty($device_id)) {
    $response['status']  = 'error';
    $response['message'] = 'Missing device ID';
    echo json_encode($response);
    exit;
}

// ─────────────────────────────────────────────────────────────
// Ensure participant_sessions table exists
// ─────────────────────────────────────────────────────────────
$conn->query("CREATE TABLE IF NOT EXISTS participant_sessions (
    id                   INT PRIMARY KEY AUTO_INCREMENT,
    qr_code_data         VARCHAR(255),
    device_id            VARCHAR(255),
    event_name           VARCHAR(500) DEFAULT '',
    attendance_completed BOOLEAN DEFAULT FALSE,
    evaluation_completed BOOLEAN DEFAULT FALSE,
    attendance_id        INT NULL,
    attendee_name        VARCHAR(500) NULL,
    created_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_participant (qr_code_data, device_id)
)");

// Add event_name and attendee_name columns if they don't exist yet (safe migration)
$conn->query("ALTER TABLE participant_sessions ADD COLUMN IF NOT EXISTS event_name VARCHAR(500) DEFAULT ''");
$conn->query("ALTER TABLE participant_sessions ADD COLUMN IF NOT EXISTS attendee_name VARCHAR(500) NULL");

// ─────────────────────────────────────────────────────────────
// CASE 1: QR + device_id lookup (QR scan flow)
// ─────────────────────────────────────────────────────────────
if (!empty($qr_code)) {
    $stmt = $conn->prepare(
        "SELECT * FROM participant_sessions 
         WHERE qr_code_data = ? AND device_id = ? 
         LIMIT 1"
    );
    $stmt->bind_param("ss", $qr_code, $device_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $response['attendance_completed'] = (bool)$row['attendance_completed'];
        $response['evaluation_completed'] = (bool)$row['evaluation_completed'];
        $response['attendance_id']        = $row['attendance_id'];
        $response['attendee_name']        = $row['attendee_name'] ?? null;
        $response['device_found']         = true;
        $response['message']              = 'Device session found';
    } else {
        // New device for this QR — allow fresh attendance
        $response['device_found'] = false;
        $response['message']      = 'New device - ready for attendance';
    }

    echo json_encode($response);
    exit;
}

// ─────────────────────────────────────────────────────────────
// CASE 2: device_id + event_name lookup (page load / event switch)
// ─────────────────────────────────────────────────────────────
if (!empty($event_name)) {
    $stmt = $conn->prepare(
        "SELECT * FROM participant_sessions 
         WHERE device_id = ? AND event_name = ? 
         ORDER BY id DESC LIMIT 1"
    );
    $stmt->bind_param("ss", $device_id, $event_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $response['attendance_completed'] = (bool)$row['attendance_completed'];
        $response['evaluation_completed'] = (bool)$row['evaluation_completed'];
        $response['attendance_id']        = $row['attendance_id'];
        $response['attendee_name']        = $row['attendee_name'] ?? null;
        $response['device_found']         = true;
        $response['message']              = 'Event session found';
    } else {
        $response['message'] = 'No record for this device + event';
    }

    echo json_encode($response);
    exit;
}

// ─────────────────────────────────────────────────────────────
// CASE 3: device_id only — find most recent session (fallback)
// ─────────────────────────────────────────────────────────────
$stmt = $conn->prepare(
    "SELECT * FROM participant_sessions 
     WHERE device_id = ? 
     ORDER BY id DESC LIMIT 1"
);
$stmt->bind_param("s", $device_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $response['attendance_completed'] = (bool)$row['attendance_completed'];
    $response['evaluation_completed'] = (bool)$row['evaluation_completed'];
    $response['attendance_id']        = $row['attendance_id'];
    $response['attendee_name']        = $row['attendee_name'] ?? null;
    $response['device_found']         = true;
    $response['message']              = 'Latest device session found';
}

echo json_encode($response);
?>
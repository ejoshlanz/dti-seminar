<?php
require_once 'db_con.php';

header('Content-Type: application/json');

if (isset($_GET['qr'])) {
    $qr_code = $_GET['qr'];
    
    // Check attendance count for this QR
    $query = "SELECT COUNT(*) as count FROM attendance WHERE qr_code_data = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $qr_code);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    // Check if this specific user has attended (you'll need to implement user identification)
    // For now, we'll just return the count
    
    echo json_encode([
        'count' => $data['count'],
        'hasAttended' => false, // You'll need to check based on user session/cookie
        'hasEvaluated' => false  // You'll need to check evaluation status
    ]);
} else {
    echo json_encode(['count' => 0, 'hasAttended' => false, 'hasEvaluated' => false]);
}
?>
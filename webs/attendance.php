<?php require_once 'db_con.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="styles.css">
    <title>Attendance Check-in</title>
</head>
<body>
    <main class="card">
        <h2>Attendance Registration</h2>
        <p class="subtitle">Please scan the QR or enter your name to check in.</p>

        <!-- QR Placeholder -->
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="background: white; padding: 10px; display: inline-block; border-radius: 8px;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=CHECKIN" alt="QR Code">
            </div>
        </div>

        <form action="save_attendance.php" method="POST" class="form">
            <div class="field">
                <label>Full Name (Judge)</label>
                <input type="text" name="judge_name" placeholder="Enter your full name" required />
            </div>
            <button type="submit" class="btn-primary">Register Attendance</button>
        </form>
    </main>
</body>
</html>
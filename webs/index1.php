<?php 
require_once 'db_con.php'; 

$events_query = "SELECT id, event_name FROM events ORDER BY event_name ASC"; 
$events_result = $conn->query($events_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>DTI Attendance & Evaluation</title>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        :root {
            --bg-color: #061224; 
            --card-bg: #0b1d3a;  
            --card-border: #1e365d;
            --input-bg: #040c17;
            --input-border: #2a436e;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --accent-color: #ffd600; 
            --accent-hover: #e5c000;
            --btn-text: #000000; 
            --accent-green: #10b981;
            --accent-green-hover: #059669;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #061224;
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 24px 16px;
        }

        /* --- Header & Logos --- */
        .app-header {
            width: 100%;
            max-width: 800px;
            text-align: center;
            margin-bottom: 24px;
        }

        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 24px;
            margin-bottom: 24px;
        }

        .logo-box {
            width: 85px;
            height: 85px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-color);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain; 
        }

        /* --- Poster Banner --- */
        .poster-container {
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--card-border);
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.6);
            margin-bottom: 24px;
            background: var(--card-bg);
        }

        .poster-container img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
        }

        .header-title {
            font-size: clamp(20px, 4vw, 24px);
            font-weight: 700;
            color: var(--accent-color);
            margin-bottom: 6px;
            line-height: 1.2;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .header-subtitle {
            font-size: 14px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* --- Main Layout --- */
        .card {
            background: transparent;
            width: 100%;
            max-width: 800px;
        }

        #registrationForm, #evaluationForm { display: none; }

        h2 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 24px;
            line-height: 1.5;
        }

        /* --- Forms & Inputs --- */
        .field { margin-bottom: 16px; }

        .field-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }

        .full-name-row {
            display: grid;
            grid-template-columns: 80px 1fr 1fr 1fr 80px;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .full-name-row { grid-template-columns: 1fr; }
        }

        label {
            display: block;
            color: var(--text-main);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        input[type="text"], input[type="number"], input[type="email"], input[type="date"], select, textarea {
            width: 100%;
            background: rgba(4, 12, 23, 0.5);
            border: 1px solid var(--input-border);
            border-radius: 8px;
            padding: 12px 14px;
            color: var(--text-main);
            font-size: 14px;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        .read-only-box {
            background: rgba(4, 12, 23, 0.8) !important;
            color: var(--text-muted) !important;
            cursor: not-allowed;
            font-family: monospace;
            font-size: 15px !important;
            color: var(--accent-color) !important;
        }

        /* --- Checkboxes --- */
        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 12px;
            margin-top: 10px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-main);
            font-size: 14px;
        }

        .checkbox-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--accent-color);
        }

        /* --- NEW EVALUATION CARD UI --- */
        .part-header {
            color: var(--accent-color);
            font-size: 16px;
            font-weight: 700;
            margin: 40px 0 16px 0;
            text-transform: uppercase;
            border-bottom: 1px solid var(--card-border);
            padding-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .eval-card {
            border: 1px solid var(--input-border);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
            background: rgba(4, 12, 23, 0.4);
        }

        .eval-card-title {
            color: var(--text-main);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .eval-card-subtitle {
            color: var(--text-muted);
            font-size: 12px;
            margin-bottom: 16px;
            font-style: italic;
        }

        .rating-options {
            display: flex;
            gap: 8px;
            justify-content: space-between;
        }

        .radio-pill {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 0;
            border: 1px solid var(--input-border);
            border-radius: 24px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-muted);
            transition: all 0.2s ease;
            background: rgba(255, 255, 255, 0.02);
            -webkit-tap-highlight-color: transparent;
        }

        .radio-pill input[type="radio"] {
            display: none; /* Hide the default radio button */
        }

        /* The visually selected state */
        .radio-pill:has(input:checked) {
            background: var(--accent-color);
            color: var(--btn-text);
            border-color: var(--accent-color);
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(255, 214, 0, 0.3);
        }

        /* Fallback for browsers that don't support :has() */
        .radio-pill input[type="radio"]:checked + span {
            /* This relies on modifying HTML structure slightly if needed, but :has is widely supported now */
        }

        /* --- Buttons --- */
        .btn-primary, .btn-evaluation {
            width: 100%;
            background: var(--accent-color);
            color: var(--btn-text);
            border: none;
            border-radius: 8px;
            padding: 16px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 24px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary:hover { background: var(--accent-hover); }

        .btn-evaluation {
            background: var(--accent-green);
            color: #ffffff;
        }
        .btn-evaluation:hover { background: var(--accent-green-hover); }

        .back-btn {
            background: transparent;
            color: var(--text-muted);
            border: 1px solid var(--input-border);
            border-radius: 8px;
            padding: 14px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            width: 100%;
            transition: all 0.2s;
            margin-top: 16px;
        }
        .back-btn:hover {
            background: rgba(255,255,255,0.05);
            color: var(--text-main);
        }

        /* --- Scanner --- */
        #reader__status_span, #reader div[style*="padding: 10px"] { display: none !important; }
        #reader {
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--input-border);
            background: #000;
            margin: 20px auto;
            max-width: 400px;
        }
        .scanner-instruction {
            color: var(--text-muted);
            font-size: 13px;
            text-align: center;
            margin-top: 16px;
        }

        /* --- Modal Dialog --- */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-dialog {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 32px;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8);
            text-align: center;
        }

        .modal-icon {
            font-size: 48px;
            margin-bottom: 16px;
        }

        .modal-title {
            color: var(--accent-color);
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 12px;
            text-transform: uppercase;
        }

        .modal-message {
            color: var(--text-main);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .modal-actions {
            display: flex;
            gap: 12px;
        }

        .modal-actions button {
            flex: 1;
            padding: 12px 16px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .modal-btn-primary {
            background: var(--accent-color);
            color: var(--btn-text);
        }

        .modal-btn-primary:hover {
            background: var(--accent-hover);
        }

        .modal-btn-secondary {
            background: var(--input-bg);
            color: var(--text-muted);
            border: 1px solid var(--input-border);
        }

        .modal-btn-secondary:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-main);
        }

        input.input-error {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
}

.field-error-msg {
    color: #ef4444;
    font-size: 12px;
    margin-top: 4px;
    display: none;
}

.field-error-msg.visible {
    display: block;
}
    </style>
</head>
<body>

    <!-- Header Section -->
    <header class="app-header">
        <div class="logo-container">
            <div class="logo-box">
                <img src="cnsc_logo1.png" alt="CNSC Logo">
            </div>
            <div class="logo-box">
                <img src="assets/ccms_logo.jpg" alt="CCMS Logo" style="border-radius: 50%;">
            </div>
        </div>

        <div class="poster-container">
            <img src="assets/theme.jpg" alt="Emerging Technologies in AI for Creative Industries - Poster">
        </div>
        
        <h1 class="header-title">AI for Creative Industries</h1>
        <p class="header-subtitle">DTI & CNSC Seminar — Attendance & Evaluation</p>
    </header>

    <!-- Scanner Section -->
    <main class="card scanner-container" id="scannerSection">
        <div class="field">
            <label>Select Target Event</label>
            <select id="eventSelector">
                <?php 
                if ($events_result && $events_result->num_rows > 0) {
                    while($row = $events_result->fetch_assoc()) {
                        echo "<option value='".htmlspecialchars($row['event_name'])."' data-id='".$row['id']."'>".htmlspecialchars($row['event_name'])."</option>";
                    }
                } else {
                    echo "<option value=''>No Events Found</option>";
                }
                ?>
            </select>
        </div>
        
        <div id="reader" style="display: none;"></div>

        <div class="scanner-instruction">
            <button type="button" class="btn-primary" onclick="startQRScanner()" style="margin-top: 12px;">Tap to scan</button>
        </div>
    </main>

    <!-- Attendance Success Section --> 
    <main class="card scanner-container" id="attendanceSuccessSection" style="display: none; text-align: center;">
        <div style="margin-bottom: 24px;">
            <div style="font-size: 48px; margin-bottom: 12px;" id="successIcon">✅</div>
            <h2 style="color: var(--accent-green); margin-bottom: 8px;" id="successTitle">Attendance Recorded!</h2>
            <p class="subtitle" id="successMessage">You can now proceed to evaluation or scan a new code.</p>
        </div>

        <button type="button" class="btn-evaluation" onclick="proceedToEvaluationManual()" style="margin-top: 12px; background: var(--accent-green);" id="proceedEvalBtn">📋 Skip QR & Proceed to Evaluation</button>
        <button type="button" class="btn-primary" onclick="goBackToScanner()" style="margin-top: 12px;" id="scanAnotherBtn">Scan Another Code</button>
    </main>

    <!-- Registration Section -->
    <main class="card" id="registrationForm">
        <h3 class="part-header">Attendance Registration</h3>

        <form id="attendanceForm" action="process_attendance.php" method="POST">
            <div class="field-row">
                <div class="field">
                    <label>Selected Seminar</label>
                    <input type="text" id="finalEventName" name="event_name" readonly class="read-only-box">
                </div>
                <div class="field">
                    <label>Time-In</label>
                    <input type="text" id="displayTime" name="time_in" readonly class="read-only-box">
                </div>
            </div>

            <div class="field">
                <label>Full Name (Title, First, Middle, Last, Suffix)</label>
                <div class="full-name-row">
                    <input type="text" name="title" placeholder="Title" list="titles">
                    <datalist id="titles">
                        <option value="Mr."><option value="Ms."><option value="Mrs."><option value="Dr."><option value="Engr."><option value="Prof.">
                    </datalist>
                    
                    <input type="text" name="first_name" placeholder="First Name *" required>
                    <input type="text" name="middle_name" placeholder="Middle Name">
                    <input type="text" name="last_name" placeholder="Last Name *" required>
                    
                    <select name="suffix">
                        <option value="">Suffix</option>
                        <option value="Jr.">Jr.</option>
                        <option value="Sr.">Sr.</option>
                        <option value="II">II</option>
                        <option value="III">III</option>
                        <option value="IV">IV</option>
                    </select>
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label>Sex</label>
                    <select name="sex" required>
                        <option value="">Select Sex</option>
                        <option value="M">Male</option>
                        <option value="F">Female</option>
                    </select>
                </div>
                <div class="field">
                    <label>Age</label>
                    <input type="number" name="age" placeholder="Age" min="0" max="150" required>
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label>Employer</label>
                    <select name="employer" required>
                        <option value="">Select Employer</option>
                        <option value="Private">Private</option>
                        <option value="Government">Government</option>
                        <option value="Self-Employed">Self-Employed</option>
                        <option value="Unemployed">Unemployed</option>
                        <option value="Student">Student</option>
                    </select>
                </div>
                <div class="field">
                    <label>Employment Status</label>
                    <select name="employment_status" required>
                        <option value="">Select Status</option>
                        <option value="Gov't Employee">Government Employee</option>
                        <option value="Private Employee">Private Employee</option>
                        <option value="Self-Employed">Self-Employed</option>
                        <option value="None">None</option>
                    </select>
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label>Company/Office</label>
                    <input type="text" name="company" placeholder="Organization name">
                </div>
                <div class="field">
                    <label>Complete Address</label>
                    <input type="text" name="address" placeholder="Address" required>
                </div>
            </div>

            <div class="field">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="email@gmail.com" required>
            </div>

            <div class="field">
                <label>Social Classification (Check all that apply)</label>
                <div class="checkbox-group">
                    <div class="checkbox-item"><input type="checkbox" name="classification[]" value="None"><label>None</label></div>
                    <div class="checkbox-item"><input type="checkbox" name="classification[]" value="Abled"><label>Abled</label></div>
                    <div class="checkbox-item"><input type="checkbox" name="classification[]" value="PWD"><label>PWD</label></div>
                    <div class="checkbox-item"><input type="checkbox" name="classification[]" value="4PS"><label>4PS</label></div>
                    <div class="checkbox-item"><input type="checkbox" name="classification[]" value="Youth"><label>Youth</label></div>
                    <div class="checkbox-item"><input type="checkbox" name="classification[]" value="Senior Citizen"><label>Senior Citizen</label></div>
                    <div class="checkbox-item"><input type="checkbox" name="classification[]" value="IP"><label>IP</label></div>
                    <div class="checkbox-item"><input type="checkbox" name="classification[]" value="OFW"><label>OFW</label></div>
                </div>
            </div>
            <div class="field">
                <input type="text" name="other_classification" placeholder="If others, please specify">
            </div>

            <input type="hidden" id="qrResult" name="qr_code_data">
            <input type="hidden" id="attendanceId" name="attendance_id" value="">

            <button type="submit" class="btn-primary">Confirm & Submit Attendance</button>
            <button type="button" class="back-btn" onclick="goBackToScanner()">Return to Scanner</button>
        </form>
    </main>

    <!-- Evaluation Section -->
    <main class="card" id="evaluationForm">
        <form id="evaluationFormElement" action="process_client_survey.php" method="POST">
            
            <div class="field-row">
                <div class="field">
                    <label>Training Title</label>
                    <input type="text" id="evaluationEventName" name="training_title" readonly class="read-only-box">
                </div>
                <div class="field">
                    <label>Date</label>
                    <input type="date" name="evaluation_date" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>

            <div class="field">
                <label>Participant Name</label>
                <input type="text" id="evaluationAttendeeName" name="participant_name" placeholder="Enter full name" required>
            </div>

            <div style="text-align: center; margin-top: 16px; font-size: 13px; color: var(--text-muted);">
                Rating Scale: 5 (Excellent) to 1 (Poor)
            </div>

            <!-- PART 1: SPEAKER 1 -->
            <h3 class="part-header">Part I. Evaluation of the conduct of the training</h3>
            
            <div class="field" style="margin-bottom: 24px;">
                <label>1. Resource Speaker 1 (Name)</label>
                <input type="text" name="speaker1_name" placeholder="Name of Speaker 1" required>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">1.1 Achievement of session objectives</div>
                <div class="eval-card-subtitle">Paglalakbay ng layunin ng sesyon</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="speaker1_q1" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q1" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q1" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q1" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q1" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">1.2 Relevance of topic covered</div>
                <div class="eval-card-subtitle">Kasanayan ng pag-aaralan sa paksa</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="speaker1_q2" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q2" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q2" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q2" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q2" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">1.3 Mastery of the subject matter</div>
                <div class="eval-card-subtitle">Kasangyan sa paksa o aralin</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="speaker1_q3" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q3" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q3" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q3" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q3" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">1.4 Appropriateness</div>
                <div class="eval-card-subtitle">Kasingkapan ng nilalaman</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="speaker1_q4" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q4" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q4" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q4" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q4" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">1.5 Presentation skills</div>
                <div class="eval-card-subtitle">Kasanayan sa paglalahad</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="speaker1_q5" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q5" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q5" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q5" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q5" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">1.6 Presentation of content</div>
                <div class="eval-card-subtitle">Pagkatuto ng layunin ng sesyon</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="speaker1_q6" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q6" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q6" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q6" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q6" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">1.7 Time management</div>
                <div class="eval-card-subtitle">Pananampalataya sa oras</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="speaker1_q7" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q7" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q7" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q7" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker1_q7" value="1"><span>1</span></label>
                </div>
            </div>

            <!-- PART 1: SPEAKER 2 (Optional) -->
            <div class="field" style="margin: 40px 0 24px 0;">
                <label>Resource Speaker 2 (Optional)</label>
                <input type="text" name="speaker2_name" placeholder="Name of Speaker 2">
            </div>

            <div class="eval-card">
                <div class="eval-card-title">1.8 Achievement of session objectives</div>
                <div class="eval-card-subtitle">Paglalakbay ng layunin ng sesyon</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="speaker2_q1" value="5"><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q1" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q1" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q1" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q1" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">1.9 Relevance of topic covered</div>
                <div class="eval-card-subtitle">Kasanayan ng pag-aaralan sa paksa</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="speaker2_q2" value="5"><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q2" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q2" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q2" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q2" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">1.10 Mastery of the subject matter</div>
                <div class="eval-card-subtitle">Kasangyan sa paksa o aralin</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="speaker2_q3" value="5"><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q3" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q3" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q3" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q3" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">1.11 Presentation skills</div>
                <div class="eval-card-subtitle">Kasanayan sa paglalahad</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="speaker2_q4" value="5"><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q4" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q4" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q4" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q4" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">1.12 Time management</div>
                <div class="eval-card-subtitle">Pananampalataya sa oras</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="speaker2_q5" value="5"><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q5" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q5" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q5" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="speaker2_q5" value="1"><span>1</span></label>
                </div>
            </div>

            <!-- QUALITY OF SERVICE -->
            <h3 class="part-header">Quality of Service</h3>

            <div class="eval-card">
                <div class="eval-card-title">2.1 Achievement of the training objective</div>
                <div class="eval-card-subtitle">Pagkatuto ng layunin ng pag-aaralan sa paksa</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="quality_q1" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q1" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q1" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q1" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q1" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">2.2 Usefulness of the training to your needs</div>
                <div class="eval-card-subtitle">Kapakilalaing pag-aaralan sa paksa</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="quality_q2" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q2" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q2" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q2" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q2" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">2.3 Contribution of the training to community development</div>
                <div class="eval-card-subtitle">Ang bagay na nagpapasya sa kaunlaran ng komunidad</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="quality_q3" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q3" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q3" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q3" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q3" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">2.4 Capability of CNSC in conducting the training</div>
                <div class="eval-card-subtitle">Kapaghan ang CNSC sa pag-aaralan sa paksa</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="quality_q4" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q4" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q4" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q4" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="quality_q4" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">3. Timeliness of Service</div>
                <div class="eval-card-subtitle">Kapanahunan ng Serbisyo</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="timeliness" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="timeliness" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="timeliness" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="timeliness" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="timeliness" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">3a.1 Timeliness and relevance to improving current job/operation</div>
                <div class="eval-card-subtitle">Napapamahain at may kaugnayan sa kasalukuyang trabaho</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="timeliness_q1" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="timeliness_q1" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="timeliness_q1" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="timeliness_q1" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="timeliness_q1" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">3b.2 Length of the presentations sufficient for covering the topic</div>
                <div class="eval-card-subtitle">May sapat na haba ang presentasyon para sa buong paksa</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="timeliness_q2" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="timeliness_q2" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="timeliness_q2" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="timeliness_q2" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="timeliness_q2" value="1"><span>1</span></label>
                </div>
            </div>

            <!-- PART II: QUALITY MANAGEMENT -->
            <h3 class="part-header">Part II. Quality Management System</h3>

            <div class="eval-card">
                <div class="eval-card-title">5. Activities at the event</div>
                <div class="eval-card-subtitle">Mga aktibidad sa programa</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="activities" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="activities" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="activities" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="activities" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="activities" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">6. Achievement of the Objective</div>
                <div class="eval-card-subtitle">Pagkatuto ng layunin ng sesyon</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="achievement" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="achievement" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="achievement" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="achievement" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="achievement" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title">7. Capability of CNSC to operationalize the activity</div>
                <div class="eval-card-subtitle">Kapaghan ang CNSC na masisakatuparan ang aktibidad</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="capability" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="capability" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="capability" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="capability" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="capability" value="1"><span>1</span></label>
                </div>
            </div>

            <div class="eval-card">
                <div class="eval-card-title" style="color: var(--accent-color);">Overall Quality of the Service Provided</div>
                <div class="eval-card-subtitle">Kabuuang katotohan ng serbisyo</div>
                <div class="rating-options">
                    <label class="radio-pill"><input type="radio" name="overall_quality" value="5" required><span>5</span></label>
                    <label class="radio-pill"><input type="radio" name="overall_quality" value="4"><span>4</span></label>
                    <label class="radio-pill"><input type="radio" name="overall_quality" value="3"><span>3</span></label>
                    <label class="radio-pill"><input type="radio" name="overall_quality" value="2"><span>2</span></label>
                    <label class="radio-pill"><input type="radio" name="overall_quality" value="1"><span>1</span></label>
                </div>
            </div>

            <!-- COMMENTS -->
            <h3 class="part-header">Part III. Comments & Suggestions</h3>

            <div class="field" style="margin-bottom: 24px;">
                <label>A. What was the most interesting thing you learned in this training?</label>
                <div style="font-size: 11px; color: var(--text-muted); font-style: italic; margin-bottom: 8px;">(Ano ang pinakamakakuha ng inyong interes nila sa inyong natutuhan sa pagsasanay na ito?)</div>
                <textarea name="interesting_thing" rows="3" placeholder="Type your answer here..."></textarea>
            </div>

            <div class="field" style="margin-bottom: 24px;">
                <label>B. What would have made the training session more effective?</label>
                <div style="font-size: 11px; color: var(--text-muted); font-style: italic; margin-bottom: 8px;">(Ano pa kaya ang nasaan ang maidagdagan upang maging epektibo ito?)</div>
                <textarea name="improvement_suggestion" rows="3" placeholder="Type your answer here..."></textarea>
            </div>

            <div class="field" style="margin-bottom: 24px;">
                <label>C. Do you have any additional suggestions/comments/inquiries? Please Specify.</label>
                <div style="font-size: 11px; color: var(--text-muted); font-style: italic; margin-bottom: 8px;">(Mayroon kapa bang karagdagang mga suhestiyon/konektibo/matarungang?)</div>
                <textarea name="additional_comments" rows="3" placeholder="Type your answer here..."></textarea>
            </div>

            <input type="hidden" name="qr_code_data" id="evaluationQrData">
            <input type="hidden" name="attendance_id" id="evaluationAttendanceId">

            <button type="submit" class="btn-evaluation">Submit Evaluation</button>
            <button type="button" class="back-btn" onclick="goBackToScanner()">Cancel & Return</button>
        </form>
    </main>

    <!-- Completed Message -->
    <main class="card" id="completedMessage" style="display: none; text-align: center; padding: 60px 20px;">
        <div style="margin-bottom: 30px;">
            <div style="font-size: 60px; margin-bottom: 16px;">✅</div>
            <h2 style="color: var(--accent-green); margin-bottom: 8px; font-size: 24px;">Response Recorded</h2>
            <p class="subtitle">Your evaluation has been successfully submitted.</p>
        </div>
        
        <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--accent-green); border-radius: 8px; padding: 20px; margin-bottom: 24px;">
            <p style="color: var(--text-main); font-weight: 500; margin-bottom: 8px;">Thank you for your feedback!</p>
            <p class="subtitle">This response has been locked and cannot be modified.</p>
        </div>

        <button class="btn-primary" onclick="startNewEdition()" style="background: var(--accent-color);">Scan Another Code</button>
    </main>

    <!-- Lock Modal Dialog -->
    <div class="modal-overlay" id="lockModal">
        <div class="modal-dialog">
            <div class="modal-icon" id="lockModalIcon">🔒</div>
            <div class="modal-title" id="lockModalTitle">Evaluation Locked</div>
            <div class="modal-message" id="lockModalMessage">Evaluation window is not available at this time.</div>
            <div class="modal-actions">
                <button class="modal-btn-primary" onclick="closeModalDialog()">OK</button>
            </div>
        </div>
    </div>

<script>
    const html5QrCode = new Html5Qrcode("reader");

    async function checkQRStatus(qrData, deviceId) {
        try {
            const url = `check_qr_status.php?qr=${encodeURIComponent(qrData)}&device_id=${encodeURIComponent(deviceId)}`;
            const response = await fetch(url);
            return await response.json();
        } catch (error) {
            return { status: 'error', attendance_completed: false, evaluation_completed: false };
        }
    }

   const qrCodeSuccessCallback = async (decodedText) => {
    const selectedEvent = document.getElementById('eventSelector').value;
    const deviceId = getDeviceId();
    const statusData = await checkQRStatus(decodedText, deviceId);
    
    html5QrCode.stop().then(() => {
        // Check if evaluation is already completed for this device/event
        const completionKey = `eval_completed_${deviceId}_${selectedEvent}`;
        const evaluationCompleted = localStorage.getItem(completionKey) === 'true' || statusData.evaluation_completed;
        
        if (statusData.attendance_completed && evaluationCompleted) {
            document.getElementById('scannerSection').style.display = 'none';
            document.getElementById('completedMessage').style.display = 'block';
            return;
        }
        
        // If attendance not completed, show registration form (NO TIME RESTRICTION)
        if (!statusData.attendance_completed) {
            document.getElementById('scannerSection').style.display = 'none';
            document.getElementById('registrationForm').style.display = 'block';
            
            document.getElementById('finalEventName').value = selectedEvent;
            document.getElementById('qrResult').value = decodedText;
            
            const now = new Date();
            document.getElementById('displayTime').value = now.toLocaleString('en-US', { 
                year: 'numeric', month: '2-digit', day: '2-digit', 
                hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true 
            });

            addDeviceIdToForm('attendanceForm', deviceId);
            
        } else if (statusData.attendance_completed && !evaluationCompleted) {
            // ONLY APPLY TIME RESTRICTION FOR QR-BASED EVALUATION
            const currentHour = new Date().getHours();
            const currentMinutes = new Date().getMinutes();
            const currentTimeInHours = currentHour + (currentMinutes / 60);
            
            // Check if within 5:00 PM to 6:00 PM window (17.00 to 18.00)
            if (currentTimeInHours < 17 || currentTimeInHours >= 18) {
                // Outside 5pm-6pm window - show appropriate message
                if (currentTimeInHours < 17) {
                    // Before 5pm
                    showLockModal(
                        'Evaluation Locked',
                        'QR code evaluation is only available from 5:00 PM to 6:00 PM.\n\n' +
                        'You can still evaluate by:\n' +
                        '• Using the "Early Evaluation" button (no time restriction)\n' +
                        '• Waiting until 5:00 PM\n',
                        '🔒'
                    );
                } else {
                    // After 6pm
                    showLockModal(
                        'Evaluation Window Closed',
                        'The QR evaluation window (5:00 PM - 6:00 PM) has ended.\n\n' +
                        'You can still evaluate using the "Early Evaluation" button above.',
                        '⏰'
                    );
                }
                
                // Show the Early Evaluation button if hidden
                if (isEarlyEvaluationAvailable()) {
    document.getElementById('earlyEvaluationBtn').style.display = 'block';
}
                return;
            }
            
            // Within 5pm-6pm window - proceed to evaluation form
            document.getElementById('scannerSection').style.display = 'none';
            document.getElementById('evaluationForm').style.display = 'block';

            document.getElementById('evaluationQrData').value = decodedText;
            document.getElementById('evaluationEventName').value = selectedEvent;
            document.getElementById('evaluationAttendanceId').value = statusData.attendance_id || '';
if (statusData.attendee_name) {
    const nameField = document.getElementById('evaluationAttendeeName');
    nameField.value = statusData.attendee_name;
    nameField.readOnly = true;
    nameField.classList.add('read-only-box');
    nameField.title = 'Name carried over from attendance registration';
}

            addDeviceIdToForm('evaluationFormElement', deviceId);
        }
    });
};

    function addDeviceIdToForm(formId, deviceId) {
        let form = document.getElementById(formId);
        let field = form.querySelector('input[name="device_id"]');
        if (!field) {
            field = document.createElement('input');
            field.type = 'hidden';
            field.name = 'device_id';
            form.appendChild(field);
        }
        field.value = deviceId;
    }

    function startScanner() {
        html5QrCode.start(
            { facingMode: { exact: "environment" } }, 
            { fps: 10, qrbox: { width: 250, height: 250 } }, 
            qrCodeSuccessCallback
        ).catch(err => {
            console.error('Scanner error:', err);
            // Retry with just facingMode if specific environment camera not found
            html5QrCode.start(
                { facingMode: "environment" }, 
                { fps: 10, qrbox: { width: 250, height: 250 } }, 
                qrCodeSuccessCallback
            ).catch(err2 => {
                console.error('Scanner retry failed:', err2);
                showErrorModal('Camera Error', 'Unable to access camera. Please check permissions and try again.');
            });
        });
    }
    
function isEarlyEvaluationAvailable() {
    const now = new Date();
    const hours = now.getHours();
    const minutes = now.getMinutes();
    const currentTimeInHours = hours + (minutes / 60);
    // Available from 4:00 PM (16:00) onward
    return currentTimeInHours >= 16;
}

window.addEventListener('load', function() {
    const deviceId = getDeviceId();
    const selectedEvent = document.getElementById('eventSelector').value;
    
    // Check if device has completed evaluation for this event
    const completionKey = `eval_completed_${deviceId}_${selectedEvent}`;
    const evaluationCompleted = localStorage.getItem(completionKey) === 'true';
    
    if (evaluationCompleted) {
        document.getElementById('scannerSection').style.display = 'none';
        document.getElementById('completedMessage').style.display = 'block';
        return;
    }
    
    // Check if attendance is already completed (returning user)
fetch('check_qr_status.php?device_id=' + encodeURIComponent(deviceId) + '&event=' + encodeURIComponent(selectedEvent))
    .then(response => response.json())
    .then(statusData => {
        // Both done for THIS event
        if (statusData.attendance_completed && statusData.evaluation_completed) {
            localStorage.setItem(`eval_completed_${deviceId}_${selectedEvent}`, 'true');
            document.getElementById('scannerSection').style.display = 'none';
            document.getElementById('completedMessage').style.display = 'block';
            return;
        }

        if (statusData.attendance_completed && !statusData.evaluation_completed) {
            updateAttendanceSuccessSection(true);
            document.getElementById('scannerSection').style.display = 'none';
            document.getElementById('attendanceSuccessSection').style.display = 'block';
            return;
        }

        // No record for this event — fresh start
        document.getElementById('scannerSection').style.display = 'block';
        if (statusData.attendance_completed && isEarlyEvaluationAvailable()) {
            document.getElementById('earlyEvaluationBtn').style.display = 'block';
        }
    })
    .catch(err => {
        console.error('Status check error:', err);
        document.getElementById('scannerSection').style.display = 'block';
    });
});

    // Start QR scanner when user clicks the button
    function startQRScanner() {
        document.getElementById('reader').style.display = 'block';
        
        // Request camera permission
        navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
            .then(stream => {
                stream.getTracks().forEach(track => track.stop());
                startScanner();
            })
            .catch(err => {
                console.error('Camera permission denied:', err);
                showErrorModal('Camera Permission Required', 'Please refresh the page and allow camera access to use the QR scanner.');
                document.getElementById('reader').style.display = 'none';
            });
    }

    function updateAttendanceSuccessSection(isReturningUser) {
        if (isReturningUser) {
            // Returning user - already has attendance on record
            document.getElementById('successIcon').textContent = '🔄';
            document.getElementById('successTitle').textContent = 'Ready for Evaluation';
            document.getElementById('successMessage').textContent = 'Your attendance is already on record. Proceed to complete your evaluation.';
            document.getElementById('proceedEvalBtn').textContent = '📋 Continue to Evaluation';
            document.getElementById('scanAnotherBtn').style.display = 'none';
        } else {
            // First time - just submitted attendance
            document.getElementById('successIcon').textContent = '✅';
            document.getElementById('successTitle').textContent = 'Attendance Recorded!';
            document.getElementById('successMessage').textContent = 'You can now proceed to evaluation or scan a new code.';
            document.getElementById('proceedEvalBtn').textContent = '📋 Skip QR & Proceed to Evaluation';
            document.getElementById('scanAnotherBtn').style.display = 'block';
        }
    }

    function resetAllForms() {
        // Clear all form fields properly
        document.querySelectorAll('form').forEach(form => {
            // Clear text inputs, textareas, selects
            form.querySelectorAll('input:not([type="hidden"]):not([type="radio"]):not([type="checkbox"]), textarea, select').forEach(field => {
                if (field.tagName === 'SELECT') {
                    field.selectedIndex = 0;
                } else {
                    field.value = '';
                }
            });
            
            // Clear radio buttons
            form.querySelectorAll('input[type="radio"]').forEach(radio => {
                radio.checked = false;
            });
            
            // Clear checkboxes
            form.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = false;
            });
        });
    }

    function goBackToScanner() {
        // Hide all sections
        document.getElementById('registrationForm').style.display = 'none';
        document.getElementById('evaluationForm').style.display = 'none';
        document.getElementById('completedMessage').style.display = 'none';
        document.getElementById('attendanceSuccessSection').style.display = 'none';
        document.getElementById('scannerSection').style.display = 'block';
        
        // Hide QR reader
        document.getElementById('reader').style.display = 'none';
        
        // Clear stored attendance data
        localStorage.removeItem('lastAttendance');
        
        // Reset all forms
        resetAllForms();
        
        // Stop scanner if running
        try {
            html5QrCode.stop().catch(() => {});
        } catch(e) {}
    }

    function startNewEdition() {
        const deviceId = getDeviceId();
        const selectedEvent = document.getElementById('eventSelector').value;
        
        // Clear completion cache for this event only
        const completionKey = `eval_completed_${deviceId}_${selectedEvent}`;
        localStorage.removeItem(completionKey);
        
        // Clear attendance data
        localStorage.removeItem('lastAttendance');
        
        // Reset all forms
        resetAllForms();
        
        // Go back to scanner
        goBackToScanner();
    }

    // Attendance Form Submit
    document.getElementById('attendanceForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = this.querySelector('button[type="submit"]');
        const originalText = btn.textContent;
        btn.textContent = 'Processing...';
        btn.disabled = true;

        try {
            const response = await fetch(this.action, { method: 'POST', body: new FormData(this) });
            const result = await response.json();
            if (result.success) {
                // Store attendance data for manual evaluation
                const firstName = document.querySelector('input[name="first_name"]').value;
                const lastName = document.querySelector('input[name="last_name"]').value;
                const eventName = document.getElementById('finalEventName').value;
                const qrCode = document.getElementById('qrResult').value;
                
                localStorage.setItem('lastAttendance', JSON.stringify({
                    firstName: firstName,
                    lastName: lastName,
                    eventName: eventName,
                    qrCode: qrCode
                }));
                
                // Show attendance success section
                updateAttendanceSuccessSection(false);
                document.getElementById('registrationForm').style.display = 'none';
                document.getElementById('attendanceSuccessSection').style.display = 'block';
                
                // Early Evaluation button is always visible
                if (isEarlyEvaluationAvailable()) {
    document.getElementById('earlyEvaluationBtn').style.display = 'block';
}
            } else {
                showErrorModal('Registration Error', result.message || 'An error occurred while processing your attendance.');
            }
        } catch (error) {
            showErrorModal('Connection Error', 'Unable to process your attendance. Please check your internet connection and try again.');
        } finally {
            btn.textContent = originalText;
            btn.disabled = false;
        }
    });

    // Evaluation Form Submit
    document.getElementById('evaluationFormElement').addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = this.querySelector('button[type="submit"]');
        const originalText = btn.textContent;
        btn.textContent = 'Submitting...';
        btn.disabled = true;
        
        try {
            const response = await fetch(this.action, { method: 'POST', body: new FormData(this) });
            const responseText = await response.text();
            const result = JSON.parse(responseText);
            
            if (result.success) {
                // Cache the completion using device ID and event name
                const deviceId = getDeviceId();
                const eventName = document.getElementById('evaluationEventName').value;
                const completionKey = `eval_completed_${deviceId}_${eventName}`;
                localStorage.setItem(completionKey, 'true');
                
                // Clear attendance data
                localStorage.removeItem('lastAttendance');
                
                // Show completion message with theme.jpg background
                document.getElementById('evaluationForm').style.display = 'none';
                
                // Update completed message with background
                const completedDiv = document.getElementById('completedMessage');
                completedDiv.style.background = 'linear-gradient(rgba(6, 18, 36, 0.9), rgba(6, 18, 36, 0.95)), url("assets/theme.jpg")';
                completedDiv.style.backgroundSize = 'cover';
                completedDiv.style.backgroundPosition = 'center';
                completedDiv.style.borderRadius = '12px';
                completedDiv.style.display = 'block';
                
                // Scroll to top
                setTimeout(() => {
                    completedDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 100);
            } else {
                showErrorModal('Evaluation Error', result.message || 'An error occurred while processing your evaluation.');
            }
        } catch (error) {
            showErrorModal('Connection Error', 'Unable to process your evaluation. Please check your internet connection and try again.');
        } finally {
            btn.textContent = originalText;
            btn.disabled = false;
        }
    });

    // Modal Functions
    function showLockModal(title, message, icon = '🔒') {
        document.getElementById('lockModalIcon').textContent = icon;
        document.getElementById('lockModalTitle').textContent = title;
        document.getElementById('lockModalMessage').textContent = message;
        document.getElementById('lockModal').classList.add('active');
    }

    function closeModalDialog() {
        document.getElementById('lockModal').classList.remove('active');
        document.getElementById('lockModalTitle').style.color = '';
    }

    function showErrorModal(title, message) {
        document.getElementById('lockModalIcon').textContent = '❌';
        document.getElementById('lockModalTitle').textContent = title;
        document.getElementById('lockModalTitle').style.color = '#d32f2f';
        document.getElementById('lockModalMessage').textContent = message;
        document.getElementById('lockModal').classList.add('active');
    }

    function showValidationModal(title, message) {
        document.getElementById('lockModalIcon').textContent = '⚠️';
        document.getElementById('lockModalTitle').textContent = title;
        document.getElementById('lockModalTitle').style.color = '#f57c00';
        document.getElementById('lockModalMessage').textContent = message;
        document.getElementById('lockModal').classList.add('active');
    }

    function getDeviceId() {
        let deviceId = localStorage.getItem('device_id');
        if (!deviceId) {
            deviceId = 'device_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            localStorage.setItem('device_id', deviceId);
        }
        return deviceId;
    }

    // Early Evaluation - Direct from scanner (No attendance required)
function proceedToEvaluationManualDirect() {
    const selectedEvent = document.getElementById('eventSelector').value;
    const deviceId = getDeviceId();
    
    // Time gate: only available from 4:00 PM onward
    if (!isEarlyEvaluationAvailable()) {
        showValidationModal('Not Yet Available', 'Early Evaluation is only available from 4:00 PM onward.');
        return;
    }
    
    // Check if evaluation already completed for this event
    const completionKey = `eval_completed_${deviceId}_${selectedEvent}`;
    if (localStorage.getItem(completionKey) === 'true') {
        showValidationModal('Already Completed', 'You have already submitted an evaluation for this event.');
        return;
    }
        
        // Clear attendance data
        localStorage.removeItem('lastAttendance');
        
        // Hide all sections
        document.getElementById('scannerSection').style.display = 'none';
        document.getElementById('registrationForm').style.display = 'none';
        document.getElementById('attendanceSuccessSection').style.display = 'none';
        document.getElementById('completedMessage').style.display = 'none';
        
        // Show evaluation form
        document.getElementById('evaluationForm').style.display = 'block';
        
        // Fill in evaluation form with defaults
        document.getElementById('evaluationEventName').value = selectedEvent;
        const nameField = document.getElementById('evaluationAttendeeName');
nameField.value = '';
nameField.readOnly = false;
nameField.classList.remove('read-only-box');
nameField.placeholder = 'Enter your full name';
        document.getElementById('evaluationQrData').value = 'early_evaluation_' + Date.now();
        document.getElementById('evaluationAttendanceId').value = '';
        
        // Add device ID
        addDeviceIdToForm('evaluationFormElement', deviceId);
        
        // Stop scanner if running
        try {
            html5QrCode.stop().catch(() => {});
        } catch(e) {}
        
        // Scroll to top
        setTimeout(() => {
            document.getElementById('evaluationForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 100);
    }

    // Manual Evaluation - Skip QR scan
    function proceedToEvaluationManual() {
        const attendanceData = JSON.parse(localStorage.getItem('lastAttendance') || '{}');
        const eventName = attendanceData.eventName || document.getElementById('evaluationEventName').value;
        const deviceId = getDeviceId();
        
        // Check if evaluation already completed
        const completionKey = `eval_completed_${deviceId}_${eventName}`;
        if (localStorage.getItem(completionKey) === 'true') {
            showValidationModal('Already Completed', 'You have already submitted an evaluation for this event.');
            return;
        }
        
        const participantName = `${attendanceData.firstName || ''} ${attendanceData.lastName || ''}`.trim();
        const qrCode = attendanceData.qrCode || 'manual_' + Date.now();
        
        if (!participantName) {
            showValidationModal('Missing Information', 'Please complete your attendance registration first.');
            return;
        }
        
        // Hide all sections
        document.getElementById('attendanceSuccessSection').style.display = 'none';
        document.getElementById('registrationForm').style.display = 'none';
        document.getElementById('scannerSection').style.display = 'none';
        document.getElementById('completedMessage').style.display = 'none';
        
        // Show evaluation form
        document.getElementById('evaluationForm').style.display = 'block';
        
        // Fill in evaluation form
        document.getElementById('evaluationEventName').value = eventName;
      const nameField = document.getElementById('evaluationAttendeeName');
nameField.value = participantName;
nameField.readOnly = true;
nameField.classList.add('read-only-box');
nameField.title = 'Name carried over from attendance registration';
        document.getElementById('evaluationQrData').value = qrCode;
        document.getElementById('evaluationAttendanceId').value = attendanceData.attendanceId || '';
        
        // Add device ID
        addDeviceIdToForm('evaluationFormElement', deviceId);
        
        // Stop scanner if running
        try {
            html5QrCode.stop().catch(() => {});
        } catch(e) {}
        
        // Scroll to top
        setTimeout(() => {
            document.getElementById('evaluationForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 100);
    }

    // Handle event selection change
document.getElementById('eventSelector').addEventListener('change', function() {
    const deviceId = getDeviceId();
    const selectedEvent = this.value;

    // Reset all forms and UI state for the newly selected event
    resetAllForms();
    document.getElementById('registrationForm').style.display = 'none';
    document.getElementById('evaluationForm').style.display = 'none';
    document.getElementById('completedMessage').style.display = 'none';
    document.getElementById('attendanceSuccessSection').style.display = 'none';
    document.getElementById('reader').style.display = 'none';
    localStorage.removeItem('lastAttendance');

    try { html5QrCode.stop().catch(() => {}); } catch(e) {}

    // Always check server — don't rely on localStorage (breaks in Messenger)
    fetch('check_qr_status.php?device_id=' + encodeURIComponent(deviceId) + '&event=' + encodeURIComponent(selectedEvent))
        .then(response => response.json())
        .then(statusData => {
            if (statusData.attendance_completed && statusData.evaluation_completed) {
                // Already fully done for this event
                localStorage.setItem(`eval_completed_${deviceId}_${selectedEvent}`, 'true');
                document.getElementById('scannerSection').style.display = 'none';
                document.getElementById('completedMessage').style.display = 'block';

            } else if (statusData.attendance_completed && !statusData.evaluation_completed) {
                // Attended but not yet evaluated
                updateAttendanceSuccessSection(true);
                document.getElementById('scannerSection').style.display = 'none';
                document.getElementById('attendanceSuccessSection').style.display = 'block';

            } else {
                // Fresh start for this event — show scanner
                document.getElementById('scannerSection').style.display = 'block';
                document.getElementById('earlyEvaluationBtn').style.display =
                    (statusData.attendance_completed && isEarlyEvaluationAvailable()) ? 'block' : 'none';
            }
        })
        .catch(() => {
            // On network error, just show scanner safely
            document.getElementById('scannerSection').style.display = 'block';
        });
});

    // ── Input Validation ──────────────────────────────────────────

// Fields that must be text only (no digits)
const textOnlyFields = [
    'first_name', 'middle_name', 'last_name',
    'company', 'speaker1_name', 'speaker2_name'
];

// Fields that must be numbers only
const numberOnlyFields = ['age'];

function getOrCreateErrorMsg(input) {
    let msg = input.parentElement.querySelector('.field-error-msg');
    if (!msg) {
        msg = document.createElement('span');
        msg.className = 'field-error-msg';
        input.parentElement.appendChild(msg);
    }
    return msg;
}

function setFieldError(input, message) {
    input.classList.add('input-error');
    const msg = getOrCreateErrorMsg(input);
    msg.textContent = message;
    msg.classList.add('visible');
}

function clearFieldError(input) {
    input.classList.remove('input-error');
    const msg = getOrCreateErrorMsg(input);
    msg.classList.remove('visible');
}

// Attach live validation
document.addEventListener('DOMContentLoaded', () => {
    textOnlyFields.forEach(name => {
        document.querySelectorAll(`input[name="${name}"]`).forEach(input => {
            input.addEventListener('input', function () {
                // Strip digits as they type
                this.value = this.value.replace(/[0-9]/g, '');
                if (/\d/.test(this.value)) {
                    setFieldError(this, 'This field accepts letters only.');
                } else {
                    clearFieldError(this);
                }
            });
            input.addEventListener('blur', function () {
                if (/\d/.test(this.value)) {
                    setFieldError(this, 'This field accepts letters only.');
                } else {
                    clearFieldError(this);
                }
            });
        });
    });

    numberOnlyFields.forEach(name => {
        document.querySelectorAll(`input[name="${name}"]`).forEach(input => {
            input.addEventListener('input', function () {
                // Strip non-digits as they type
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value && (parseInt(this.value) < 1 || parseInt(this.value) > 120)) {
                    setFieldError(this, 'Please enter a valid age (1–120).');
                } else {
                    clearFieldError(this);
                }
            });
            input.addEventListener('blur', function () {
                if (this.value && (parseInt(this.value) < 1 || parseInt(this.value) > 120)) {
                    setFieldError(this, 'Please enter a valid age (1–120).');
                } else {
                    clearFieldError(this);
                }
            });
        });
    });

    // Address field — block numbers-only input (allow mixed like "123 Main St")
    // Email is handled natively by type="email"
});

// Block form submission if any validation errors exist
document.getElementById('attendanceForm').addEventListener('submit', function(e) {
    const errors = this.querySelectorAll('.input-error');
    if (errors.length > 0) {
        e.stopImmediatePropagation();
        e.preventDefault();
        showValidationModal('Please Fix Errors', 'Some fields have invalid input. Please correct them before submitting.');
        errors[0].focus();
        return false;
    }
}, true); // capture phase so it runs before the existing submit handler

</script>
</body>
</html>
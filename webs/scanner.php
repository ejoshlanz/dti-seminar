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
    <title>DTI QR Check-in</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: #0b1120;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 16px;
        }

        .card {
            background: #0f172a;
            border-radius: 24px;
            padding: 24px;
            width: 100%;
            max-width: 800px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
            border: 1px solid #1e293b;
        }

        h2 {
            color: #fff;
            font-size: clamp(20px, 5vw, 28px);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .subtitle {
            color: #94a3b8;
            font-size: clamp(12px, 4vw, 14px);
            margin-bottom: 16px;
        }

        #reader__status_span, #reader div[style*="padding: 10px"] {
            display: none !important;
        }

        #registrationForm, #evaluationForm { 
            display: none; 
        }
        
        #reader {
            width: 100%;
            border-radius: 16px;
            overflow: hidden;
            border: 2px solid #1e263d;
            background: #000;
            margin-top: 15px;
            aspect-ratio: 1/1;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }

        .event-select {
            width: 100%;
            background: #1e263d;
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 14px;
            color: white;
            font-size: 16px;
            margin-bottom: 20px;
            cursor: pointer;
            -webkit-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2216%22%20height%3D%2216%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%2394a3b8%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px;
        }

        .read-only-box {
            background: #1e263d;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 1px solid #334155;
            color: #fff;
            width: 100%;
            box-sizing: border-box;
            font-size: 14px;
        }

        .form-section {
            background: #1a1f2e;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .form-section h3 {
            color: #fff;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: clamp(16px, 4vw, 18px);
            border-bottom: 1px solid #334155;
            padding-bottom: 10px;
        }

        .field-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
            margin-bottom: 15px;
        }

        .field {
            margin-bottom: 15px;
        }

        .field label {
            display: block;
            margin-bottom: 6px;
            color: #94a3b8;
            font-size: 13px;
            font-weight: 500;
        }

        .field input, .field select, .field textarea {
            width: 100%;
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 10px;
            padding: 12px;
            color: white;
            font-size: 14px;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }

        .field input:focus, .field select:focus, .field textarea:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .field input[readonly] {
            background: #1a1f2e;
            cursor: not-allowed;
            opacity: 0.7;
        }

        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 12px;
            margin-top: 10px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            font-size: 14px;
        }

        .checkbox-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin: 0;
            accent-color: #3b82f6;
        }

        .btn-primary, .btn-evaluation {
            width: 100%;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 14px;
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 20px;
            -webkit-tap-highlight-color: transparent;
        }

        .btn-primary:hover, .btn-evaluation:hover {
            background: #2563eb;
        }

        .btn-evaluation {
            background: #10b981;
        }

        .btn-evaluation:hover {
            background: #059669;
        }

        .back-btn {
            background: transparent;
            color: #94a3b8;
            border: 1px solid #334155;
            border-radius: 14px;
            padding: 12px;
            font-size: 14px;
            cursor: pointer;
            margin-bottom: 20px;
            width: 100%;
            transition: all 0.2s;
        }

        .back-btn:hover {
            background: #1e263d;
            color: #fff;
        }

        .full-name-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
            gap: 8px;
        }

        .rating-section {
            text-align: center;
            margin: 20px 0;
        }

        .rating-stars {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            gap: 8px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .rating-stars input {
            display: none;
        }

        .rating-stars label {
            font-size: clamp(30px, 8vw, 50px);
            color: #475569;
            cursor: pointer;
            transition: color 0.2s;
        }

        .rating-stars label:hover,
        .rating-stars label:hover ~ label,
        .rating-stars input:checked ~ label {
            color: #fbbf24;
        }

        .rating-stars input:checked + label {
            color: #fbbf24;
        }

        .questions-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .question-item {
            background: #0f172a;
            padding: 16px;
            border-radius: 12px;
        }

        .question-item p {
            color: #fff;
            margin-bottom: 12px;
            font-size: 14px;
            font-weight: 500;
        }

        .rating-options {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .rating-option {
            flex: 1;
            min-width: 45px;
            text-align: center;
        }

        .rating-option input {
            display: none;
        }

        .rating-option label {
            display: block;
            background: #1e263d;
            color: #94a3b8;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            border: 1px solid #334155;
            transition: all 0.2s;
        }

        .rating-option input:checked + label {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .comment-box {
            width: 100%;
            min-height: 100px;
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 14px;
            color: white;
            font-size: 14px;
            resize: vertical;
            margin-top: 20px;
        }

        .qr-info {
            background: #1e263d;
            border-left: 4px solid #3b82f6;
            padding: 16px;
            border-radius: 12px;
            margin: 20px 0;
        }

        .qr-info p {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .qr-info .qr-code {
            font-family: monospace;
            font-size: 18px;
            color: #3b82f6;
            font-weight: 600;
            word-break: break-all;
        }

        .usage-counter {
            display: inline-block;
            background: #3b82f6;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        @media (max-width: 480px) {
            .card {
                padding: 16px;
            }
            
            .full-name-row {
                grid-template-columns: 1fr;
            }
            
            .checkbox-group {
                grid-template-columns: 1fr 1fr;
            }
            
            .rating-options {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .loading {
            text-align: center;
            color: #94a3b8;
            padding: 20px;
        }

        .error-message {
            background: #ef4444;
            color: white;
            padding: 12px;
            border-radius: 8px;
            margin: 10px 0;
            font-size: 14px;
        }

        .success-message {
            background: #10b981;
            color: white;
            padding: 12px;
            border-radius: 8px;
            margin: 10px 0;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <main class="card scanner-container" id="scannerSection">
        <h2>📱 AI-Scan the QR</h2>
        <p class="subtitle">1. Select the seminar you are attending:</p>
        
        <select id="eventSelector" class="event-select">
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

        <p class="subtitle">2. Position the QR code inside the frame:</p>
        
        <div id="reader"></div>

        <div style="margin-top: 20px; text-align: center;">
            <p style="color: #94a3b8; font-size: 14px;">📸 Scanning with back camera...</p>
            <p style="color: #94a3b8; font-size: 12px; margin-top: 8px;">Each QR can be used by up to 10 attendees</p>
        </div>
    </main>

    <main class="card" id="registrationForm">
        <h2>✅ Confirm Attendance</h2>
        <p class="subtitle">Please verify and complete your details below:</p>

        <div id="qrInfo" class="qr-info">
            <p>🔑 QR Code:</p>
            <div class="qr-code" id="displayQrCode"></div>
            <div id="usageCounter" class="usage-counter">Used: 0/10 times</div>
        </div>

        <form action="process_attendance.php" method="POST">
            <!-- Basic Information -->
            <div class="form-section">
                <h3>Event & Time</h3>
                <div class="field">
                    <label>Selected Seminar</label>
                    <input type="text" id="finalEventName" name="event_name" readonly class="read-only-box">
                </div>

                <div class="field">
                    <label>Time-In</label>
                    <input type="text" id="displayTime" name="time_in" readonly class="read-only-box">
                </div>
            </div>

            <!-- Personal Information -->
            <div class="form-section">
                <h3>Personal Information</h3>
                
                <div class="field">
                    <label>Full Name (Title, First, Middle, Last, Suffix)</label>
                    <div class="full-name-row">
                        <input type="text" name="title" placeholder="Title" list="titles">
                        <datalist id="titles">
                            <option value="Mr.">
                            <option value="Ms.">
                            <option value="Mrs.">
                            <option value="Dr.">
                            <option value="Engr.">
                            <option value="Prof.">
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
                        <input type="number" name="age" placeholder="Enter age" min="0" max="150" required list="common-ages">
                        <datalist id="common-ages">
                            <option value="18">
                            <option value="25">
                            <option value="30">
                            <option value="35">
                            <option value="40">
                            <option value="45">
                            <option value="50">
                        </datalist>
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
            </div>

            <!-- Contact Information -->
            <div class="form-section">
                <h3>Contact Information</h3>
                
                <div class="field">
                    <label>Company/Office</label>
                    <input type="text" name="company" placeholder="Enter company or office name">
                </div>

                <div class="field">
                    <label>Address</label>
                    <input type="text" name="address" placeholder="Complete address" required>
                </div>

                <div class="field">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="email@example.com" required>
                </div>
            </div>

            <!-- Social Classification -->
            <div class="form-section">
                <h3>Social Classification (Check all that apply)</h3>
                <div class="checkbox-group">
                    <div class="checkbox-item">
                        <input type="checkbox" name="classification[]" value="None">
                        <label>None</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="classification[]" value="Abled">
                        <label>Abled</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="classification[]" value="PWD">
                        <label>PWD</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="classification[]" value="4PS">
                        <label>4PS</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="classification[]" value="Youth">
                        <label>Youth</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="classification[]" value="Senior Citizen">
                        <label>Senior Citizen</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="classification[]" value="Indigenous Person (IP)">
                        <label>Indigenous Person (IP)</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="classification[]" value="OFW">
                        <label>OFW</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="classification[]" value="Others">
                        <label>Others</label>
                    </div>
                </div>
                <div class="field" style="margin-top: 15px;">
                    <input type="text" name="other_classification" placeholder="If others, please specify">
                </div>
            </div>

            <input type="hidden" id="qrResult" name="qr_code_data">
            <input type="hidden" id="usageCount" name="usage_count" value="0">

            <button type="button" class="back-btn" onclick="goBackToScanner()">
                ← Back to Scanner
            </button>

            <button type="submit" class="btn-primary">
                Confirm & Submit Attendance
            </button>
        </form>
    </main>

    <main class="card" id="evaluationForm">
        <h2>📝 Event Evaluation</h2>
        <p class="subtitle">Please rate the seminar you attended</p>

        <div id="evaluationQrInfo" class="qr-info">
            <p>🔑 QR Code:</p>
            <div class="qr-code" id="evaluationQrCode"></div>
        </div>

        <form action="process_evaluation.php" method="POST">
            <div class="form-section">
                <h3>Overall Rating</h3>
                <div class="rating-section">
                    <p style="color: #94a3b8; margin-bottom: 10px;">How would you rate this event?</p>
                    <div class="rating-stars">
                        <input type="radio" name="overall_rating" value="5" id="star5" required>
                        <label for="star5">★</label>
                        <input type="radio" name="overall_rating" value="4" id="star4">
                        <label for="star4">★</label>
                        <input type="radio" name="overall_rating" value="3" id="star3">
                        <label for="star3">★</label>
                        <input type="radio" name="overall_rating" value="2" id="star2">
                        <label for="star2">★</label>
                        <input type="radio" name="overall_rating" value="1" id="star1">
                        <label for="star1">★</label>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Specific Ratings</h3>
                <div class="questions-container">
                    <div class="question-item">
                        <p>1. Content and relevance of the seminar</p>
                        <div class="rating-options">
                            <div class="rating-option">
                                <input type="radio" name="content_rating" value="1" id="content1" required>
                                <label for="content1">1</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="content_rating" value="2" id="content2">
                                <label for="content2">2</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="content_rating" value="3" id="content3">
                                <label for="content3">3</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="content_rating" value="4" id="content4">
                                <label for="content4">4</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="content_rating" value="5" id="content5">
                                <label for="content5">5</label>
                            </div>
                        </div>
                    </div>

                    <div class="question-item">
                        <p>2. Speaker's presentation and delivery</p>
                        <div class="rating-options">
                            <div class="rating-option">
                                <input type="radio" name="speaker_rating" value="1" id="speaker1" required>
                                <label for="speaker1">1</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="speaker_rating" value="2" id="speaker2">
                                <label for="speaker2">2</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="speaker_rating" value="3" id="speaker3">
                                <label for="speaker3">3</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="speaker_rating" value="4" id="speaker4">
                                <label for="speaker4">4</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="speaker_rating" value="5" id="speaker5">
                                <label for="speaker5">5</label>
                            </div>
                        </div>
                    </div>

                    <div class="question-item">
                        <p>3. Venue and facilities</p>
                        <div class="rating-options">
                            <div class="rating-option">
                                <input type="radio" name="venue_rating" value="1" id="venue1" required>
                                <label for="venue1">1</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="venue_rating" value="2" id="venue2">
                                <label for="venue2">2</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="venue_rating" value="3" id="venue3">
                                <label for="venue3">3</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="venue_rating" value="4" id="venue4">
                                <label for="venue4">4</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="venue_rating" value="5" id="venue5">
                                <label for="venue5">5</label>
                            </div>
                        </div>
                    </div>

                    <div class="question-item">
                        <p>4. Time management and organization</p>
                        <div class="rating-options">
                            <div class="rating-option">
                                <input type="radio" name="organization_rating" value="1" id="org1" required>
                                <label for="org1">1</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="organization_rating" value="2" id="org2">
                                <label for="org2">2</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="organization_rating" value="3" id="org3">
                                <label for="org3">3</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="organization_rating" value="4" id="org4">
                                <label for="org4">4</label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" name="organization_rating" value="5" id="org5">
                                <label for="org5">5</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Comments & Suggestions</h3>
                <textarea class="comment-box" name="comments" placeholder="Please share your feedback, suggestions, or comments about the seminar..."></textarea>
            </div>

            <input type="hidden" name="qr_code_data" id="evaluationQrData">
            <input type="hidden" name="event_name" id="evaluationEventName">
            <input type="hidden" name="attendee_name" id="evaluationAttendeeName">

            <button type="button" class="back-btn" onclick="goBackToScanner()">
                ← Back to Scanner
            </button>

            <button type="submit" class="btn-evaluation">
                Submit Evaluation
            </button>
        </form>
    </main>

    <script>
        const html5QrCode = new Html5Qrcode("reader");
        let currentQrData = null;
        let currentUsageCount = 0;
        const MAX_USAGE = 10;

        // Function to check QR usage count
        async function checkQRUsage(qrData) {
            try {
                const response = await fetch(`check_qr_usage.php?qr=${encodeURIComponent(qrData)}`);
                const data = await response.json();
                return data;
            } catch (error) {
                console.error('Error checking QR usage:', error);
                return { count: 0, hasAttended: false, hasEvaluated: false };
            }
        }

        // Function to check if user has already attended
        async function hasUserAttended(qrData, userId) {
            try {
                const response = await fetch(`check_attendance.php?qr=${encodeURIComponent(qrData)}&user=${encodeURIComponent(userId)}`);
                const data = await response.json();
                return data.attended;
            } catch (error) {
                console.error('Error checking attendance:', error);
                return false;
            }
        }

        const qrCodeSuccessCallback = async (decodedText, decodedResult) => {
            const selectedEvent = document.getElementById('eventSelector').value;
            const selectedOption = document.querySelector('#eventSelector option:checked');
            const eventId = selectedOption ? selectedOption.getAttribute('data-id') : '';

            // Check QR usage
            const usageData = await checkQRUsage(decodedText);
            
            if (usageData.count >= MAX_USAGE) {
                alert(`This QR code has reached its maximum usage limit of ${MAX_USAGE} attendees.`);
                return;
            }

            html5QrCode.stop().then((ignore) => {
                currentQrData = decodedText;
                currentUsageCount = usageData.count;
                
                // Check if this specific user has already attended (you'd need to implement user identification)
                // For now, we'll just show the attendance form
                
                document.getElementById('scannerSection').style.display = 'none';
                document.getElementById('registrationForm').style.display = 'block';
                document.getElementById('evaluationForm').style.display = 'none';

                // Update form fields
                document.getElementById('finalEventName').value = selectedEvent;
                document.getElementById('qrResult').value = decodedText;
                document.getElementById('displayQrCode').textContent = decodedText;
                document.getElementById('usageCount').value = usageData.count;
                
                // Update usage counter
                const remaining = MAX_USAGE - usageData.count;
                document.getElementById('usageCounter').textContent = `Used: ${usageData.count}/${MAX_USAGE} times (${remaining} remaining)`;
                
                const now = new Date();
                const formattedTime = now.toLocaleString('en-US', { 
                    year: 'numeric', 
                    month: '2-digit', 
                    day: '2-digit', 
                    hour: '2-digit', 
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true 
                });
                document.getElementById('displayTime').value = formattedTime;
            }).catch((err) => {
                console.error(err);
            });
        };

        const config = { fps: 10, qrbox: { width: 250, height: 250 } };

        // Start scanner
        function startScanner() {
            html5QrCode.start(
                { facingMode: "environment" }, 
                config, 
                qrCodeSuccessCallback
            ).catch((err) => {
                alert("Camera access error. Please ensure you are on HTTPS and have granted camera permissions.");
            });
        }

        startScanner();

        function goBackToScanner() {
            document.getElementById('registrationForm').style.display = 'none';
            document.getElementById('evaluationForm').style.display = 'none';
            document.getElementById('scannerSection').style.display = 'block';
            
            // Clear forms
            document.querySelectorAll('#registrationForm form input, #registrationForm form select').forEach(field => {
                if (field.type !== 'hidden' && field.type !== 'button') {
                    field.value = '';
                }
            });
            
            startScanner();
        }

        // Handle form submission for attendance
        document.querySelector('#registrationForm form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Check if max usage reached
            if (currentUsageCount >= MAX_USAGE) {
                alert(`This QR code has reached its maximum usage limit of ${MAX_USAGE} attendees.`);
                return;
            }
            
            // Submit form
            const formData = new FormData(this);
            
            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.text();
                
                if (response.ok) {
                    // Show success message and then scanner
                    alert('Attendance recorded successfully!');
                    
                    // Check if this QR has been evaluated before showing evaluation
                    const usageData = await checkQRUsage(currentQrData);
                    
                    if (usageData.hasAttended && !usageData.hasEvaluated) {
                        // Show evaluation form after attendance
                        document.getElementById('registrationForm').style.display = 'none';
                        document.getElementById('evaluationForm').style.display = 'block';
                        
                        // Set evaluation form data
                        document.getElementById('evaluationQrData').value = currentQrData;
                        document.getElementById('evaluationQrCode').textContent = currentQrData;
                        document.getElementById('evaluationEventName').value = document.getElementById('finalEventName').value;
                        
                        // Get attendee name from form
                        const firstName = formData.get('first_name');
                        const lastName = formData.get('last_name');
                        document.getElementById('evaluationAttendeeName').value = `${firstName} ${lastName}`;
                    } else {
                        goBackToScanner();
                    }
                } else {
                    alert('Error recording attendance. Please try again.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error submitting form. Please check your connection.');
            }
        });

        // Handle evaluation form submission
        document.querySelector('#evaluationForm form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    body: formData
                });
                
                if (response.ok) {
                    alert('Thank you for your feedback!');
                    goBackToScanner();
                } else {
                    alert('Error submitting evaluation. Please try again.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error submitting form. Please check your connection.');
            }
        });

        // Handle scanner errors
        window.addEventListener('load', function() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                alert('Your browser does not support camera access. Please use a modern browser with HTTPS.');
            }
        });
    </script>
</body>
</html>
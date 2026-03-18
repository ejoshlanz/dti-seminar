<?php
 require_once 'db_con.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>DTI Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="styles.css" />
  <link rel="stylesheet" href="admin.css" />
</head>
<body class="admin-body">
  <header class="admin-header">
    <div class="admin-header-inner">
      <p class="dti-kicker">DTI Seminar & Workshop</p>
      <h1>Admin Dashboard</h1>
      <p class="dti-subtitle">Judge & Event Management</p>
    </div>
  </header>

  <main class="admin-main">
    <section id="adminLoginSection" class="admin-card admin-login">
      <h2>Sign in</h2>
      <form id="adminLogin" class="form">
        <div class="field">
          <label for="adminEmail">Email</label>
          <input id="adminEmail" type="email" required placeholder="admin@example.com" />
        </div>
        <div class="field">
          <label for="adminPassword">Password</label>
          <input id="adminPassword" type="password" required placeholder="••••••••" />
        </div>
        <p id="loginError" class="admin-error hidden"></p>
        <button type="submit" class="btn-primary">Sign in</button>
      </form>
    </section>

    <section id="adminPanel" class="admin-panel hidden">
      <div class="admin-toolbar">
        <button id="refreshData" class="btn-secondary">Refresh</button>
        <button id="adminLogout" class="btn-ghost">Sign out</button>
      </div>

      <div class="admin-tabs">
        <button class="admin-tab active" data-tab="events">Events</button>
        <button class="admin-tab" data-tab="judges">Judges</button>
        <button class="admin-tab" data-tab="attendance">Attendance</button>
        <button class="admin-tab" data-tab="evaluations">Evaluations</button>
      </div>

      <section id="tabEvents" class="admin-tab-content active">
        <div class="admin-section-header">
          <div>
            <h2>Events</h2>
            <p class="admin-desc">Manage judging sessions.</p>
          </div>
          <div class="admin-actions">
            <button id="btnAddEvent" class="btn-primary">+ New Event</button>
          </div>
        </div>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th>Location</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="eventList"></tbody>
          </table>
        </div>
      </section>

      <section id="tabJudges" class="admin-tab-content">
        <div class="admin-section-header">
          <div>
            <h2>Judges</h2>
            <p class="admin-desc">Manage judge directory.</p>
          </div>
          <div class="admin-actions">
            <button id="btnAddJudge" class="btn-primary">+ Add Judge</button>
          </div>
        </div>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Specialization</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="judgeList"></tbody>
          </table>
        </div>
      </section>

      <section id="tabAttendance" class="admin-tab-content">
        <div class="admin-section-header">
            <h2>Attendance Logs</h2>
        </div>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Judge</th>
                <th>Event</th>
                <th>Time In</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="attendanceList"></tbody>
          </table>
        </div>
      </section>

      <section id="tabEvaluations" class="admin-tab-content">
        <div class="admin-section-header">
            <h2>Evaluations</h2>
        </div>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Judge</th>
                <th>Category</th>
                <th>Rating</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="evaluationList"></tbody>
          </table>
        </div>
      </section>
    </section>
  </main>

  <div id="eventModal" class="modal hidden">
    <div class="modal-content admin-card">
      <h3 id="eventModalTitle">Event Details</h3>
      <form id="eventForm" class="form">
        <input type="hidden" id="event_db_id" />
        <div class="field">
          <label>Event Name</label>
          <input type="text" id="event_name" required />
        </div>
        <div class="field">
          <label>Date</label>
          <input type="date" id="event_date" required />
        </div>
        <div class="field">
          <label>Location</label>
          <input type="text" id="event_location" required />
        </div>
        <div class="modal-buttons">
          <button type="button" class="btn-close-modal btn-ghost">Cancel</button>
          <button type="submit" class="btn-primary">Save Event</button>
        </div>
      </form>
    </div>
  </div>

  <div id="judgeModal" class="modal hidden">
    <div class="modal-content admin-card">
      <h3 id="judgeModalTitle">Judge Profile</h3>
      <form id="judgeForm" class="form">
        <input type="hidden" id="judge_db_id" />
        <div class="field">
          <label>Judge ID Code</label>
          <input type="text" id="judge_id_code" required />
        </div>
        <div class="field">
          <label>Full Name</label>
          <input type="text" id="judge_name" required />
        </div>
        <div class="field">
          <label>Specialization</label>
          <input type="text" id="judge_specialization" required />
        </div>
        <div class="field">
          <label>Email</label>
          <input type="email" id="judge_email" required />
        </div>
        <div class="modal-buttons">
          <button type="button" class="btn-close-modal btn-ghost">Cancel</button>
          <button type="submit" class="btn-primary">Save Judge</button>
        </div>
      </form>
    </div>
  </div>

  <div id="viewModal" class="modal hidden">
    <div class="modal-content admin-card">
      <h3 id="viewModalTitle">Full Information</h3>
      <div id="viewModalBody" style="margin: 20px 0; line-height: 1.6;"></div>
      <div class="modal-buttons">
        <button type="button" class="btn-close-modal btn-primary">Close</button>
      </div>
    </div>
  </div>

  <footer class="footer">
    <small>&copy; 2026 DTI Seminar. Admin access only.</small>
  </footer>

  <script src="admin.js"></script>
</body>
</html>
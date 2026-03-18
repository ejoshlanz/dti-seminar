const API_BASE = "";

let attendanceData = [];
let evaluationData = [];

function setYear() {
  const el = document.getElementById("year");
  if (el) el.textContent = String(new Date().getFullYear());
}

function isLoggedIn() {
  return localStorage.getItem("adminLoggedIn") === "1";
}

function showLogin() {
  document.getElementById("adminLoginSection")?.classList.remove("hidden");
  document.getElementById("adminPanel")?.classList.add("hidden");
}

function showPanel() {
  document.getElementById("adminLoginSection")?.classList.add("hidden");
  document.getElementById("adminPanel")?.classList.remove("hidden");
  loadData();
}

async function fetchAttendance() {
  try {
    const res = await fetch(`${API_BASE}/api/attendance`);
    if (!res.ok) return [];
    const data = await res.json();
    return Array.isArray(data) ? data : Array.isArray(data?.data) ? data.data : data?.records || [];
  } catch (_) {}
  return [];
}

async function fetchEvaluations() {
  try {
    const res = await fetch(`${API_BASE}/api/evaluations`);
    if (!res.ok) return [];
    const data = await res.json();
    return Array.isArray(data) ? data : Array.isArray(data?.data) ? data.data : data?.records || [];
  } catch (_) {}
  return [];
}

async function loadData() {
  attendanceData = await fetchAttendance();
  evaluationData = await fetchEvaluations();

  renderAttendance(attendanceData);
  renderEvaluations(evaluationData);
}

function renderAttendance(data, filter = "") {
  const tbody = document.getElementById("attendanceList");
  const countEl = document.getElementById("attendanceCount");
  if (!tbody || !countEl) return;

  const q = filter.toLowerCase().trim();
  const rows = data.filter(
    (r) =>
      !q ||
      String(r.studentId || r.id || "").toLowerCase().includes(q) ||
      String(r.name || r.fullName || "").toLowerCase().includes(q)
  );

  if (rows.length === 0) {
    tbody.innerHTML = '<tr class="admin-empty"><td colspan="5">No attendance records.</td></tr>';
  } else {
    tbody.innerHTML = rows
      .map(
        (r, i) => `
      <tr>
        <td>${i + 1}</td>
        <td>${escapeHtml(r.studentId || r.id || "—")}</td>
        <td>${escapeHtml(r.name || r.fullName || "—")}</td>
        <td>${formatTime(r.timeIn || r.time_in || r.createdAt || r.created_at)}</td>
        <td>${escapeHtml(r.course || r.courseSection || "—")}</td>
      </tr>`
      )
      .join("");
  }
  countEl.textContent = `${rows.length} record${rows.length !== 1 ? "s" : ""}`;
}

function renderEvaluations(data, filter = "") {
  const tbody = document.getElementById("evaluationList");
  const countEl = document.getElementById("evaluationCount");
  if (!tbody || !countEl) return;

  const q = filter.toLowerCase().trim();
  const rows = data.filter(
    (r) =>
      !q ||
      String(r.studentId || r.id || "").toLowerCase().includes(q) ||
      String(r.course || "").toLowerCase().includes(q) ||
      String(r.comments || "").toLowerCase().includes(q)
  );

  if (rows.length === 0) {
    tbody.innerHTML = '<tr class="admin-empty"><td colspan="6">No evaluations yet.</td></tr>';
  } else {
    tbody.innerHTML = rows
      .map(
        (r, i) => `
      <tr>
        <td>${i + 1}</td>
        <td>${escapeHtml(r.studentId || r.id || "—")}</td>
        <td>${escapeHtml(r.course || "—")}</td>
        <td>${escapeHtml(r.rating || r.contentRating || "—")}</td>
        <td>${escapeHtml(r.instructor || "—")}</td>
        <td class="admin-cell-comment">${escapeHtml((r.comments || "").slice(0, 80))}${(r.comments || "").length > 80 ? "…" : ""}</td>
      </tr>`
      )
      .join("");
  }
  countEl.textContent = `${rows.length} record${rows.length !== 1 ? "s" : ""}`;
}

function escapeHtml(s) {
  if (s == null) return "—";
  const div = document.createElement("div");
  div.textContent = String(s);
  return div.innerHTML;
}

function formatTime(val) {
  if (!val) return "—";
  try {
    const d = new Date(val);
    return isNaN(d) ? String(val) : d.toLocaleString();
  } catch {
    return String(val);
  }
}

function getVal(r, key) {
  const aliases = { name: ["name", "fullName"], timeIn: ["timeIn", "time_in", "createdAt", "created_at"], course: ["course", "courseSection"], rating: ["rating", "contentRating"] };
  const keys = [key, ...(aliases[key] || [])];
  for (const k of keys) if (r[k] != null) return r[k];
  return "";
}

function exportCSV(data, cols) {
  if (!data.length) return;
  const header = cols.join(",");
  const rows = data.map((r) => cols.map((c) => `"${String(getVal(r, c)).replace(/"/g, '""')}"`).join(","));
  const csv = [header, ...rows].join("\n");
  const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
  const a = document.createElement("a");
  a.href = URL.createObjectURL(blob);
  a.download = `export-${Date.now()}.csv`;
  a.click();
  URL.revokeObjectURL(a.href);
}

function setupTabs() {
  document.querySelectorAll(".admin-tab").forEach((tab) => {
    tab.addEventListener("click", () => {
      document.querySelectorAll(".admin-tab").forEach((t) => t.classList.remove("active"));
      document.querySelectorAll(".admin-tab-content").forEach((c) => c.classList.remove("active"));
      tab.classList.add("active");
      const id = "tab" + tab.dataset.tab.charAt(0).toUpperCase() + tab.dataset.tab.slice(1);
      document.getElementById(id)?.classList.add("active");
    });
  });
}

function setupSearch() {
  const searchAtt = document.getElementById("searchAttendance");
  const searchEval = document.getElementById("searchEvaluations");
  if (searchAtt) searchAtt.addEventListener("input", () => renderAttendance(attendanceData, searchAtt.value));
  if (searchEval) searchEval.addEventListener("input", () => renderEvaluations(evaluationData, searchEval.value));
}

function setupExport() {
  document.getElementById("exportAttendance")?.addEventListener("click", () => {
    const q = document.getElementById("searchAttendance")?.value || "";
    const filtered = attendanceData.filter((r) => {
      const s = (r.studentId || r.id || "") + (r.name || r.fullName || "");
      return !q || s.toLowerCase().includes(q.toLowerCase());
    });
    exportCSV(filtered, ["studentId", "name", "timeIn", "course"]);
  });

  document.getElementById("exportEvaluations")?.addEventListener("click", () => {
    const q = document.getElementById("searchEvaluations")?.value || "";
    const filtered = evaluationData.filter((r) => {
      const s = (r.studentId || r.id || "") + (r.course || "") + (r.comments || "");
      return !q || s.toLowerCase().includes(q.toLowerCase());
    });
    exportCSV(filtered, ["studentId", "course", "rating", "instructor", "comments"]);
  });
}

document.addEventListener("DOMContentLoaded", () => {
  setYear();

  if (isLoggedIn()) {
    showPanel();
  } else {
    showLogin();
  }

  document.getElementById("adminLogin")?.addEventListener("submit", (e) => {
    e.preventDefault();
    const email = document.getElementById("adminEmail")?.value?.trim();
    const pwd = document.getElementById("adminPassword")?.value;
    const err = document.getElementById("loginError");
    if (!email || !pwd) return;
    err.classList.add("hidden");
    err.textContent = "";

    if (pwd.length >= 4) {
      localStorage.setItem("adminLoggedIn", "1");
      showPanel();
      return;
    }
    err.textContent = "Invalid credentials. Try again.";
    err.classList.remove("hidden");
  });

  document.getElementById("adminLogout")?.addEventListener("click", () => {
    localStorage.removeItem("adminLoggedIn");
    showLogin();
  });

  document.getElementById("refreshData")?.addEventListener("click", () => loadData());

  setupTabs();
  setupSearch();
  setupExport();
});

document.addEventListener('DOMContentLoaded', () => {
    let events = [
        { id: 1, name: 'Startup Pitch 2024', date: '2024-05-20', location: 'Hall A' },
        { id: 2, name: 'Innovation Awards', date: '2024-06-15', location: 'Virtual' }
    ];
    let judges = [
        { id: 1, code: 'J-001', name: 'John Doe', spec: 'UI/UX', email: 'john@example.com' }
    ];

    const loginSection = document.getElementById('adminLoginSection');
    const adminPanel = document.getElementById('adminPanel');
    const loginForm = document.getElementById('adminLogin');

    loginForm.addEventListener('submit', (e) => {
        e.preventDefault();
        loginSection.classList.add('hidden');
        adminPanel.classList.remove('hidden');
        renderAll();
    });

    const tabs = document.querySelectorAll('.admin-tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.admin-tab-content').forEach(c => c.classList.remove('active'));
            tab.classList.add('active');
            document.getElementById('tab' + tab.dataset.tab.charAt(0).toUpperCase() + tab.dataset.tab.slice(1)).classList.add('active');
        });
    });

    function renderAll() {
        renderEvents();
        renderJudges();
    }

    function renderEvents() {
        const list = document.getElementById('eventList');
        list.innerHTML = events.map(ev => `
            <tr>
                <td>${ev.name}</td>
                <td>${ev.date}</td>
                <td>${ev.location}</td>
                <td>
                    <button class="btn-ghost btn-sm" onclick="viewItem('event', ${ev.id})">View</button>
                    <button class="btn-ghost btn-sm" onclick="editItem('event', ${ev.id})">Edit</button>
                    <button class="btn-ghost btn-sm" onclick="deleteItem('event', ${ev.id})">Delete</button>
                </td>
            </tr>
        `).join('');
    }

    function renderJudges() {
        const list = document.getElementById('judgeList');
        list.innerHTML = judges.map(j => `
            <tr>
                <td>${j.code}</td>
                <td>${j.name}</td>
                <td>${j.spec}</td>
                <td>
                    <button class="btn-ghost btn-sm" onclick="viewItem('judge', ${j.id})">View</button>
                    <button class="btn-ghost btn-sm" onclick="editItem('judge', ${j.id})">Edit</button>
                    <button class="btn-ghost btn-sm" onclick="deleteItem('judge', ${j.id})">Delete</button>
                </td>
            </tr>
        `).join('');
    }

    document.getElementById('btnAddEvent').onclick = () => {
        document.getElementById('eventForm').reset();
        document.getElementById('event_db_id').value = '';
        document.getElementById('eventModal').classList.remove('hidden');
    };

    document.getElementById('btnAddJudge').onclick = () => {
        document.getElementById('judgeForm').reset();
        document.getElementById('judge_db_id').value = '';
        document.getElementById('judgeModal').classList.remove('hidden');
    };

    document.querySelectorAll('.btn-close-modal').forEach(btn => {
        btn.onclick = () => {
            document.querySelectorAll('.modal').forEach(m => m.classList.add('hidden'));
        };
    });

    document.getElementById('eventForm').onsubmit = (e) => {
        e.preventDefault();
        const id = document.getElementById('event_db_id').value;
        const data = {
            id: id ? parseInt(id) : Date.now(),
            name: document.getElementById('event_name').value,
            date: document.getElementById('event_date').value,
            location: document.getElementById('event_location').value
        };
        if (id) {
            events = events.map(ev => ev.id == id ? data : ev);
        } else {
            events.push(data);
        }
        document.getElementById('eventModal').classList.add('hidden');
        renderEvents();
    };

    document.getElementById('judgeForm').onsubmit = (e) => {
        e.preventDefault();
        const id = document.getElementById('judge_db_id').value;
        const data = {
            id: id ? parseInt(id) : Date.now(),
            code: document.getElementById('judge_id_code').value,
            name: document.getElementById('judge_name').value,
            spec: document.getElementById('judge_specialization').value,
            email: document.getElementById('judge_email').value
        };
        if (id) {
            judges = judges.map(j => j.id == id ? data : j);
        } else {
            judges.push(data);
        }
        document.getElementById('judgeModal').classList.add('hidden');
        renderJudges();
    };

    window.viewItem = (type, id) => {
        const item = type === 'event' ? events.find(e => e.id == id) : judges.find(j => j.id == id);
        const body = document.getElementById('viewModalBody');
        body.innerHTML = Object.entries(item).map(([k, v]) => `<p><strong>${k.toUpperCase()}:</strong> ${v}</p>`).join('');
        document.getElementById('viewModal').classList.remove('hidden');
    };

    window.editItem = (type, id) => {
        if (type === 'event') {
            const ev = events.find(e => e.id == id);
            document.getElementById('event_db_id').value = ev.id;
            document.getElementById('event_name').value = ev.name;
            document.getElementById('event_date').value = ev.date;
            document.getElementById('event_location').value = ev.location;
            document.getElementById('eventModal').classList.remove('hidden');
        } else {
            const j = judges.find(i => i.id == id);
            document.getElementById('judge_db_id').value = j.id;
            document.getElementById('judge_id_code').value = j.code;
            document.getElementById('judge_name').value = j.name;
            document.getElementById('judge_specialization').value = j.spec;
            document.getElementById('judge_email').value = j.email;
            document.getElementById('judgeModal').classList.remove('hidden');
        }
    };

    window.deleteItem = (type, id) => {
        if (confirm('Delete this record?')) {
            if (type === 'event') events = events.filter(e => e.id != id);
            else judges = judges.filter(j => j.id != id);
            renderAll();
        }
    };
});

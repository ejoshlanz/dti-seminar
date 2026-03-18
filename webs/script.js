function setupNavToggle() {
  const toggle = document.querySelector(".nav-toggle");
  const nav = document.querySelector(".nav");
  if (!toggle || !nav) return;

  toggle.addEventListener("click", () => {
    nav.classList.toggle("open");
  });

  nav.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      nav.classList.remove("open");
    });
  });
}

function getStudentIdFromUrl() {
  const params = new URLSearchParams(window.location.search);
  return params.get("studentId") || params.get("id") || "";
}

async function autoRecordAttendance(studentId) {
  const statusEl = document.getElementById("attendanceStatusText");
  if (!statusEl) return;

  if (!studentId) {
    statusEl.textContent =
      "QR code is missing your ID. Please contact the facilitator.";
    return;
  }

  statusEl.textContent = "Recording your attendance. Please wait...";

  try {
    const response = await fetch("/api/attendance", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({ studentId }),
    });

    if (!response.ok) {
      throw new Error("Request failed");
    }

    const data = await response.json().catch(() => ({}));
    const name = data.name || data.studentName || "";
    const message =
      data.message ||
      `Attendance recorded${name ? ` for ${name}` : ""}. Thank you for joining.`;

    statusEl.textContent = message;
  } catch (error) {
    statusEl.textContent =
      "Could not record attendance. Please contact the facilitator.";
  }
}

function setupEvaluationForm(studentId) {
  const form = document.getElementById("evaluationForm");
  const statusEl = document.getElementById("evaluationStatus");
  if (!form || !statusEl) return;
  if (!studentId) {
    statusEl.textContent =
      "QR code is missing your ID. Evaluation cannot be linked.";
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    statusEl.textContent = "";
    const formData = new FormData(form);
    const fields = [
      "contentRating",
      "speakerRating",
      "organizationRating",
      "recommendationRating",
    ];
    let hasError = false;

    fields.forEach((fieldName) => {
      const input = form.querySelector(`[name="${fieldName}"]`);
      const wrapper = input?.closest(".form-control");
      const errorMsg = wrapper?.querySelector(".error-msg");

      if (!input || !errorMsg) return;

      input.classList.remove("error");
      errorMsg.textContent = "";

      const value = String(formData.get(fieldName) || "").trim();

      if (!value) {
        input.classList.add("error");
        errorMsg.textContent = "This field is required.";
        hasError = true;
      }
    });

    if (hasError) {
      statusEl.textContent = "";
      return;
    }

    try {
      const payload = {
        studentId: studentId || null,
        contentRating: formData.get("contentRating"),
        speakerRating: formData.get("speakerRating"),
        organizationRating: formData.get("organizationRating"),
        recommendationRating: formData.get("recommendationRating"),
        comments: formData.get("comments") || "",
      };

      const response = await fetch("/api/evaluation", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify(payload),
      });

      if (!response.ok) {
        throw new Error("Request failed");
      }

      const data = await response.json().catch(() => ({}));
      statusEl.textContent =
        data.message || "Thank you for your feedback. Your evaluation is saved.";
      form.reset();
    } catch (error) {
      statusEl.textContent =
        "Could not submit evaluation. Please contact the facilitator.";
    }
  });
}

function setYear() {
  const yearEl = document.getElementById("year");
  if (yearEl) {
    yearEl.textContent = String(new Date().getFullYear());
  }
}

document.addEventListener("DOMContentLoaded", () => {
  setupNavToggle();
  const studentId = getStudentIdFromUrl();
  autoRecordAttendance(studentId);
  setupEvaluationForm(studentId);
  setYear();
});

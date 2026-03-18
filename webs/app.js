function getStudentIdFromUrl() {
  const params = new URLSearchParams(window.location.search);
  return params.get("studentId") || params.get("id") || "";
}

function setYear() {
  const yearEl = document.getElementById("year");
  if (yearEl) {
    yearEl.textContent = String(new Date().getFullYear());
  }
}

function setupEvaluationForm(studentId) {
  const form = document.getElementById("evaluationForm");
  const messageEl = document.getElementById("message");
  const subtitleEl = document.getElementById("modeSubtitle");

  if (!form || !messageEl || !subtitleEl) return;

  if (!studentId) {
    subtitleEl.textContent =
      "No student ID was detected in the QR code link. You can still submit feedback, but it will not be linked in the system.";
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    messageEl.classList.add("hidden");
    messageEl.textContent = "";

    const rating = document.getElementById("rating").value.trim();
    const course = document.getElementById("course").value.trim();
    const instructor = document.getElementById("instructor").value.trim();
    const comment = document.getElementById("comment").value.trim();

    if (!rating || !course || !instructor) {
      messageEl.textContent = "Please complete all required fields.";
      messageEl.classList.remove("hidden");
      return;
    }

    const payload = {
      studentId: studentId || null,
      rating,
      course,
      instructor,
      comment,
    };

    try {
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
      messageEl.textContent =
        data.message || "Thank you. Your evaluation has been submitted.";
      messageEl.classList.remove("hidden");
      form.reset();
    } catch (error) {
      messageEl.textContent =
        "We could not submit your evaluation. Please inform the facilitator.";
      messageEl.classList.remove("hidden");
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  const studentId = getStudentIdFromUrl();
  setYear();
  setupEvaluationForm(studentId);
});


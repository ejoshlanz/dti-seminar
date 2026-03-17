<script lang="ts">
	import { onMount } from 'svelte';
	import { page } from '$app/stores';

	let studentId = $state('');
	let attendanceStatus = $state('');
	let formMessage = $state('');
	let closedMessage = $state('');
	let isSubmitting = $state(false);
	let year = new Date().getFullYear();

	// View state: 'attendance' | 'evaluation' | 'success' | 'already-submitted' | 'evaluation-closed'
	let currentView = $state('attendance');

	let rating = $state('');
	let course = $state('');
	let instructor = $state('');
	let comment = $state('');
	let manualId = $state('');
	let deviceKey = '';
	let lockedStudentId = '';
	let selectedStudentForConfirmation: any = $state(null);

	let students: any[] = $state([]);
	let filteredStudents = $derived(
		students.filter(
			(s) =>
				s.name.toLowerCase().includes(manualId.toLowerCase()) ||
				s.studentId.toLowerCase().includes(manualId.toLowerCase())
		)
	);

	let currentStudentName = $derived(
		students.find((s) => s.studentId === studentId)?.name || 'Student'
	);

	onMount(async () => {
		// Device key handling
		deviceKey = localStorage.getItem('dti_device_key') || '';
		if (!deviceKey) {
			if (typeof crypto !== 'undefined' && crypto.randomUUID) {
				deviceKey = crypto.randomUUID();
			} else {
				deviceKey =
					Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
			}
			localStorage.setItem('dti_device_key', deviceKey);
		}

		// Check for locked device first
		lockedStudentId = localStorage.getItem('dti_locked_student_id') || '';

		// active session check
		const storedId = localStorage.getItem('dti_session_student_id');
		if (storedId) {
			studentId = storedId;
			// Check if already submitted before showing form
			try {
				const res = await fetch(`/api/evaluations/check?studentId=${studentId}`);
				if (res.ok) {
					const data = await res.json();
					if (data.submitted) {
						currentView = 'already-submitted';
						return;
					}
					if (data.isOpen === false) {
						currentView = 'evaluation-closed';
						closedMessage = data.message || 'Evaluation is currently closed.';
						return;
					}
					// If not submitted and open, show evaluation form
					currentView = 'evaluation';
					attendanceStatus = 'Welcome back. Please complete your evaluation.';
				} else {
					// Session invalid or error
					localStorage.removeItem('dti_session_student_id');
					studentId = '';
				}
			} catch (e) {
				localStorage.removeItem('dti_session_student_id');
				studentId = '';
			}
		}

		// If no active session but device is locked, try to restore session/check status for locked user
		if (!studentId && lockedStudentId) {
			await recordAttendanceById(lockedStudentId);
		}

		// Load students

		// Load students
		try {
			const res = await fetch('/api/students');
			if (res.ok) {
				const data = await res.json();
				if (Array.isArray(data)) students = data;
			}
		} catch (e) {
			console.error(e);
		}

		// Access search parameters
		const urlId = $page.url.searchParams.get('studentId') || $page.url.searchParams.get('id');

		if (urlId) {
			studentId = urlId;
			await recordAttendanceById(studentId);
		}
	});

	async function autoRecordAttendance(id: string) {
		attendanceStatus = 'Attendance recorded. Checking evaluation status...';

		localStorage.setItem('dti_session_student_id', id);

		// Pre-fill course
		const studentRec = students.find((s) => s.studentId === id);
		if (studentRec && studentRec.course) {
			course = studentRec.course;
		}

		// Check if already submitted or if evaluation is closed
		try {
			const res = await fetch(`/api/evaluations/check?studentId=${id}`);
			if (res.ok) {
				const data = await res.json();
				if (data.submitted) {
					currentView = 'already-submitted';
					return;
				}
				if (data.isOpen === false) {
					currentView = 'evaluation-closed';
					closedMessage = data.message || 'Evaluation is currently closed.';
					return;
				}
				// Valid evaluation state
				currentView = 'evaluation';
			} else {
				// Failed to verify (e.g. 404 student not found if check implements it)
				attendanceStatus = 'Could not verify student record.';
				localStorage.removeItem('dti_session_student_id');
				currentView = 'attendance';
			}
		} catch (e) {
			console.error(e);
			attendanceStatus = 'Error checking evaluation status.';
			localStorage.removeItem('dti_session_student_id');
			currentView = 'attendance';
		}
	}

	async function recordAttendanceById(id: string) {
		studentId = id;
		attendanceStatus = 'Recording attendance...';

		try {
			const response = await fetch('/api/attendance', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ studentId: id, deviceKey })
			});

			if (response.ok) {
				localStorage.setItem('dti_locked_student_id', id);
				lockedStudentId = id;
				autoRecordAttendance(id);
			} else {
				const err = await response.json();
				attendanceStatus = err.message || 'Could not verify student ID. Please try again.';
			}
		} catch (e) {
			attendanceStatus = 'Network error. Please try again.';
		}
	}

	function selectStudent(student: any) {
		if (!student) return;
		if (lockedStudentId && student.studentId !== lockedStudentId) {
			attendanceStatus = 'This device is locked to another student.';
			return;
		}
		manualId = student.name; // Fill input for better UX
		selectedStudentForConfirmation = student;
	}

	function confirmAttendance() {
		if (selectedStudentForConfirmation) {
			recordAttendanceById(selectedStudentForConfirmation.studentId);
			selectedStudentForConfirmation = null;
		}
	}

	function cancelConfirmation() {
		selectedStudentForConfirmation = null;
	}

	async function handleManualAttendance(e: Event) {
		e.preventDefault();
		if (!manualId) return;

		// If typed ID matches a student name exactly, or ID exactly
		const match = students.find((s) => s.studentId === manualId || s.name === manualId);

		if (lockedStudentId) {
			// If locked, ensure the input matches the locked ID/Name
			if (match && match.studentId !== lockedStudentId) {
				attendanceStatus = 'This device is locked to another student.';
				return;
			}
			if (!match && manualId !== lockedStudentId) {
				attendanceStatus = 'This device is locked to another student.';
				return;
			}
		}

		if (match) {
			selectedStudentForConfirmation = match;
		} else {
			// If no match found, create a temporary object for confirmation
			selectedStudentForConfirmation = {
				name: manualId,
				studentId: manualId,
				course: 'ID Entry'
			};
		}
	}

	async function handleSubmit(e: Event) {
		e.preventDefault();
		formMessage = '';
		isSubmitting = true;

		if (!rating || !course || !instructor) {
			formMessage = 'Please complete all required fields.';
			isSubmitting = false;
			return;
		}

		try {
			const data = {
				studentId,
				rating,
				course,
				instructor,
				comment
			};

			const res = await fetch('/api/evaluations', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify(data)
			});

			if (res.ok) {
				formMessage = 'Thank you! Your evaluation has been submitted.';
				currentView = 'success';
				localStorage.removeItem('dti_session_student_id'); // Clear session to prevent re-entry
			} else {
				const errorData = await res.json();
				formMessage = errorData.error || 'Failed to submit evaluation. Please try again.';
			}
		} catch (e) {
			formMessage = 'An error occurred. Please try again later.';
		} finally {
			isSubmitting = false;
		}
	}
</script>

<svelte:head>
	<title>DTI Attendance & Evaluation</title>
</svelte:head>

<header class="dti-header">
	<div class="dti-title">
		<p class="dti-kicker">Seminar & Workshop</p>
		<h1>Emerging Technologies in Artificial Intelligence for Creative Industries</h1>
		<p class="dti-subtitle">DTI Seminar &amp; Workshop &mdash; Attendance and Evaluation</p>
	</div>
</header>

<main class="card">
	{#if selectedStudentForConfirmation}
		<div class="confirmation-overlay">
			<div class="confirmation-modal">
				<h3>Confirm Attendance</h3>
				<p>Are you sure you want to record attendance for:</p>

				<div class="selected-student">
					<div class="student-name">{selectedStudentForConfirmation.name}</div>
					{#if selectedStudentForConfirmation.course}
						<div class="student-course">{selectedStudentForConfirmation.course}</div>
					{/if}
					<div class="student-id">{selectedStudentForConfirmation.studentId}</div>
				</div>

				<div class="warning-box">
					<span class="warning-icon">⚠️</span>
					<p>doing this attendance, will lock this name on this device</p>
				</div>

				<div class="actions">
					<button class="btn-secondary" onclick={cancelConfirmation}>Cancel</button>
					<button class="btn-primary" onclick={confirmAttendance}>Confirm & Lock</button>
				</div>
			</div>
		</div>
	{/if}

	{#if currentView === 'attendance'}
		<h2 id="modeTitle">Attendance</h2>
		<p
			class="subtitle"
			class:text-accent={attendanceStatus && !attendanceStatus.includes('Could not')}
			class:text-danger={attendanceStatus && attendanceStatus.includes('Could not')}
		>
			{attendanceStatus ||
				'Please enter your Student ID or scan the QR code to record your attendance.'}
		</p>

		<form class="form" onsubmit={handleManualAttendance} autocomplete="off">
			<div class="field autocomplete-field">
				<label for="manualId">Find your Name or Enter ID</label>
				<input
					id="manualId"
					type="text"
					bind:value={manualId}
					placeholder={lockedStudentId ? 'Device Locked' : 'Search for your name...'}
					autocomplete="off"
					disabled={!!lockedStudentId}
				/>

				{#if manualId && filteredStudents.length > 0}
					<ul class="suggestions">
						{#each filteredStudents.slice(0, 5) as s}
							<!-- svelte-ignore a11y_click_events_have_key_events -->
							<!-- svelte-ignore a11y_no_noninteractive_element_interactions -->
							<li onclick={() => selectStudent(s)}>
								<strong>{s.name}</strong>
								<small>{s.course || s.studentId}</small>
							</li>
						{/each}
					</ul>
				{/if}
			</div>
			<button type="submit" class="btn-primary">Record Attendance</button>
		</form>
	{:else if currentView === 'evaluation-closed'}
		<h2 id="modeTitle">Evaluation Closed</h2>
		<p class="subtitle" style="text-align: center;">
			{closedMessage}
		</p>
	{:else if currentView === 'evaluation'}
		<h2 id="modeTitle">Seminar Evaluation</h2>

		<p class="subtitle">
			Evaluating as: <strong>{currentStudentName}</strong> <br />
			<small class="muted">ID: {studentId}</small>
		</p>

		<form class="form" onsubmit={handleSubmit}>
			<div class="field">
				<label for="rating">Rating (1–5)</label>
				<select id="rating" required bind:value={rating} disabled={isSubmitting}>
					<option value="">Select</option>
					<option value="5">5 - Excellent</option>
					<option value="4">4 - Very Good</option>
					<option value="3">3 - Good</option>
					<option value="2">2 - Fair</option>
					<option value="1">1 - Poor</option>
				</select>
			</div>

			<div class="field">
				<label for="course">Course / Program</label>
				<input id="course" type="text" required bind:value={course} disabled={isSubmitting} />
			</div>

			<div class="field">
				<label for="instructor">Instructor</label>
				<input
					id="instructor"
					type="text"
					required
					bind:value={instructor}
					disabled={isSubmitting}
				/>
			</div>

			<div class="field">
				<label for="comment">Comments / Feedback</label>
				<textarea
					id="comment"
					rows="3"
					placeholder="Optional"
					bind:value={comment}
					disabled={isSubmitting}
				></textarea>
			</div>

			<button type="submit" class="btn-primary" disabled={isSubmitting}>
				{isSubmitting ? 'Submitting...' : 'Submit Evaluation'}
			</button>
		</form>

		{#if formMessage}
			<div class="message">
				{formMessage}
			</div>
		{/if}
	{:else if currentView === 'already-submitted'}
		<h2>{lockedStudentId ? 'Evaluation Complete' : 'Already Submitted'}</h2>
		<p class="subtitle">
			An evaluation for <strong>{currentStudentName}</strong> ({studentId}) has already been
			recorded.
		</p>
		<p>Thank you for your participation!</p>
		{#if !lockedStudentId}
			<button
				class="btn-secondary"
				onclick={() => {
					currentView = 'attendance';
					localStorage.removeItem('dti_session_student_id');
					studentId = '';
					manualId = '';
					attendanceStatus = '';
				}}>Back to Attendance</button
			>
		{/if}
	{:else if currentView === 'success'}
		<h2>Thank You!</h2>
		<p class="subtitle">Your evaluation has been successfully submitted.</p>
		<p>We appreciate your feedback and participation in the seminar.</p>
	{/if}
</main>

<footer class="footer">
	<small>&copy; <span id="year">{year}</span> DTI. All rights reserved.</small>
</footer>

<style>
	.text-accent {
		color: var(--accent);
	}
	.text-danger {
		color: var(--danger);
	}

	.autocomplete-field {
		position: relative;
	}

	.suggestions {
		list-style: none;
		margin: 0.5rem 0 0;
		padding: 0;
		position: absolute;
		top: 100%;
		left: 0;
		right: 0;
		background: #0b1020;
		border: 1px solid rgba(148, 163, 184, 0.3);
		border-radius: 8px;
		z-index: 10;
		max-height: 200px;
		overflow-y: auto;
		box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
	}

	.suggestions li {
		padding: 0.75rem 1rem;
		border-bottom: 1px solid rgba(148, 163, 184, 0.1);
		cursor: pointer;
		display: flex;
		flex-direction: column;
		transition: background 0.2s;
	}

	.suggestions li:last-child {
		border-bottom: none;
	}

	.suggestions li:hover {
		background: rgba(79, 70, 229, 0.2);
	}

	.suggestions li strong {
		color: #e5e7eb;
		font-size: 0.95rem;
	}

	.suggestions li small {
		color: #9ca3af;
		font-size: 0.8rem;
	}
</style>

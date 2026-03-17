<script lang="ts">
	import { onMount } from 'svelte';

	let isLoggedIn = $state(false);
	let username = $state('');
	let password = $state('');
	let loginError = $state('');

	let activeTab = $state('attendance'); // 'attendance' | 'evaluations' | 'settings'

	let attendanceData: any[] = $state([]);
	let evaluationData: any[] = $state([]);
	let settingsData: Record<string, string> = $state({});
	let openTime = $state(''); // YYYY-MM-DDTHH:mm
	let closeTime = $state(''); // YYYY-MM-DDTHH:mm
	let attendanceOpenTime = $state(''); // YYYY-MM-DDTHH:mm
	let attendanceCloseTime = $state(''); // YYYY-MM-DDTHH:mm

	// Student management
	let students: any[] = $state([]);
	let studentFilter = $state('');
	let filteredStudentsList = $derived(
		students.filter((s) => {
			const q = studentFilter.toLowerCase().trim();
			if (!q) return true;
			return (
				s.name.toLowerCase().includes(q) ||
				s.studentId.toLowerCase().includes(q) || 
				(s.course && s.course.toLowerCase().includes(q))
			);
		})
	);
	
	// Add student form
	let newStudentId = $state('');
	let newStudentName = $state('');
	let newStudentCourse = $state('');
	let newStudentYear = $state('');
	let studentFormError = $state('');
	let studentFormSuccess = $state('');

	let attendanceFilter = $state('');
	let evaluationFilter = $state('');

	let year = new Date().getFullYear();

	onMount(() => {
		isLoggedIn = localStorage.getItem('adminLoggedIn') === '1';
		if (isLoggedIn) {
			loadData();
		}
	});

	async function handleLogin(e: Event) {
		e.preventDefault();
		loginError = '';
		try {
			const res = await fetch('/api/admin/login', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ username, password })
			});
			if (res.ok) {
				localStorage.setItem('adminLoggedIn', '1');
				isLoggedIn = true;
				await loadData();
			} else {
				const data = await res.json();
				loginError = data.error || data.message || 'Invalid credentials.';
			}
		} catch (err) {
			loginError = 'An error occurred. Please try again.';
		}
	}

	function handleLogout() {
		localStorage.removeItem('adminLoggedIn');
		isLoggedIn = false;
		attendanceData = [];
		evaluationData = [];
		settingsData = {};
		username = '';
		password = '';
	}

	async function loadData() {
		attendanceData = await fetchAttendance();
		evaluationData = await fetchEvaluations();
		settingsData = await fetchSettings();
		students = await fetchStudents();

		// Eval times
		if (settingsData.evaluation_open_time) {
			try {
				const d = new Date(settingsData.evaluation_open_time);
				const offset = d.getTimezoneOffset() * 60000;
				openTime = new Date(d.getTime() - offset).toISOString().slice(0, 16);
			} catch (_) {}
		}
		if (settingsData.evaluation_close_time) {
			try {
				const d = new Date(settingsData.evaluation_close_time);
				const offset = d.getTimezoneOffset() * 60000;
				closeTime = new Date(d.getTime() - offset).toISOString().slice(0, 16);
			} catch (_) {}
		}
		// Attendance times
		if (settingsData.attendance_open_time) {
			try {
				const d = new Date(settingsData.attendance_open_time);
				const offset = d.getTimezoneOffset() * 60000;
				attendanceOpenTime = new Date(d.getTime() - offset).toISOString().slice(0, 16);
			} catch (_) {}
		}
		if (settingsData.attendance_close_time) {
			try {
				const d = new Date(settingsData.attendance_close_time);
				const offset = d.getTimezoneOffset() * 60000;
				attendanceCloseTime = new Date(d.getTime() - offset).toISOString().slice(0, 16);
			} catch (_) {}
		}
	}

	async function handleStudentAdd(e: Event) {
		e.preventDefault();
		studentFormError = '';
		studentFormSuccess = '';
		
		if (!newStudentId || !newStudentName) {
			studentFormError = 'ID and Name are required.';
			return;
		}

		try {
			const res = await fetch('/api/students', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({
					studentId: newStudentId,
					name: newStudentName,
					course: newStudentCourse,
					yearLevel: newStudentYear ? parseInt(newStudentYear) : null
				})
			});
			const d = await res.json();
			if (res.ok) {
				studentFormSuccess = 'Student added successfully.';
				newStudentId = '';
				newStudentName = '';
				newStudentCourse = '';
				newStudentYear = '';
				students = await fetchStudents();
			} else {
				studentFormError = d.error || 'Failed to add student.';
			}
		} catch (err) {
			studentFormError = 'Network error.';
		}
	}

	async function fetchStudents() {
		try {
			const res = await fetch('/api/students');
			if (!res.ok) return [];
			const data = await res.json();
			return Array.isArray(data) ? data : [];
		} catch (_) {
			return [];
		}
	}

	async function fetchAttendance() {
		try {
			const res = await fetch(`/api/attendance`);
			if (!res.ok) return [];
			const data = await res.json();
			return Array.isArray(data)
				? data
				: Array.isArray(data?.data)
					? data.data
					: data?.records || [];
		} catch (_) {
			return [];
		}
	}

	async function fetchEvaluations() {
		try {
			const res = await fetch(`/api/evaluations`);
			if (!res.ok) return [];
			const data = await res.json();
			return Array.isArray(data)
				? data
				: Array.isArray(data?.data)
					? data.data
					: data?.records || [];
		} catch (_) {
			return [];
		}
	}

	async function fetchSettings() {
		try {
			const res = await fetch(`/api/settings`);
			if (!res.ok) return {};
			return await res.json();
		} catch (_) {
			return {};
		}
	}

	async function saveSetting(key: string, value: string) {
		try {
			let valToSend = value;
			const isTime = key.includes('time');
			if (isTime && value) {
				valToSend = new Date(value).toISOString();
			}

			await fetch(`/api/settings`, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ key, value: valToSend })
			});
			// reload settings
			await loadData();
			alert('Settings saved!');
		} catch (e) {
			alert('Failed to save settings');
		}
	}

	function formatTime(val: string | number) {
		if (!val) return '—';
		// Try to parse basic formats
		const d = new Date(val);
		if (isNaN(d.getTime())) return String(val);
		return d.toLocaleString();
	}

	// Filter logic
	let filteredAttendance = $derived(
		attendanceData.filter((r) => {
			const q = attendanceFilter.toLowerCase().trim();
			if (!q) return true;
			return (
				String(r.studentId || r.id || '')
					.toLowerCase()
					.includes(q) ||
				String(r.name || r.fullName || '')
					.toLowerCase()
					.includes(q)
			);
		})
	);

	let filteredStudents = $derived(
		students.filter((s) => {
			const q = studentFilter.toLowerCase().trim();
			if (!q) return true;
			return (
				String(s.studentId || '').toLowerCase().includes(q) ||
				String(s.name || '').toLowerCase().includes(q)
			);
		})
	);

	let filteredEvaluations = $derived(
		evaluationData.filter((r) => {
			const q = evaluationFilter.toLowerCase().trim();
			if (!q) return true;
			return (
				String(r.studentId || r.id || '')
					.toLowerCase()
					.includes(q) ||
				String(r.course || '')
					.toLowerCase()
					.includes(q) ||
				String(r.comment || r.comments || '')
					.toLowerCase()
					.includes(q)
			);
		})
	);
</script>

<svelte:head>
	<title>DTI Admin Dashboard</title>
</svelte:head>

<div class="admin-wrapper">
	<header class="admin-header">
		<div class="admin-header-inner">
			<p class="dti-kicker">DTI Seminar & Workshop</p>
			<h1>Admin Dashboard</h1>
			<p class="dti-subtitle">Attendance & Evaluations</p>
		</div>
	</header>

	<main class="admin-main">
		{#if !isLoggedIn}
			<section id="adminLoginSection" class="admin-card admin-login">
				<h2>Sign in</h2>
				<form class="form" onsubmit={handleLogin}>
					<div class="field">
						<label for="adminUsername">Username</label>
						<input
							id="adminUsername"
							type="text"
							required
							placeholder="admin"
							bind:value={username}
						/>
					</div>
					<div class="field">
						<label for="adminPassword">Password</label>
						<input
							id="adminPassword"
							type="password"
							required
							placeholder="••••••••"
							bind:value={password}
						/>
					</div>
					{#if loginError}
						<p class="admin-error">{loginError}</p>
					{/if}
					<button type="submit" class="btn-primary">Sign in</button>
				</form>
			</section>
		{:else}
			<section id="adminPanel" class="admin-panel">
				<div class="admin-toolbar">
					<button class="btn-secondary" onclick={loadData}>Refresh</button>
					<button class="btn-ghost" onclick={handleLogout}>Sign out</button>
				</div>


				<div class="admin-tabs">
					<button
						class="admin-tab"
						class:active={activeTab === 'attendance'}
						onclick={() => (activeTab = 'attendance')}>Attendance</button
					>
					<button
						class="admin-tab"
						class:active={activeTab === 'evaluations'}
						onclick={() => (activeTab = 'evaluations')}>Evaluations</button
					>
					<button
						class="admin-tab"
						class:active={activeTab === 'students'}
						onclick={() => (activeTab = 'students')}>Students</button
					>
					<button
						class="admin-tab"
						class:active={activeTab === 'settings'}
						onclick={() => (activeTab = 'settings')}>Settings</button
					>
				</div>


				{#if activeTab === 'attendance'}
					<section id="tabAttendance" class="admin-tab-content active">
						<div class="admin-section-header">
							<h2>Attendance (QR Scans)</h2>
							<p class="admin-desc">Everyone who scanned the QR code and was recorded.</p>
							<div class="admin-actions">
								<input
									type="text"
									placeholder="Search ID or Name..."
									class="admin-search"
									bind:value={attendanceFilter}
								/>
							</div>
						</div>

						<div class="admin-table-wrap">
							<table class="admin-table">
								<thead>
									<tr>
										<th>#</th>
										<th>Student ID</th>
										<th>Name</th>
										<th>Time In</th>
										<th>Course/Sec</th>
									</tr>
								</thead>
								<tbody id="attendanceList">
									{#if filteredAttendance.length === 0}
										<tr class="admin-empty"><td colspan="5">No attendance records found.</td></tr>
									{:else}
										{#each filteredAttendance as r, i}
											<tr>
												<td>{i + 1}</td>
												<td>{r.studentId || r.id || '—'}</td>
												<td>{r.name || r.fullName || '—'}</td>
												<td>{formatTime(r.timeIn || r.time_in || r.createdAt || r.created_at)}</td>
												<td>{r.course || r.courseSection || '—'}</td>
											</tr>
										{/each}
									{/if}
								</tbody>
							</table>
						</div>
						<p class="admin-count">{filteredAttendance.length} records</p>
					</section>
				{/if}


				{#if activeTab === 'evaluations'}
					<section id="tabEvaluations" class="admin-tab-content active">
						<div class="admin-section-header">
							<h2>Evaluations</h2>
							<p class="admin-desc">Feedback and ratings submitted by attendees.</p>
							<div class="admin-actions">
								<input
									type="text"
									placeholder="Search..."
									class="admin-search"
									bind:value={evaluationFilter}
								/>
							</div>
						</div>

						<div class="admin-table-wrap">
							<table class="admin-table">
								<thead>
									<tr>
										<th>#</th>
										<th>Student ID</th>
										<th>Rating</th>
										<th>Course</th>
										<th>Instructor</th>
										<th>Comments</th>
									</tr>
								</thead>
								<tbody id="evaluationList">
									{#if filteredEvaluations.length === 0}
										<tr class="admin-empty"><td colspan="6">No evaluations found.</td></tr>
									{:else}
										{#each filteredEvaluations as r, i}
											<tr>
												<td>{i + 1}</td>
												<td>{r.studentId || r.id || 'Anonymous'}</td>
												<td>{r.rating} / 5</td>
												<td>{r.course}</td>
												<td>{r.instructor}</td>
												<td class="cell-comment">{r.comments || r.comment || '—'}</td>
											</tr>
										{/each}
									{/if}
								</tbody>
							</table>
						</div>
						<p class="admin-count">{filteredEvaluations.length} records</p>
					</section>
				{/if}

				{#if activeTab === 'students'}
					<section class="admin-tab-content active">
						<div class="admin-section-header">
							<h2>Manage Students</h2>
							<p class="admin-desc">Add new students or view registered ones.</p>
						</div>

						<div class="admin-card" style="margin-bottom: 2rem;">
							<h3>Add New Student</h3>
							<form class="form" onsubmit={handleStudentAdd} style="max-width: 600px;">
								<div style="display: flex; gap: 10px; flex-wrap: wrap;">
									<div class="field" style="flex: 1; min-width: 200px;">
										<label for="newId">Student ID</label>
										<input id="newId" type="text" bind:value={newStudentId} required placeholder="20XX-XXXX" />
									</div>
									<div class="field" style="flex: 2; min-width: 200px;">
										<label for="newName">Full Name</label>
										<input id="newName" type="text" bind:value={newStudentName} required placeholder="Juan Dela Cruz" />
									</div>
								</div>
								<div style="display: flex; gap: 10px; flex-wrap: wrap;">
									<div class="field" style="flex: 2; min-width: 200px;">
										<label for="newCourse">Course</label>
										<input id="newCourse" type="text" bind:value={newStudentCourse} placeholder="BSIT" />
									</div>
									<div class="field" style="flex: 1; min-width: 100px;">
										<label for="newYear">Year Level</label>
										<input id="newYear" type="number" bind:value={newStudentYear} placeholder="1" min="1" max="5" />
									</div>
								</div>
								{#if studentFormError}
									<p class="admin-error">{studentFormError}</p>
								{/if}
								{#if studentFormSuccess}
									<p class="message" style="margin: 0 0 1rem; padding: 0.5rem;">{studentFormSuccess}</p>
								{/if}
								<button type="submit" class="btn-primary">Add Student</button>
							</form>
						</div>

						<div class="admin-section-header">
							<h3>Student List</h3>
							<div class="admin-actions">
								<input
									type="text"
									placeholder="Search Students..."
									class="admin-search"
									bind:value={studentFilter}
								/>
							</div>
						</div>
						<div class="admin-table-wrap">
							<table class="admin-table">
								<thead>
									<tr>
										<th>#</th>
										<th>ID</th>
										<th>Name</th>
										<th>Course</th>
										<th>Year</th>
									</tr>
								</thead>
								<tbody>
									{#if filteredStudents.length === 0}
										<tr class="admin-empty"><td colspan="5">No students found.</td></tr>
									{:else}
										{#each filteredStudents as s, i}
											<tr>
												<td>{i + 1}</td>
												<td>{s.studentId}</td>
												<td>{s.name}</td>
												<td>{s.course || '—'}</td>
												<td>{s.yearLevel || '—'}</td>
											</tr>
										{/each}
									{/if}
								</tbody>
							</table>
						</div>
					</section>
				{/if}

				{#if activeTab === 'settings'}

					<section id="tabSettings" class="admin-tab-content active">
						<div class="admin-section-header">
							<h2>Settings</h2>
							<p class="admin-desc">Manage system-wide configuration.</p>
						</div>

						<article class="setting-item">
							<div class="setting-info">
								<h3>Evaluation Timing</h3>
								<p>Control when the evaluation form is accessible to students.</p>
							</div>
							<div class="setting-controls">
								<div class="field">
									<label for="evalOpen">Open Time</label>
									<input
										type="datetime-local"
										id="evalOpen"
										bind:value={openTime}
										onchange={(e) => saveSetting('evaluation_open_time', e.target.value)}
									/>
								</div>
								<div class="field">
									<label for="evalClose">Close Time</label>
									<input
										type="datetime-local"
										id="evalClose"
										bind:value={closeTime}
										onchange={(e) => saveSetting('evaluation_close_time', e.target.value)}
									/>
								</div>
							</div>
						</article>

						<article class="setting-item">
							<div class="setting-info">
								<h3>Attendance Timing</h3>
								<p>Control when students can mark their attendance.</p>
							</div>
							<div class="setting-controls">
								<div class="field">
									<label for="attOpen">Open Time</label>
									<input
										type="datetime-local"
										id="attOpen"
										bind:value={attendanceOpenTime}
										onchange={(e) => saveSetting('attendance_open_time', e.target.value)}
									/>
								</div>
								<div class="field">
									<label for="attClose">Close Time</label>
									<input
										type="datetime-local"
										id="attClose"
										bind:value={attendanceCloseTime}
										onchange={(e) => saveSetting('attendance_close_time', e.target.value)}
									/>
								</div>
							</div>
						</article>
					</section>
				{/if}
			</section>
		{/if}
	</main>

	<footer class="footer">
		<small>&copy; <span id="year">{year}</span> DTI Seminar. Admin access only.</small>
	</footer>
</div>

<style>
	/* Admin Dashboard specific styles */
	.admin-wrapper {
		padding-bottom: 2rem;
	}

	.admin-header {
		padding: 1.5rem 1.25rem;
		text-align: center;
	}

	.admin-header-inner .dti-kicker {
		margin: 0 0 0.35rem;
	}

	.admin-header-inner h1 {
		margin: 0;
		font-size: 1.5rem;
		font-weight: 700;
	}

	.admin-header-inner .dti-subtitle {
		margin: 0.4rem 0 0;
		font-size: 0.9rem;
	}

	.admin-main {
		max-width: 1000px;
		margin: 0 auto;
		padding: 0 1.25rem;
	}

	.admin-login {
		max-width: 400px;
		margin: 0 auto 2rem;
	}

	.admin-card {
		background: radial-gradient(circle at 0 0, #111827, #020617);
		border-radius: 16px;
		padding: 1.5rem 1.5rem;
		border: 1px solid rgba(148, 163, 184, 0.35);
		box-shadow: 0 18px 45px rgba(0, 0, 0, 0.6);
	}

	.admin-error {
		font-size: 0.85rem;
		color: #f87171;
		margin-top: 0.5rem;
	}

	.admin-panel {
		margin-top: 1rem;
	}

	.admin-toolbar {
		display: flex;
		flex-wrap: wrap;
		gap: 0.75rem;
		margin-bottom: 1.25rem;
	}

	.btn-secondary {
		border-radius: 999px;
		border: 1px solid rgba(148, 163, 184, 0.6);
		background: rgba(15, 23, 42, 0.9);
		color: var(--text-main);
		padding: 0.5rem 1rem;
		font-size: 0.9rem;
		cursor: pointer;
	}

	.btn-secondary:hover {
		background: rgba(30, 41, 59, 0.95);
	}

	.btn-ghost {
		background: transparent;
		border: none;
		color: var(--text-muted);
		padding: 0.5rem 1rem;
		font-size: 0.9rem;
		cursor: pointer;
	}

	.btn-ghost:hover {
		color: var(--text-main);
	}

	.admin-tabs {
		display: flex;
		gap: 0.25rem;
		margin-bottom: 1.5rem;
	}

	.admin-tab {
		padding: 0.5rem 1rem;
		border-radius: 999px;
		border: 1px solid rgba(148, 163, 184, 0.5);
		background: rgba(15, 23, 42, 0.8);
		color: var(--text-muted);
		font-size: 0.9rem;
		cursor: pointer;
	}

	.admin-tab:hover {
		color: var(--text-main);
	}

	.admin-tab.active {
		background: rgba(79, 70, 229, 0.2);
		color: #c7d2fe;
		border-color: rgba(99, 102, 241, 0.6);
	}

	.admin-tab-content {
		display: none;
	}

	.admin-tab-content.active {
		display: block;
	}

	.admin-section-header {
		margin-bottom: 1rem;
	}

	.admin-section-header h2 {
		margin: 0 0 0.25rem;
		font-size: 1.2rem;
	}

	.admin-desc {
		margin: 0 0 0.75rem;
		font-size: 0.9rem;
		color: var(--text-muted);
	}

	.admin-actions {
		display: flex;
		flex-wrap: wrap;
		gap: 0.5rem;
		align-items: center;
	}

	.admin-search {
		flex: 1;
		min-width: 180px;
		max-width: 280px;
		padding: 0.45rem 0.8rem;
		border-radius: 999px;
		border: 1px solid rgba(148, 163, 184, 0.6);
		background: rgba(15, 23, 42, 0.9);
		color: var(--text-main);
		font-size: 0.9rem;
	}

	.admin-search::placeholder {
		color: var(--text-muted);
	}

	.admin-table-wrap {
		overflow-x: auto;
		border-radius: 12px;
		border: 1px solid rgba(148, 163, 184, 0.35);
		background: rgba(2, 6, 23, 0.8);
		margin-bottom: 0.5rem;
	}

	.admin-table {
		width: 100%;
		border-collapse: collapse;
		font-size: 0.88rem;
	}

	.admin-table th,
	.admin-table td {
		padding: 0.6rem 0.75rem;
		text-align: left;
		border-bottom: 1px solid rgba(148, 163, 184, 0.2);
	}

	.admin-table th {
		background: rgba(15, 23, 42, 0.9);
		color: var(--text-muted);
		font-weight: 600;
	}

	.admin-table tbody tr:last-child td {
		border-bottom: none;
	}

	.admin-table tbody tr:hover {
		background: rgba(30, 41, 59, 0.4);
	}
</style>

import { json } from '@sveltejs/kit';
import type { RequestEvent } from '@sveltejs/kit';
import { db } from '$lib/server/db';
import { attendance, student, settings } from '$lib/server/db/schema';
import { eq, desc, inArray } from 'drizzle-orm';

export const GET = async (): Promise<Response> => {
	try {
		const records = await db
			.select({
				id: attendance.id,
				studentId: attendance.studentId,
				timeIn: attendance.timeIn,
				createdAt: attendance.createdAt,
				name: student.name,
				course: student.course
			})
			.from(attendance)
			.leftJoin(student, eq(attendance.studentId, student.studentId))
			.orderBy(desc(attendance.timeIn));

		return json(records);
	} catch (e: any) {
		return json({ error: 'Failed to fetch attendance' }, { status: 500 });
	}
};

export const POST = async ({ request }: RequestEvent): Promise<Response> => {
	try {
		const { studentId, deviceKey } = await request.json();

		if (!studentId) {
			return json({ message: 'Missing Student ID' }, { status: 400 });
		}

		// 1. Check if attendance is open/closed
		const settingRecords = await db
			.select()
			.from(settings)
			.where(inArray(settings.key, ['attendance_open_time', 'attendance_close_time']));
		const settingsMap: Record<string, string> = {};
		settingRecords.forEach((s) => (settingsMap[s.key] = s.value || ''));

		const now = new Date();

		if (settingsMap['attendance_open_time']) {
			const startTime = new Date(settingsMap['attendance_open_time']);
			if (!isNaN(startTime.getTime()) && now < startTime) {
				return json({ message: 'Attendance is not yet open.' }, { status: 403 });
			}
		}

		if (settingsMap['attendance_close_time']) {
			const endTime = new Date(settingsMap['attendance_close_time']);
			if (!isNaN(endTime.getTime()) && now > endTime) {
				return json({ message: 'Attendance is closed.' }, { status: 403 });
			}
		}

		// Verify student exists
		const [existingStudent] = await db
			.select()
			.from(student)
			.where(eq(student.studentId, studentId))
			.limit(1);

		if (!existingStudent) {
			return json({ message: 'Student ID not found.' }, { status: 404 });
		}

		// Device Lock Check
		if (existingStudent.deviceId) {
			if (existingStudent.deviceId !== deviceKey) {
				return json(
					{ message: 'This student ID is locked to another device.' },
					{ status: 403 }
				);
			}
		} else if (deviceKey) {
			// First time, lock the device
			await db
				.update(student)
				.set({ deviceId: deviceKey })
				.where(eq(student.studentId, studentId));
		}

		// Check for existing attendance
		const [existingAttendance] = await db
			.select()
			.from(attendance)
			.where(eq(attendance.studentId, studentId))
			.limit(1);

		if (existingAttendance) {
			return json({ message: 'Attendance already recorded.' }); // Return success but don't duplicate
		}

		await db.insert(attendance).values({
			studentId,
			timeIn: new Date()
		});

		return json({ message: 'Attendance recorded successfully.' });
	} catch (e: any) {
		console.error(e);
		return json({ message: 'Failed to record attendance.' }, { status: 500 });
	}
};

import { json } from '@sveltejs/kit';
import type { RequestEvent } from '@sveltejs/kit';
import { db } from '$lib/server/db';
import { evaluation, settings, student } from '$lib/server/db/schema';
import { eq, inArray } from 'drizzle-orm';

export const POST = async ({ request }: RequestEvent): Promise<Response> => {
	try {
		const { studentId, rating, course, instructor, comment } = await request.json();

		// 1. Check if evaluation is open/closed
		const settingRecords = await db.select().from(settings).where(inArray(settings.key, ['evaluation_open_time', 'evaluation_close_time']));
		const settingsMap: Record<string, string> = {};
		settingRecords.forEach(s => settingsMap[s.key] = s.value || '');

		const now = new Date();

		if (settingsMap['evaluation_open_time']) {
			const startTime = new Date(settingsMap['evaluation_open_time']);
			if (!isNaN(startTime.getTime()) && now < startTime) {
				return json({ error: 'Evaluation form is not yet accessible.' }, { status: 403 });
			}
		}

		if (settingsMap['evaluation_close_time']) {
			const endTime = new Date(settingsMap['evaluation_close_time']);
			if (!isNaN(endTime.getTime()) && now > endTime) {
				return json({ error: 'Evaluation form is closed.' }, { status: 403 });
			}
		}

		// Verify student exists
		const [validStudent] = await db.select().from(student).where(eq(student.studentId, studentId)).limit(1);
		if (!validStudent) {
			return json({ error: 'Student ID not found.' }, { status: 404 });
		}

		// 2. Check duplicate submission
		if (studentId) {
			const [existing] = await db.select().from(evaluation).where(eq(evaluation.studentId, studentId)).limit(1);
			if (existing) {
				return json({ error: 'You have already submitted an evaluation.' }, { status: 409 });
			}
		}
		if (studentId) {
			const [existing] = await db.select().from(evaluation).where(eq(evaluation.studentId, studentId)).limit(1);
			if (existing) {
				return json({ error: 'You have already submitted an evaluation.' }, { status: 409 });
			}
		}

		await db.insert(evaluation).values({
			studentId,
			rating: Number(rating),
			course,
			instructor,
			comment
		});
		return json({ success: true });
	} catch (e: any) {

		console.error(e);
		return json({ error: 'Failed to submit evaluation' }, { status: 500 });
	}
};

export const GET = async (): Promise<Response> => {
	try {
		const records = await db.select().from(evaluation);
		return json(records);
	} catch (e: any) {
		return json({ error: 'Failed to fetch evaluations' }, { status: 500 });
	}
};

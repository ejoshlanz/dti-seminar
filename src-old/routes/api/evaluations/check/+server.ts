import { json } from '@sveltejs/kit';
import type { RequestEvent } from '@sveltejs/kit';
import { db } from '$lib/server/db';
import { evaluation, settings, student } from '$lib/server/db/schema';
import { eq, inArray } from 'drizzle-orm';

export const GET = async ({ url }: RequestEvent): Promise<Response> => {
	try {
        const studentId = url.searchParams.get('studentId');
        if (!studentId) {
            return json({ submitted: false }, { status: 400 });
        }

		// Verify student exists
		const [validStudent] = await db.select().from(student).where(eq(student.studentId, studentId)).limit(1);
        if (!validStudent) {
            return json({ submitted: false, isOpen: false, message: 'Student ID not found.' }, { status: 404 });
        }

        const [existing] = await db.select().from(evaluation).where(eq(evaluation.studentId, studentId)).limit(1);
        
        // Fetch settings
		const settingRecords = await db.select().from(settings).where(inArray(settings.key, ['evaluation_open_time', 'evaluation_close_time']));
		const settingsMap: Record<string, string> = {};
		settingRecords.forEach(s => settingsMap[s.key] = s.value || '');
		
		let isOpen = true;
		let message = '';
		let openTime = settingsMap['evaluation_open_time'];
		let closeTime = settingsMap['evaluation_close_time'];
		const now = new Date();

		if (openTime) {
			const start = new Date(openTime);
			if (!isNaN(start.getTime()) && now < start) {
				isOpen = false;
				message = `The evaluation will open at ${start.toLocaleString()}.`;
			}
		}

		if (closeTime) {
			const end = new Date(closeTime);
			if (!isNaN(end.getTime()) && now > end) {
				isOpen = false;
				message = `The evaluation closed at ${end.toLocaleString()}.`;
			}
		}

        return json({ 
            submitted: !!existing,
            isOpen,
            message,
			openTime,
			closeTime
        });
	} catch (e: any) {
		console.error(e);
		return json({ error: 'Failed to verify submission' }, { status: 500 });
	}
};
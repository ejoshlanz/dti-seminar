import { json } from '@sveltejs/kit';
import type { RequestEvent } from '@sveltejs/kit';
import { db } from '$lib/server/db';
import { student } from '$lib/server/db/schema';

export const GET = async (): Promise<Response> => {
	try {
		const students = await db.select().from(student);
		return json(students);
	} catch (e: any) {
		return json({ error: 'Failed to fetch students' }, { status: 500 });
	}
};

export const POST = async ({ request }: RequestEvent): Promise<Response> => {
	try {
		const { studentId, name, course, yearLevel } = await request.json();
		// Insert and ignore duplicates or update on duplicate key if easier,
		// but for now simple insert is fine.
		await db.insert(student).values({ studentId, name, course, yearLevel });
		return json({ success: true });
	} catch (e: any) {
		return json({ error: 'Failed to add student: ' + e.message }, { status: 500 });
	}
};

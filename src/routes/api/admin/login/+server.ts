import { json } from '@sveltejs/kit';
import { db } from '$lib/server/db';
import { admin } from '$lib/server/db/schema';
import { eq } from 'drizzle-orm';
import type { RequestEvent } from '@sveltejs/kit';
import bcrypt from 'bcryptjs';

export const POST = async ({ request }: RequestEvent): Promise<Response> => {
	try {
		const { username, password } = await request.json();

		if (!username || !password) {
			return json({ message: 'Missing credentials' }, { status: 400 });
		}

		const [adminUser] = await db.select().from(admin).where(eq(admin.username, username)).limit(1);

		if (!adminUser) {
			return json({ message: 'Invalid credentials' }, { status: 401 });
		}

		const valid = await bcrypt.compare(password, adminUser.password);
		if (!valid) {
			return json({ message: 'Invalid credentials' }, { status: 401 });
		}

		return json({ success: true });
	} catch (e: any) {
		console.error(e);
		return json({ message: 'Server error' }, { status: 500 });
	}
};

import { mysqlTable, serial, int, text, varchar, timestamp } from 'drizzle-orm/mysql-core';

export const student = mysqlTable('student', {
	id: serial('id').primaryKey(),
	studentId: varchar('student_id', { length: 50 }).unique().notNull(),
	name: varchar('name', { length: 255 }).notNull(),
	deviceId: varchar('device_id', { length: 255 }),
	course: varchar('course', { length: 100 }),
	yearLevel: int('year_level'),
	createdAt: timestamp('created_at').defaultNow()
});

export const attendance = mysqlTable('attendance', {
	id: serial('id').primaryKey(),
	studentId: varchar('student_id', { length: 50 }).notNull(),
	timeIn: timestamp('time_in').defaultNow(),
	createdAt: timestamp('created_at').defaultNow()
});

export const evaluation = mysqlTable('evaluation', {
	id: serial('id').primaryKey(),
	studentId: varchar('student_id', { length: 50 }),
	rating: int('rating'),
	course: varchar('course', { length: 100 }),
	instructor: varchar('instructor', { length: 100 }),
	comment: text('comment'),
	createdAt: timestamp('created_at').defaultNow()
});

export const admin = mysqlTable('admin', {
	id: serial('id').primaryKey(),
	username: varchar('username', { length: 50 }).unique().notNull(),
	password: varchar('password', { length: 255 }).notNull(),
	createdAt: timestamp('created_at').defaultNow()
});

export const settings = mysqlTable('settings', {
	key: varchar('key', { length: 50 }).primaryKey(),
	value: text('value')
});

export * from './auth.schema';

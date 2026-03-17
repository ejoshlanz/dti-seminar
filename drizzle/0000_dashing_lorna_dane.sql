CREATE TABLE `admin` (
	`id` serial AUTO_INCREMENT NOT NULL,
	`username` varchar(50) NOT NULL,
	`password` varchar(255) NOT NULL,
	`created_at` timestamp DEFAULT (now()),
	CONSTRAINT `admin_id` PRIMARY KEY(`id`),
	CONSTRAINT `admin_username_unique` UNIQUE(`username`)
);
--> statement-breakpoint
CREATE TABLE `attendance` (
	`id` serial AUTO_INCREMENT NOT NULL,
	`student_id` varchar(50) NOT NULL,
	`time_in` timestamp DEFAULT (now()),
	`created_at` timestamp DEFAULT (now()),
	CONSTRAINT `attendance_id` PRIMARY KEY(`id`)
);
--> statement-breakpoint
CREATE TABLE `evaluation` (
	`id` serial AUTO_INCREMENT NOT NULL,
	`student_id` varchar(50),
	`rating` int,
	`course` varchar(100),
	`instructor` varchar(100),
	`comment` text,
	`created_at` timestamp DEFAULT (now()),
	CONSTRAINT `evaluation_id` PRIMARY KEY(`id`)
);
--> statement-breakpoint
CREATE TABLE `student` (
	`id` serial AUTO_INCREMENT NOT NULL,
	`student_id` varchar(50) NOT NULL,
	`name` varchar(255) NOT NULL,
	`course` varchar(100),
	`year_level` int,
	`created_at` timestamp DEFAULT (now()),
	CONSTRAINT `student_id` PRIMARY KEY(`id`),
	CONSTRAINT `student_student_id_unique` UNIQUE(`student_id`)
);
--> statement-breakpoint
CREATE TABLE `task` (
	`id` serial AUTO_INCREMENT NOT NULL,
	`title` text NOT NULL,
	`priority` int NOT NULL DEFAULT 1,
	CONSTRAINT `task_id` PRIMARY KEY(`id`)
);

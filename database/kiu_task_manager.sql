-- KIU Task Manager Database Export
-- Generated: 2026-04-28 18:07:32
-- Laravel 12 / SQLite

-- Table: cache
CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));

-- Table: cache_locks
CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));

-- Table: failed_jobs
CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" text not null, "queue" text not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);

-- Table: job_batches
CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));

-- Table: jobs
CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);

-- Table: migrations
CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);

INSERT INTO "migrations" (id, migration, batch) VALUES
('1', '0001_01_01_000000_create_users_table', '1'),
('2', '0001_01_01_000001_create_cache_table', '1'),
('3', '0001_01_01_000002_create_jobs_table', '1'),
('4', '2026_04_28_000001_create_tasks_table', '1');

-- Table: password_reset_tokens
CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));

-- Table: sessions
CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));

INSERT INTO "sessions" (id, user_id, ip_address, user_agent, payload, last_activity) VALUES
('LfBzQONS24JRMIke6eVsJ5d2zA1DQUrp2rvREMgk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8115', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNXE2YndYSm1RTTBScGpFSnA3S1NNQnJvY0J3V2NDTEgwVW5sd29wOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', '1777392418'),
('k4EOQ6aDIKuTDQwX0LIRnPQrUjW1our34uDBLagJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8115', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiT014c293SHpZOHhkYXNjZmN1bzVFS0FNTEN0WmtmNXFQVk1lWmhvaiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', '1777392419'),
('bRW10cGYhlvhdtNBy62TCV68O3ILayUuILpLg8PF', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8115', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYTZUUXVqZTBlMkJSMUdvYlNNVjRWcmxCSm9tTm1WVGhESTQxdnFvSyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyNzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3Rhc2tzIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC90YXNrcyI7czo1OiJyb3V0ZSI7czoxMToidGFza3MuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', '1777392419'),
('hQVfowRkNiFviaOsEwx4Tu6abWrafMRoyUgTxQMu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8115', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib0NrOGM0ZUh5T3BGa25vRmFHeWVTeGd5bmszWUljVzY3Q3Y4a01SSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZWdpc3RlciI7czo1OiJyb3V0ZSI7czo4OiJyZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', '1777392419');

-- Table: tasks
CREATE TABLE "tasks" ("id" integer primary key autoincrement not null, "title" varchar not null, "description" text, "status" varchar check ("status" in ('pending', 'done')) not null default 'pending', "deadline" date, "created_at" datetime, "updated_at" datetime);

INSERT INTO "tasks" (id, title, description, status, deadline, created_at, updated_at) VALUES
('1', 'Launch My First Tech Startup', 'Validate a SaaS idea for student productivity tools, build a landing page, gather 100 early sign-ups, and pitch at the KIU Innovation Fair. Research Georgian startup grants and EU Horizon funding opportunities.', 'pending', '2026-12-31 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('2', 'Build & Publish My First Mobile App', 'Design and develop a React Native app for KIU student timetable and grade tracking. Deploy to Google Play Store, achieve 50+ downloads and a 4-star rating in the first month.', 'pending', '2026-08-15 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('3', 'Complete Laravel Course — Score 100/100', 'Master Laravel 12 fundamentals: MVC architecture, Eloquent ORM, Blade templating, RESTful APIs, middleware, and testing. Submit every assignment on time and ace all quizzes and the midterm project.', 'pending', '2026-05-20 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('4', 'Buy My First Apartment in Tbilisi', 'Save 15,000 GEL for a down payment, research neighborhoods (Vake, Saburtalo, Didi Dighomi), consult a mortgage advisor, and close on a 1-bedroom apartment by year-end. Future home office included.', 'pending', '2026-11-01 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('5', 'Land a Software Engineering Internship', 'Polish GitHub profile to 20+ repos, apply to 30 tech companies in Georgia and remotely (EU/US), ace at least 2 technical interviews, and secure a paid summer internship with a monthly stipend above 1,500 GEL.', 'pending', '2026-05-31 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('6', 'Get Google Associate Cloud Engineer Certification', 'Complete the GCP fundamentals path on Coursera, finish all Qwiklabs labs, and pass the ACE exam on the first attempt. Add credential to LinkedIn and CV.', 'pending', '2026-09-30 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('7', 'Build a Professional Developer Portfolio Website', 'Design a personal brand, build portfolio with Next.js, showcase 5+ projects with case studies, add a blog section, and deploy on Vercel with a custom .dev domain. Target: 500 visitors in the first month.', 'done', '2026-04-10 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('8', 'Master React.js — Build 3 Real Projects', 'Complete the official React docs + Scrimba advanced course. Build: (1) a real-time chat app, (2) a crypto dashboard with live prices, (3) a full-stack e-commerce UI with Laravel API backend. Push to GitHub.', 'pending', '2026-07-31 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('9', 'Contribute to an Open Source Project on GitHub', 'Find a Laravel or React open-source project with "good first issue" labels. Submit at least 3 meaningful pull requests that get merged. Reach 50 GitHub followers and 200+ contribution squares.', 'pending', '2026-06-30 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('10', 'Read "The Lean Startup" by Eric Ries', 'Read all 3 parts, take notes on build-measure-learn loop, validated learning, and pivot strategies. Write a 500-word summary and apply the MVP methodology to the startup project.', 'done', '2026-04-01 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('11', 'Achieve English C1 Level — IELTS 7.5+', 'Enroll in the advanced English course at KIU, practice daily with conversation clubs, complete Cambridge C1 Advanced practice tests, and sit the IELTS exam. Target band: 7.5 overall.', 'done', '2026-03-20 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('12', 'Complete CS Bachelor''s Graduation Thesis', 'Thesis topic: "AI-Powered Personalized Learning Systems for University Students". Conduct literature review, build a prototype using Python & GPT-4 API, write 60+ pages, and defend before the committee. Target grade: A+.', 'pending', '2026-11-15 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('13', 'Learn Docker & Deploy Full Stack App', 'Complete the Docker Deep Dive course, containerize the Laravel + React portfolio app using Docker Compose, set up Nginx reverse proxy, configure CI/CD with GitHub Actions, and deploy to a DigitalOcean Droplet.', 'done', '2026-04-18 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48'),
('14', 'Save Emergency Fund — 6 Months of Expenses', 'Calculate monthly expenses (rent, food, transport, subscriptions). Set aside 25% of any income automatically. Reach 6,000 GEL in a dedicated high-yield savings account. No touching it for non-emergencies.', 'pending', '2026-10-01 00:00:00', '2026-04-28 16:06:48', '2026-04-28 16:06:48');

-- Table: users
CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime);

INSERT INTO "users" (id, name, email, email_verified_at, password, remember_token, created_at, updated_at) VALUES
('1', 'Soso Pkhakadze', 'soso@kiu.edu.ge', '2026-04-28 16:06:48', '$2y$12$9AjegTXbQCQt6MDl5GfpvOec.4JhS6T3iDEigZx6cg9WSLGzdqAui', NULL, '2026-04-28 16:06:48', '2026-04-28 16:06:48');


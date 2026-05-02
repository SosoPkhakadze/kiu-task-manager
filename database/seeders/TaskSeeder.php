<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        // Personal goals & milestones for Soso Pkhakadze — CS student at KIU
        $tasks = [
            [
                'title'       => 'Launch My First Tech Startup',
                'description' => 'Validate a SaaS idea for student productivity tools, build a landing page, gather 100 early sign-ups, and pitch at the KIU Innovation Fair. Research Georgian startup grants and EU Horizon funding opportunities.',
                'status'      => 'pending',
                'deadline'    => '2026-12-31',
            ],
            [
                'title'       => 'Build & Publish My First Mobile App',
                'description' => 'Design and develop a React Native app for KIU student timetable and grade tracking. Deploy to Google Play Store, achieve 50+ downloads and a 4-star rating in the first month.',
                'status'      => 'pending',
                'deadline'    => '2026-08-15',
            ],
            [
                'title'       => 'Complete Laravel Course — Score 100/100',
                'description' => 'Master Laravel 12 fundamentals: MVC architecture, Eloquent ORM, Blade templating, RESTful APIs, middleware, and testing. Submit every assignment on time and ace all quizzes and the midterm project.',
                'status'      => 'pending',
                'deadline'    => '2026-05-20',
            ],
            [
                'title'       => 'Buy My First Apartment in Tbilisi',
                'description' => 'Save 15,000 GEL for a down payment, research neighborhoods (Vake, Saburtalo, Didi Dighomi), consult a mortgage advisor, and close on a 1-bedroom apartment by year-end. Future home office included.',
                'status'      => 'pending',
                'deadline'    => '2026-11-01',
            ],
            [
                'title'       => 'Land a Software Engineering Internship',
                'description' => 'Polish GitHub profile to 20+ repos, apply to 30 tech companies in Georgia and remotely (EU/US), ace at least 2 technical interviews, and secure a paid summer internship with a monthly stipend above 1,500 GEL.',
                'status'      => 'pending',
                'deadline'    => '2026-05-31',
            ],
            [
                'title'       => 'Get Google Associate Cloud Engineer Certification',
                'description' => 'Complete the GCP fundamentals path on Coursera, finish all Qwiklabs labs, and pass the ACE exam on the first attempt. Add credential to LinkedIn and CV.',
                'status'      => 'pending',
                'deadline'    => '2026-09-30',
            ],
            [
                'title'       => 'Build a Professional Developer Portfolio Website',
                'description' => 'Design a personal brand, build portfolio with Next.js, showcase 5+ projects with case studies, add a blog section, and deploy on Vercel with a custom .dev domain. Target: 500 visitors in the first month.',
                'status'      => 'done',
                'deadline'    => '2026-04-10',
            ],
            [
                'title'       => 'Master React.js — Build 3 Real Projects',
                'description' => 'Complete the official React docs + Scrimba advanced course. Build: (1) a real-time chat app, (2) a crypto dashboard with live prices, (3) a full-stack e-commerce UI with Laravel API backend. Push to GitHub.',
                'status'      => 'pending',
                'deadline'    => '2026-07-31',
            ],
            [
                'title'       => 'Contribute to an Open Source Project on GitHub',
                'description' => 'Find a Laravel or React open-source project with "good first issue" labels. Submit at least 3 meaningful pull requests that get merged. Reach 50 GitHub followers and 200+ contribution squares.',
                'status'      => 'pending',
                'deadline'    => '2026-06-30',
            ],
            [
                'title'       => 'Read "The Lean Startup" by Eric Ries',
                'description' => 'Read all 3 parts, take notes on build-measure-learn loop, validated learning, and pivot strategies. Write a 500-word summary and apply the MVP methodology to the startup project.',
                'status'      => 'done',
                'deadline'    => '2026-04-01',
            ],
            [
                'title'       => 'Achieve English C1 Level — IELTS 7.5+',
                'description' => 'Enroll in the advanced English course at KIU, practice daily with conversation clubs, complete Cambridge C1 Advanced practice tests, and sit the IELTS exam. Target band: 7.5 overall.',
                'status'      => 'done',
                'deadline'    => '2026-03-20',
            ],
            [
                'title'       => 'Complete CS Bachelor\'s Graduation Thesis',
                'description' => 'Thesis topic: "AI-Powered Personalized Learning Systems for University Students". Conduct literature review, build a prototype using Python & GPT-4 API, write 60+ pages, and defend before the committee. Target grade: A+.',
                'status'      => 'pending',
                'deadline'    => '2026-11-15',
            ],
            [
                'title'       => 'Learn Docker & Deploy Full Stack App',
                'description' => 'Complete the Docker Deep Dive course, containerize the Laravel + React portfolio app using Docker Compose, set up Nginx reverse proxy, configure CI/CD with GitHub Actions, and deploy to a DigitalOcean Droplet.',
                'status'      => 'done',
                'deadline'    => '2026-04-18',
            ],
            [
                'title'       => 'Save Emergency Fund — 6 Months of Expenses',
                'description' => 'Calculate monthly expenses (rent, food, transport, subscriptions). Set aside 25% of any income automatically. Reach 6,000 GEL in a dedicated high-yield savings account. No touching it for non-emergencies.',
                'status'      => 'pending',
                'deadline'    => '2026-10-01',
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}

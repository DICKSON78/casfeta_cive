<?php

namespace Database\Seeders;

use App\Models\StudyPaper;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StudyPaperSeeder extends Seeder
{
    /**
     * CASFETA Elimu - Study Papers Seeder
     */
    public function run(): void
    {
        $year = date('Y');

        // Get some users to be uploaders
        $users = User::where('email', 'like', 'CASFETA-' . $year . '-%@casfeta.org')
            ->limit(5)
            ->get();

        if ($users->isEmpty()) {
            $this->command->warn('No users found! Please run AdminUserSeeder first.');
            return;
        }

        $papers = [
            // Computer Science Papers
            [
                'title' => 'Data Structures and Algorithms - Final Exam 2025',
                'description' => 'Mtihani wa mwisho wa Data Structures na Algorithms. Inajumuisha maswali ya arrays, linked lists, trees, na graphs.',
                'course' => 'Computer Science',
                'year_of_study' => 2,
                'subject' => 'CS 201 - Data Structures',
                'paper_type' => 'exam',
                'academic_year' => '2024/2025',
                'file_path' => 'study_papers/cs201_final_2025.pdf',
                'file_name' => 'CS201_Final_Exam_2025.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 245760,
                'downloads' => 45,
                'views' => 128,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Object Oriented Programming - Test 1',
                'description' => 'Jaribio la kwanza la OOP. Mada: Classes, Objects, Inheritance, Polymorphism.',
                'course' => 'Computer Science',
                'year_of_study' => 1,
                'subject' => 'CS 102 - OOP',
                'paper_type' => 'test',
                'academic_year' => '2024/2025',
                'file_path' => 'study_papers/cs102_test1.pdf',
                'file_name' => 'CS102_Test1.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 163840,
                'downloads' => 32,
                'views' => 89,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Database Systems - Assignment Solutions',
                'description' => 'Majibu ya kazi za nyumbani za Database Systems - SQL Queries na ER Diagrams.',
                'course' => 'Information Technology',
                'year_of_study' => 3,
                'subject' => 'IT 301 - Database Systems',
                'paper_type' => 'assignment',
                'academic_year' => '2024/2025',
                'file_path' => 'study_papers/it301_assignment.pdf',
                'file_name' => 'IT301_Assignment.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 204800,
                'downloads' => 28,
                'views' => 76,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Web Development - Final Project',
                'description' => 'Project ya mwisho ya Web Development kwa kutumia Laravel na Vue.js.',
                'course' => 'Software Engineering',
                'year_of_study' => 2,
                'subject' => 'SE 202 - Web Development',
                'paper_type' => 'assignment',
                'academic_year' => '2024/2025',
                'file_path' => 'study_papers/se202_project.pdf',
                'file_name' => 'SE202_Project.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 327680,
                'downloads' => 56,
                'views' => 143,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Network Security - Mid Term Exam',
                'description' => 'Mtihani wa katikati ya semester wa Network Security. Mada: Firewalls, VPNs, na Encryption.',
                'course' => 'Cybersecurity',
                'year_of_study' => 3,
                'subject' => 'CY 301 - Network Security',
                'paper_type' => 'exam',
                'academic_year' => '2024/2025',
                'file_path' => 'study_papers/cy301_midterm.pdf',
                'file_name' => 'CY301_Midterm.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 196608,
                'downloads' => 41,
                'views' => 112,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Machine Learning - Lab Manual',
                'description' => 'Kitabu cha maelezo ya Lab ya Machine Learning kwa kutumia Python na TensorFlow.',
                'course' => 'Artificial Intelligence',
                'year_of_study' => 4,
                'subject' => 'AI 401 - Machine Learning',
                'paper_type' => 'notes',
                'academic_year' => '2024/2025',
                'file_path' => 'study_papers/ai401_lab.pdf',
                'file_name' => 'AI401_Lab.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 512000,
                'downloads' => 67,
                'views' => 189,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Data Structures - Complete Notes',
                'description' => 'Madokezo kamili ya Data Structures. Inajumuisha arrays, stacks, queues, trees, na graphs.',
                'course' => 'Computer Science',
                'year_of_study' => 2,
                'subject' => 'CS 201 - Data Structures',
                'paper_type' => 'notes',
                'academic_year' => '2024/2025',
                'file_path' => 'study_papers/cs201_notes.pdf',
                'file_name' => 'CS201_Notes.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 384000,
                'downloads' => 89,
                'views' => 234,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Software Testing - Test Cases',
                'description' => 'Mfano wa test cases kwa Software Testing. Unit tests, integration tests, na system tests.',
                'course' => 'Software Engineering',
                'year_of_study' => 3,
                'subject' => 'SE 301 - Software Testing',
                'paper_type' => 'assignment',
                'academic_year' => '2024/2025',
                'file_path' => 'study_papers/se301_testcases.pdf',
                'file_name' => 'SE301_TestCases.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 147456,
                'downloads' => 34,
                'views' => 98,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Information Systems Analysis - Final Exam',
                'description' => 'Mtihani wa mwisho wa Information Systems Analysis. System requirements na design.',
                'course' => 'Information Systems',
                'year_of_study' => 2,
                'subject' => 'IS 202 - Systems Analysis',
                'paper_type' => 'exam',
                'academic_year' => '2024/2025',
                'file_path' => 'study_papers/is202_final.pdf',
                'file_name' => 'IS202_Final.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 262144,
                'downloads' => 43,
                'views' => 121,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Introduction to Programming - Lab Exercises',
                'description' => 'Mazoezi ya Lab ya Programming kwa Python.',
                'course' => 'Computer Science',
                'year_of_study' => 1,
                'subject' => 'CS 101 - Programming',
                'paper_type' => 'assignment',
                'academic_year' => '2024/2025',
                'file_path' => 'study_papers/cs101_lab.pdf',
                'file_name' => 'CS101_Lab.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 180224,
                'downloads' => 72,
                'views' => 198,
                'is_approved' => true,
                'is_active' => true,
            ],
        ];

        foreach ($papers as $index => $paper) {
            $uploader = $users[$index % count($users)];

            StudyPaper::create(array_merge($paper, [
                'uploaded_by' => $uploader->id,
                'created_at' => Carbon::now()->subDays(rand(1, 90)),
                'updated_at' => Carbon::now()->subDays(rand(0, 30)),
            ]));
        }

        $this->command->info('CASFETA Study Papers seeded successfully! Total: ' . count($papers));
    }
}

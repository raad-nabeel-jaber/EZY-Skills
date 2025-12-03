<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\User;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teacher = User::where('role', 'teacher')->first();

        if (!$teacher) {
            $teacher = User::factory()->create([
                'name' => 'Seeder Teacher',
                'email' => 'teacher+seed@example.com',
                'password' => bcrypt('password'),
                'role' => 'teacher'
            ]);
        }

        $courses = [
            [
                'name' => 'angular',
                'description' => 'Learn angular, Vue, and modern tooling to build production-ready apps.',
                'image' => 'course/course1.png',
                'status' => 'opened',
            ],
            [
                'name' => 'AWS',
                'description' => 'Master user research, wireframing, and prototyping with hands-on projects.',
                'image' => 'course/course2.png',
                'status' => 'coming_soon',
            ],
            [
                'name' => 'Vue.js',
                'description' => 'Dive into Python, Pandas, and machine learning fundamentals.',
                'image' => 'course/course3.png',
                'status' => 'opened',
            ],
            [
                'name' => 'power bi',
                'description' => 'Dive into Python, Pandas, and machine learning fundamentals.',
                'image' => 'course/course4.png',
                'status' => 'opened',
            ],
        ];

        foreach ($courses as $course) {
            Course::create([
                'teacher_id' => $teacher->id,
                'name' => $course['name'],
                'description' => $course['description'],
                'image' => $course['image'], // Replace with actual image path once uploaded
                'status' => $course['status'],
            ]);
        }
    }
}

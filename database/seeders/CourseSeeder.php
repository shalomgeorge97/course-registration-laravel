<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Course::create(['code' => 'CSIS 1175', 'title' => 'Introduction to Programming I', 'instructor' => 'Dr. Smith', 'credits' => 3]);
        Course::create(['code' => 'CSIS 1280', 'title' => 'Multimedia Web Development', 'instructor' => 'Dr. Lee', 'credits' => 3]);
        Course::create(['code' => 'CSIS 2175', 'title' => 'Advanced Integrated Software Development', 'instructor' => 'Dr. Patel', 'credits' => 3]);
        Course::create(['code' => 'CSIS 2200', 'title' => 'Systems Analysis & Design', 'instructor' => 'Dr. John', 'credits' => 3]);
        Course::create(['code' => 'CSIS 2260', 'title' => 'Operating Systems', 'instructor' => 'Dr. Nelson', 'credits' => 3]);
        Course::create(['code' => 'CSIS 2270', 'title' => 'Virtualization and Computer Networking', 'instructor' => 'Prof. Jane', 'credits' => 3]);
        Course::create(['code' => 'CSIS 2300', 'title' => 'Database I', 'instructor' => 'Prof. Snape', 'credits' => 3]);
        Course::create(['code' => 'CSIS 3175', 'title' => 'Introduction to Mobile App Development', 'instructor' => 'Prof. Snape', 'credits' => 3]);
        Course::create(['code' => 'CSIS 3275', 'title' => 'Software Engineering', 'instructor' => 'Prof. Dragon', 'credits' => 3]);
    }
}
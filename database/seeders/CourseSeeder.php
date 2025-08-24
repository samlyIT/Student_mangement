<?php

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run()
    {
        Course::create([
            'course_code' => 'CS101',
            'course_name' => 'Introduction to Computer Science',
            'description' => 'Basic programming course',
        ]);

        Course::create([
            'course_code' => 'MATH101',
            'course_name' => 'Calculus 1',
            'description' => 'Introduction to Calculus',
        ]);
    }
}
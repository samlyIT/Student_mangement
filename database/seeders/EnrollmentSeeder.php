<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Enrollment;

class EnrollmentController extends Controller
{
    public function index()
    {
        // Fetch all students with their enrolled courses and enrollment date
        $students = Student::with('courses')->get();

        return view('enrollments.index', compact('students'));
    }



    
}
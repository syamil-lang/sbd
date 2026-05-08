<?php
// app/Http/Controllers/Instructor/InstructorController.php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;

class InstructorController extends Controller
{
    public function index()
    {
        return view('instructor.dashboard');
    }
}
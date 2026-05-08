<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Topic;
use App\Models\Instructor;

class HomeController extends Controller
{
    public function index()
    {
        // Featured courses — rating tertinggi
        $featuredCourses = Course::orderBy('rating', 'desc')
                                 ->take(8)
                                 ->get();

        // Topics/kategori
        $topics = Topic::withCount('courses')
                       ->orderBy('courses_count', 'desc')
                       ->take(6)
                       ->get();

        // Top instructors
        $topInstructors = Instructor::orderBy('jumlah_learner', 'desc')
                                    ->take(6)
                                    ->get();

        // Trending courses — paling banyak learner
        $trendingCourses = Course::orderBy('jumlah_learner', 'desc')
                                  ->take(4)
                                  ->get();

        return view('home', compact(
            'featuredCourses',
            'topics',
            'topInstructors',
            'trendingCourses'
        ));
    }
}
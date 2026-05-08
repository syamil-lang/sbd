<?php
// app/Http/Controllers/CourseController.php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Topic;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['topic', 'instructors']);

        // Filter by topic
        if ($request->filled('topic')) {
            $query->whereHas('topic', function ($q) use ($request) {
                $q->where('slug', $request->topic);
            });
        }

        // Filter by level
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Filter by search
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // Sort
        $sort = $request->get('sort', 'rating');
        match($sort) {
            'newest'   => $query->orderBy('tanggal_rilis', 'desc'),
            'popular'  => $query->orderBy('jumlah_learner', 'desc'),
            'duration' => $query->orderBy('durasi_detik', 'asc'),
            default    => $query->orderBy('rating', 'desc'),
        };

        $courses = $query->paginate(12)->withQueryString();

        $topics = Topic::withCount('courses')
                       ->orderBy('courses_count', 'desc')
                       ->get();

        $levels = ['Beginner', 'Intermediate', 'Advanced', 'General', 'Beginner + Intermediate'];

        return view('courses.index', compact('courses', 'topics', 'levels'));
    }

    public function show(Course $course)
    {
        $course->load(['topic', 'instructors', 'skills', 'includes', 'chapters.videos']);
        return view('courses.show', compact('course'));
    }
}
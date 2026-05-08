{{-- resources/views/home.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn Learning Clone</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                {{-- Logo --}}
                <div class="flex items-center gap-2">
                    <div class="bg-blue-700 text-white font-bold px-2 py-1 rounded text-sm">in</div>
                    <span class="font-semibold text-gray-800">Learning</span>
                </div>

                {{-- Search --}}
                <div class="hidden md:flex flex-1 max-w-lg mx-8">
                    <input type="text"
                           placeholder="Search courses, topics, skills..."
                           class="w-full border border-gray-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                {{-- Nav Links --}}
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="text-sm text-gray-600 hover:text-blue-600">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="text-sm text-gray-600 hover:text-blue-600">
                                Log out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm text-gray-600 hover:text-blue-600">Sign in</a>
                        <a href="{{ route('register') }}"
                           class="bg-blue-700 text-white text-sm px-4 py-2 rounded hover:bg-blue-800">
                            Join now
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <section class="bg-gradient-to-r from-blue-700 to-blue-900 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h1 class="text-4xl font-bold mb-4">
                    Learn the skills to shape your future
                </h1>
                <p class="text-blue-100 text-lg mb-8">
                    Start your free month of LinkedIn Learning.
                    Access 16,000+ courses taught by industry experts.
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('register') }}"
                       class="bg-white text-blue-700 font-semibold px-6 py-3 rounded hover:bg-blue-50">
                        Start for free
                    </a>
                    <a href="#courses"
                       class="border border-white text-white font-semibold px-6 py-3 rounded hover:bg-blue-800">
                        Browse courses
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- TOPICS/CATEGORIES --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-8">Browse by topic</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($topics as $topic)
                <a href="#"
                   class="bg-white border border-gray-200 rounded-lg p-4 text-center hover:shadow-md hover:border-blue-500 transition">
                    <p class="font-medium text-sm text-gray-800">{{ $topic->nama }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $topic->courses_count }} courses</p>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FEATURED COURSES --}}
    <section id="courses" class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold">Top rated courses</h2>
                <a href="{{ route('courses.index') }}" class="text-blue-600 text-sm hover:underline">See all →</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredCourses as $course)
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition">
                    {{-- Thumbnail --}}
                    <div class="bg-gradient-to-br from-blue-500 to-blue-700 h-36 flex items-center justify-center">
                        <span class="text-white text-4xl">📚</span>
                    </div>
                    {{-- Info --}}
                    <div class="p-4">
                        <p class="text-xs text-gray-400 uppercase mb-1">{{ $course->topic->nama ?? '-' }}</p>
                        <h3 class="font-semibold text-sm text-gray-800 mb-2 line-clamp-2">
                            {{ $course->judul }}
                        </h3>
                        <div class="flex items-center gap-1 mb-2">
                            <span class="text-yellow-500 text-xs">★</span>
                            <span class="text-xs font-semibold">{{ $course->rating }}</span>
                            <span class="text-xs text-gray-400">({{ number_format($course->jumlah_learner) }})</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-400">{{ $course->level }}</span>
                            <span class="text-xs text-gray-400">{{ $course->durasi }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TRENDING COURSES --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-8">Trending courses</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($trendingCourses as $course)
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition">
                    <div class="bg-gradient-to-br from-green-500 to-teal-600 h-36 flex items-center justify-center">
                        <span class="text-white text-4xl">🎯</span>
                    </div>
                    <div class="p-4">
                        <p class="text-xs text-gray-400 uppercase mb-1">{{ $course->topic->nama ?? '-' }}</p>
                        <h3 class="font-semibold text-sm text-gray-800 mb-2 line-clamp-2">
                            {{ $course->judul }}
                        </h3>
                        <div class="flex items-center gap-1 mb-2">
                            <span class="text-yellow-500 text-xs">★</span>
                            <span class="text-xs font-semibold">{{ $course->rating }}</span>
                        </div>
                        <p class="text-xs text-blue-600 font-medium">
                            {{ number_format($course->jumlah_learner) }} learners
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TOP INSTRUCTORS --}}
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-8">Top instructors</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                @foreach($topInstructors as $instructor)
                <div class="text-center">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center mx-auto mb-3">
                        <span class="text-white text-xl font-bold">
                            {{ strtoupper(substr($instructor->nama, 0, 1)) }}
                        </span>
                    </div>
                    <p class="font-medium text-sm text-gray-800">{{ $instructor->nama }}</p>
                    <p class="text-xs text-gray-400 mt-1">
                        {{ number_format($instructor->jumlah_learner) }} learners
                    </p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-gray-400 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 mb-6">
                <div class="bg-blue-700 text-white font-bold px-2 py-1 rounded text-sm">in</div>
                <span class="font-semibold text-white">Learning</span>
            </div>
            <p class="text-sm">© {{ date('Y') }} LinkedIn Learning Clone. Tugas SBD.</p>
        </div>
    </footer>

</body>
</html>
{{-- resources/views/courses/index.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses — LinkedIn Learning</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <div class="bg-blue-700 text-white font-bold px-2 py-1 rounded text-sm">in</div>
                        <span class="font-semibold text-gray-800">Learning</span>
                    </a>
                </div>

                {{-- Search --}}
                <form method="GET" action="{{ route('courses.index') }}"
                      class="hidden md:flex flex-1 max-w-lg mx-8">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search courses, topics, skills..."
                           class="w-full border border-gray-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </form>

                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-blue-600">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-gray-600 hover:text-blue-600">Log out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-blue-600">Sign in</a>
                        <a href="{{ route('register') }}" class="bg-blue-700 text-white text-sm px-4 py-2 rounded hover:bg-blue-800">Join now</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex gap-8">

            {{-- SIDEBAR FILTER --}}
            <aside class="hidden lg:block w-64 shrink-0">
                <form method="GET" action="{{ route('courses.index') }}" id="filterForm">
                    {{-- Search (mobile) --}}
                    <input type="hidden" name="search" value="{{ request('search') }}">

                    {{-- Filter by Level --}}
                    <div class="bg-white rounded-lg border border-gray-200 p-4 mb-4">
                        <h3 class="font-semibold text-gray-800 mb-3">Level</h3>
                        @foreach($levels as $level)
                        <label class="flex items-center gap-2 mb-2 cursor-pointer">
                            <input type="radio"
                                   name="level"
                                   value="{{ $level }}"
                                   {{ request('level') == $level ? 'checked' : '' }}
                                   onchange="document.getElementById('filterForm').submit()"
                                   class="text-blue-600">
                            <span class="text-sm text-gray-700">{{ $level }}</span>
                        </label>
                        @endforeach
                        @if(request('level'))
                        <a href="{{ route('courses.index', request()->except('level')) }}"
                           class="text-xs text-blue-600 hover:underline mt-1 block">
                            Clear filter
                        </a>
                        @endif
                    </div>

                    {{-- Filter by Topic --}}
                    <div class="bg-white rounded-lg border border-gray-200 p-4">
                        <h3 class="font-semibold text-gray-800 mb-3">Topic</h3>
                        <div class="max-h-64 overflow-y-auto space-y-2">
                            @foreach($topics->take(20) as $topic)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio"
                                       name="topic"
                                       value="{{ $topic->slug }}"
                                       {{ request('topic') == $topic->slug ? 'checked' : '' }}
                                       onchange="document.getElementById('filterForm').submit()"
                                       class="text-blue-600">
                                <span class="text-sm text-gray-700">{{ $topic->nama }}</span>
                                <span class="text-xs text-gray-400 ml-auto">{{ $topic->courses_count }}</span>
                            </label>
                            @endforeach
                        </div>
                        @if(request('topic'))
                        <a href="{{ route('courses.index', request()->except('topic')) }}"
                           class="text-xs text-blue-600 hover:underline mt-2 block">
                            Clear filter
                        </a>
                        @endif
                    </div>
                </form>
            </aside>

            {{-- MAIN CONTENT --}}
            <main class="flex-1">

                {{-- Header + Sort --}}
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">
                            @if(request('search'))
                                Results for "{{ request('search') }}"
                            @else
                                All Courses
                            @endif
                        </h1>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ number_format($courses->total()) }} courses
                        </p>
                    </div>

                    {{-- Sort --}}
                    <form method="GET" action="{{ route('courses.index') }}">
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <input type="hidden" name="topic" value="{{ request('topic') }}">
                        <input type="hidden" name="level" value="{{ request('level') }}">
                        <select name="sort"
                                onchange="this.form.submit()"
                                class="border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="rating"   {{ request('sort','rating') == 'rating'   ? 'selected' : '' }}>Top Rated</option>
                            <option value="popular"  {{ request('sort') == 'popular'  ? 'selected' : '' }}>Most Popular</option>
                            <option value="newest"   {{ request('sort') == 'newest'   ? 'selected' : '' }}>Newest</option>
                            <option value="duration" {{ request('sort') == 'duration' ? 'selected' : '' }}>Shortest</option>
                        </select>
                    </form>
                </div>

                {{-- Course Grid --}}
                @if($courses->isEmpty())
                    <div class="text-center py-16">
                        <p class="text-gray-400 text-lg">No courses found.</p>
                        <a href="{{ route('courses.index') }}" class="text-blue-600 text-sm hover:underline mt-2 block">
                            Clear all filters
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        @foreach($courses as $course)
                        <a href="{{ route('courses.show', $course->slug) }}"
                           class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition block">
                            {{-- Thumbnail --}}
                            <div class="bg-gradient-to-br from-blue-500 to-blue-700 h-36 flex items-center justify-center">
                                <span class="text-white text-4xl">📚</span>
                            </div>
                            {{-- Info --}}
                            <div class="p-4">
                                <p class="text-xs text-gray-400 uppercase mb-1">
                                    {{ $course->topic->nama ?? '-' }}
                                </p>
                                <h3 class="font-semibold text-sm text-gray-800 mb-2 line-clamp-2">
                                    {{ $course->judul }}
                                </h3>
                                {{-- Instructor --}}
                                @if($course->instructors->isNotEmpty())
                                <p class="text-xs text-gray-500 mb-2">
                                    {{ $course->instructors->first()->nama }}
                                </p>
                                @endif
                                {{-- Rating --}}
                                <div class="flex items-center gap-1 mb-2">
                                    <span class="text-yellow-500 text-xs">★</span>
                                    <span class="text-xs font-semibold">{{ $course->rating }}</span>
                                    <span class="text-xs text-gray-400">
                                        ({{ number_format($course->jumlah_learner) }})
                                    </span>
                                </div>
                                {{-- Level + Duration --}}
                                <div class="flex justify-between items-center">
                                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">
                                        {{ $course->level }}
                                    </span>
                                    <span class="text-xs text-gray-400">{{ $course->durasi }}</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $courses->links() }}
                    </div>
                @endif

            </main>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-gray-400 py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center gap-2 mb-4">
                <div class="bg-blue-700 text-white font-bold px-2 py-1 rounded text-sm">in</div>
                <span class="font-semibold text-white">Learning</span>
            </div>
            <p class="text-sm">© {{ date('Y') }} LinkedIn Learning Clone. Tugas SBD.</p>
        </div>
    </footer>

</body>
</html>
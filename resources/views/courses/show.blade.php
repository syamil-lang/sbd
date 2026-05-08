{{-- resources/views/courses/show.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->judul }} — LinkedIn Learning</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
        details[open] .chevron { transform: rotate(180deg); }
        .chevron { transition: transform 0.2s; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <div class="bg-blue-700 text-white font-bold px-2 py-1 rounded text-sm">in</div>
                        <span class="font-semibold text-gray-800">Learning</span>
                    </a>
                    <span class="text-gray-300">›</span>
                    <a href="{{ route('courses.index') }}" class="text-sm text-gray-500 hover:text-blue-600">Courses</a>
                    <span class="text-gray-300">›</span>
                    <span class="text-sm text-gray-700 line-clamp-2 max-w-xs">{{ $course->judul }}</span>
                </div>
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

    {{-- HERO --}}
    <div class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col lg:flex-row gap-8">

                {{-- Left: Course Info --}}
                <div class="flex-1">
                    {{-- Topic badge --}}
                    <a href="{{ route('courses.index', ['topic' => $course->topic->slug ?? '']) }}"
                       class="text-blue-400 text-xs uppercase font-semibold tracking-wider hover:underline">
                        {{ $course->topic->nama ?? 'General' }}
                    </a>

                    {{-- Title --}}
                    <h1 class="text-3xl font-bold mt-2 mb-4 leading-tight">
                        {{ $course->judul }}
                    </h1>

                    {{-- Description --}}
                    <p class="text-gray-300 text-sm leading-relaxed mb-6 max-w-2xl line-clamp-3">
                        {{ $course->deskripsi }}
                    </p>

                    {{-- Meta --}}
                    <div class="flex flex-wrap gap-4 text-sm text-gray-300 mb-6">
                        <span class="flex items-center gap-1">
                            ⭐ <span class="text-yellow-400 font-bold">{{ $course->rating }}</span>
                            <span class="text-gray-400">({{ number_format($course->jumlah_learner) }} learners)</span>
                        </span>
                        <span>⏱ {{ $course->durasi }}</span>
                        <span>📊 {{ $course->level }}</span>
                        @if($course->tanggal_rilis)
                            <span>📅 {{ $course->tanggal_rilis->format('M Y') }}</span>
                        @endif
                    </div>

                    {{-- Instructors --}}
                    @if($course->instructors->isNotEmpty())
                    <div class="flex items-center gap-3">
                        @foreach($course->instructors as $instructor)
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-sm font-bold">
                                {{ strtoupper(substr($instructor->nama, 0, 1)) }}
                            </div>
                            <span class="text-sm text-gray-300">{{ $instructor->nama }}</span>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- Right: Enroll Card --}}
                <div class="lg:w-80 shrink-0">
                    <div class="bg-white text-gray-800 rounded-lg overflow-hidden shadow-xl">
                        {{-- Thumbnail --}}
                        <div class="bg-gradient-to-br from-blue-500 to-blue-700 h-44 flex items-center justify-center">
                            <span class="text-white text-6xl">📚</span>
                        </div>
                        <div class="p-5">
                            @auth
                                <button class="w-full bg-blue-700 text-white font-semibold py-3 rounded-lg hover:bg-blue-800 transition mb-3">
                                    Start Course
                                </button>
                            @else
                                <a href="{{ route('register') }}"
                                   class="block w-full bg-blue-700 text-white font-semibold py-3 rounded-lg hover:bg-blue-800 transition mb-3 text-center">
                                    Start for free
                                </a>
                                <p class="text-xs text-gray-500 text-center mb-3">Already a member?
                                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Sign in</a>
                                </p>
                            @endauth

                            {{-- Course includes --}}
                            @if($course->includes->isNotEmpty())
                            <div class="border-t pt-4">
                                <p class="text-sm font-semibold text-gray-700 mb-2">This course includes:</p>
                                <ul class="space-y-2">
                                    @foreach($course->includes as $include)
                                    <li class="flex items-center gap-2 text-xs text-gray-600">
                                        <span class="text-green-500">✓</span>
                                        {{ $include->item }}
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            {{-- Skills --}}
                            @if($course->skills->isNotEmpty())
                            <div class="border-t pt-4 mt-4">
                                <p class="text-sm font-semibold text-gray-700 mb-2">Skills you'll gain:</p>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($course->skills->take(6) as $skill)
                                    <span class="bg-blue-50 text-blue-700 text-xs px-2 py-1 rounded-full">
                                        {{ $skill->nama }}
                                    </span>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- Left: Chapters & Videos --}}
            <div class="flex-1">

                {{-- About --}}
                <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
                    <h2 class="text-xl font-bold mb-4">About this course</h2>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        {{ $course->deskripsi ?? 'No description available.' }}
                    </p>
                </div>

                {{-- Course Content --}}
                <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold">Course content</h2>
                        <span class="text-sm text-gray-500">
                            {{ $course->chapters->count() }} chapters •
                            {{ $course->chapters->sum(fn($c) => $c->videos->count()) }} videos •
                            {{ $course->durasi }}
                        </span>
                    </div>

                    {{-- Chapters --}}
                    <div class="space-y-2">
                        @forelse($course->chapters as $chapter)
                        <details class="border border-gray-200 rounded-lg overflow-hidden" {{ $loop->first ? 'open' : '' }}>
                            <summary class="flex justify-between items-center p-4 bg-gray-50 cursor-pointer hover:bg-gray-100">
                                <div class="flex items-center gap-3">
                                    <span class="text-blue-600 font-bold text-sm w-6">{{ $chapter->urutan }}</span>
                                    <span class="font-medium text-sm text-gray-800">{{ $chapter->judul }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs text-gray-400">{{ $chapter->jumlah_video }} videos</span>
                                    <svg class="chevron w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </summary>
                            <div class="divide-y divide-gray-100">
                                @forelse($chapter->videos as $video)
                                <div class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 transition group">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0
                                        {{ $video->is_preview ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                                        @if($video->tipe === 'video')
                                            ▶
                                        @elseif($video->tipe === 'audio')
                                            🎵
                                        @else
                                            📄
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm text-gray-700 truncate group-hover:text-blue-700">
                                            {{ $video->judul }}
                                        </p>
                                        @if($video->is_preview)
                                        <span class="text-xs text-green-600 font-medium">Preview</span>
                                        @endif
                                    </div>
                                    <span class="text-xs text-gray-400 shrink-0">{{ $video->durasi }}</span>
                                </div>
                                @empty
                                <div class="px-4 py-3 text-xs text-gray-400">No videos in this chapter.</div>
                                @endforelse
                            </div>
                        </details>
                        @empty
                        <p class="text-gray-400 text-sm text-center py-4">No chapters available.</p>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- Right: Instructor Info --}}
            <div class="lg:w-80 shrink-0">
                @if($course->instructors->isNotEmpty())
                <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
                    <h3 class="font-bold text-gray-800 mb-4">Instructor</h3>
                    @foreach($course->instructors as $instructor)
                    <div class="flex items-start gap-3 mb-4 last:mb-0">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white font-bold text-lg shrink-0">
                            {{ strtoupper(substr($instructor->nama, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-sm text-gray-800">{{ $instructor->nama }}</p>
                            @if($instructor->headline)
                            <p class="text-xs text-gray-500 mt-1">{{ $instructor->headline }}</p>
                            @endif
                            <div class="flex gap-3 mt-2 text-xs text-gray-400">
                                <span>👥 {{ number_format($instructor->jumlah_learner) }} learners</span>
                                <span>📚 {{ $instructor->jumlah_course }} courses</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                {{-- Related courses --}}
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Related courses</h3>
                    @php
                        $related = \App\Models\Course::where('topic_id', $course->topic_id)
                                    ->where('id', '!=', $course->id)
                                    ->orderBy('rating', 'desc')
                                    ->take(4)
                                    ->get();
                    @endphp
                    <div class="space-y-3">
                        @forelse($related as $rel)
                        <a href="{{ route('courses.show', $rel->slug) }}"
                           class="flex gap-3 group hover:bg-gray-50 rounded-lg p-2 -mx-2 transition">
                            <div class="w-12 h-12 rounded bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center shrink-0">
                                <span class="text-white text-lg">📚</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-medium text-gray-800 line-clamp-2 group-hover:text-blue-700">
                                    {{ $rel->judul }}
                                </p>
                                <div class="flex items-center gap-1 mt-1">
                                    <span class="text-yellow-400 text-xs">★</span>
                                    <span class="text-xs text-gray-500">{{ $rel->rating }}</span>
                                </div>
                            </div>
                        </a>
                        @empty
                        <p class="text-xs text-gray-400">No related courses.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-gray-400 py-8 mt-4">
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

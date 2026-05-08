{{-- resources/views/admin/dashboard.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800">
                    Selamat datang, Admin {{ auth()->user()->name }}! 🛠️
                </h3>
                <p class="text-gray-500 mt-1">Kelola seluruh konten platform dari sini.</p>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-3xl font-bold text-blue-600">
                        {{ \App\Models\User::count() }}
                    </p>
                    <p class="text-gray-500 mt-1">Total Users</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-3xl font-bold text-green-600">
                        {{ \App\Models\Course::count() }}
                    </p>
                    <p class="text-gray-500 mt-1">Total Courses</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-3xl font-bold text-yellow-600">
                        {{ \App\Models\Instructor::count() }}
                    </p>
                    <p class="text-gray-500 mt-1">Total Instruktur</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-3xl font-bold text-purple-600">
                        {{ \App\Models\Enrollment::count() }}
                    </p>
                    <p class="text-gray-500 mt-1">Total Enrollment</p>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h4 class="font-semibold text-gray-800 mb-4">Menu Admin</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="#" class="block p-4 bg-blue-50 rounded-lg text-center hover:bg-blue-100">
                        <p class="font-medium text-blue-700">👥 Users</p>
                    </a>
                    <a href="#" class="block p-4 bg-green-50 rounded-lg text-center hover:bg-green-100">
                        <p class="font-medium text-green-700">📚 Courses</p>
                    </a>
                    <a href="#" class="block p-4 bg-yellow-50 rounded-lg text-center hover:bg-yellow-100">
                        <p class="font-medium text-yellow-700">🏷️ Topics</p>
                    </a>
                    <a href="#" class="block p-4 bg-purple-50 rounded-lg text-center hover:bg-purple-100">
                        <p class="font-medium text-purple-700">📊 Reports</p>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
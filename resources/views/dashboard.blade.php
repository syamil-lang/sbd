{{-- resources/views/dashboard.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Learning Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800">
                    Selamat datang, {{ auth()->user()->name }}! 👋
                </h3>
                <p class="text-gray-500 mt-1">Lanjutkan belajar dari mana kamu tinggalkan.</p>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-3xl font-bold text-blue-600">0</p>
                    <p class="text-gray-500 mt-1">Course Diikuti</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-3xl font-bold text-green-600">0</p>
                    <p class="text-gray-500 mt-1">Course Selesai</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-3xl font-bold text-purple-600">0</p>
                    <p class="text-gray-500 mt-1">Sertifikat</p>
                </div>
            </div>

            {{-- My Courses --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h4 class="font-semibold text-gray-800 mb-4">Course Saya</h4>
                <p class="text-gray-400 text-sm">Belum ada course yang diikuti.</p>
            </div>

        </div>
    </div>
</x-app-layout>
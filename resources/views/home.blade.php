<x-layout title="Beranda">
    <div class="py-12 px-4 mx-auto max-w-screen-xl text-center lg:py-16">
        <h1 class="mb-4 text-4xl font-extrabold tracking-tight leading-none text-gray-900 md:text-5xl lg:text-6xl">
            Sistem Informasi Sekolah
        </h1>
        <p class="mb-8 text-lg font-normal text-gray-500 lg:text-xl sm:px-16 lg:px-48">
            Platform digital untuk manajemen data siswa, guru, dan akademik secara terintegrasi dan transparan.
        </p>
        
        <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0">
            <a href="{{ route('public.student') }}" class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
                Lihat Data Siswa
                <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                </svg>
            </a>
            <a href="{{ route('public.teacher') }}" class="inline-flex justify-center items-center py-3 px-5 sm:ms-4 text-base font-medium text-center text-gray-900 rounded-lg border border-gray-300 hover:bg-gray-100 focus:ring-4 focus:ring-gray-100">
                Lihat Data Guru
            </a>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-3">
            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">{{ \App\Models\Student::count() }}</h5>
                <p class="font-normal text-gray-700">Total Siswa</p>
            </div>
            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">{{ \App\Models\Teacher::count() }}</h5>
                <p class="font-normal text-gray-700">Total Guru</p>
            </div>
            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">{{ \App\Models\Classroom::count() }}</h5>
                <p class="font-normal text-gray-700">Total Kelas</p>
            </div>
        </div>
    </div>
</x-layout>
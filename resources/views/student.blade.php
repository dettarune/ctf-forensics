<x-layout title="Data Siswa">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Siswa</h2>
        <p class="text-gray-500">Data siswa aktif tahun ajaran ini.</p>
    </div>

    <form action="{{ route('public.student') }}" method="GET" class="mb-4">
        <div class="relative w-full max-w-md">
            <input type="text" name="search" value="{{ request('search') }}" 
                class="block w-full p-3 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500" 
                placeholder="Cari nama siswa...">
            <button type="submit" class="absolute top-0 end-0 p-3 text-sm font-medium h-full text-white bg-blue-700 rounded-e-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300">
                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
            </button>
        </div>
    </form>

    <div class="relative overflow-x-auto border border-gray-200 sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-600">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 font-semibold">No</th>
                    <th class="px-6 py-4 font-semibold">Nama Lengkap</th>
                    <th class="px-6 py-4 font-semibold">Kelas</th>
                    <th class="px-6 py-4 font-semibold">Gender</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $index => $student)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $students->firstItem() + $index }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $student->nama }}</td>
                    <td class="px-6 py-4">
                        <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded border border-gray-500">
                            {{ $student->classroom->name ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Data tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $students->links() }}
    </div>
</x-layout>
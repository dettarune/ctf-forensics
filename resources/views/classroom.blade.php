<x-layout title="Data Kelas">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Kelas</h2>
        <p class="text-gray-500">Rombongan belajar yang tersedia.</p>
    </div>

    <form action="{{ route('public.classroom') }}" method="GET" class="mb-4">
        <div class="relative w-full max-w-md">
            <input type="text" name="search" value="{{ request('search') }}" class="block w-full p-3 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50" placeholder="Cari kelas...">
            <button type="submit" class="absolute top-0 end-0 p-3 h-full text-white bg-blue-700 rounded-e-lg hover:bg-blue-800">Cari</button>
        </div>
    </form>

    <div class="relative overflow-x-auto border border-gray-200 sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-600">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Nama Kelas</th>
                    <th class="px-6 py-4 text-center">Jumlah Siswa</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($classrooms as $index => $c)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $classrooms->firstItem() + $index }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $c->name }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                            {{ $c->students_count ?? $c->students->count() }} Siswa
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="px-6 py-4 text-center">Data kosong.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $classrooms->links() }}</div>
</x-layout>
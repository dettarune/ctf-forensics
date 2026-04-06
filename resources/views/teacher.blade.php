<x-layout title="Data Guru">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Guru</h2>
        <p class="text-gray-500">Daftar pengajar dan mata pelajaran.</p>
    </div>

    <form action="{{ route('public.teacher') }}" method="GET" class="mb-4">
        <div class="relative w-full max-w-md">
            <input type="text" name="search" value="{{ request('search') }}" class="block w-full p-3 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50" placeholder="Cari guru...">
            <button type="submit" class="absolute top-0 end-0 p-3 h-full text-white bg-blue-700 rounded-e-lg hover:bg-blue-800">Cari</button>
        </div>
    </form>

    <div class="relative overflow-x-auto border border-gray-200 sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-600">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Nama Guru</th>
                    <th class="px-6 py-4">Mata Pelajaran</th>
                    <th class="px-6 py-4">Email</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teachers as $index => $t)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $teachers->firstItem() + $index }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $t->name }}</td>
                    <td class="px-6 py-4">
                        {{ $t->subject->name ?? 'Belum ada mapel' }}
                    </td>
                    <td class="px-6 py-4">{{ $t->email ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-4 text-center">Data kosong.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $teachers->links() }}</div>
</x-layout>
<x-admin.layout title="Data Kelas">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Daftar Kelas</h1>
            <p class="text-gray-500 mt-1">Kelola rombongan belajar siswa.</p>
        </div>
        
        <div class="flex w-full md:w-auto gap-2">
            <form action="{{ route('admin.classrooms.index') }}" method="GET" class="flex w-full md:w-auto gap-2">
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
                    placeholder="Cari kelas...">
                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2">
                    Cari
                </button>
            </form>

            <button data-modal-target="class-modal" data-modal-toggle="class-modal" class="text-white bg-green-600 hover:bg-green-700 font-medium rounded-lg text-sm px-5 py-2.5 whitespace-nowrap" type="button">
                + Tambah Kelas
            </button>
        </div>
    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-700 dark:text-gray-400">
            <thead class="text-xs text-white uppercase bg-gray-800 dark:bg-gray-700">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">Nama Kelas</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classrooms as $index => $c)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    <td class="px-6 py-4">{{ $classrooms->firstItem() + $index }}</td>
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{ $c->name }}
                    </th>
                    <td class="px-6 py-4 text-center">
                        <form action="{{ route('admin.classrooms.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus kelas ini?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="font-medium text-red-600 dark:text-red-500 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada data kelas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $classrooms->links() }}
    </div>

    <div id="class-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Tambah Kelas Baru</h3>
                    <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-toggle="class-modal">
                        ✕
                    </button>
                </div>
                <form class="p-4 md:p-5" id="formClass">
                    @csrf
                    <div class="grid gap-4 mb-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Kelas</label>
                            <input type="text" name="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="Contoh: X PPLG 1" required>
                        </div>
                    </div>
                    <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Simpan Data</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('formClass').addEventListener('submit', async function(e){
        e.preventDefault();
        let res = await fetch("{{ route('admin.classrooms.store') }}", {
            method: "POST", headers: {"X-CSRF-TOKEN": "{{ csrf_token() }}", "Accept": "application/json"}, body: new FormData(this)
        });
        if(res.ok) window.location.reload();
    });
    </script>
</x-admin.layout>
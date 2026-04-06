<x-admin.layout title="Guardian">

    <h3 class="text-2xl font-semibold mb-4">Guardians</h3>

    <div class="overflow-x-auto rounded-lg shadow-md">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Job</th>
                    <th class="px-6 py-3">Phone</th>
                    <th class="px-6 py-3">Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($guardians as $guardian)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">{{ $guardian['name'] }}</td>
                        <td class="px-6 py-4">{{ $guardian['job'] }}</td>
                        <td class="px-6 py-4">{{ $guardian['phone'] }}</td>
                        <td class="px-6 py-4">{{ $guardian['email'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-admin.layout>

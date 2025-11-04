<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Mata Kuliah') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if(Auth::check() && Auth::user()->role == 'admin')
                        <div class="flex flex-wrap gap-3 mb-6">
                            <a href="{{ route('matakuliah.showImportForm') }}"
                                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
                                Import Excel
                            </a>
                            <a href="{{ route('matakuliah.pdf') }}" target="_blank"
                                class="px-4 py-2 bg-sky-500 text-white rounded hover:bg-sky-600 transition">
                                Cetak PDF
                            </a>
                            <a href="{{ route('matakuliah.create') }}"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                                Tambah Mata Kuliah
                            </a>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="mb-4 p-3 bg-green-100 border border-green-300 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-300 rounded-lg">
                            <thead class="bg-gray-800 text-white">
                                <tr>
                                    <th class="px-4 py-2 text-left">No</th>
                                    <th class="px-4 py-2 text-left">Kode MK</th>
                                    <th class="px-4 py-2 text-left">Nama MK</th>
                                    <th class="px-4 py-2 text-left">SKS</th>
                                    <th class="px-4 py-2 text-left">Semester</th>
                                    @if(Auth::check() && Auth::user()->role == 'admin')
                                    <th class="px-4 py-2 text-left">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($mata_kuliahs as $mk)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-2">{{ $mk->kode_mk }}</td>
                                        <td class="px-4 py-2">{{ $mk->nama_mk }}</td>
                                        <td class="px-4 py-2">{{ $mk->sks }}</td>
                                        <td class="px-4 py-2">{{ $mk->semester }}</td>
                                        @if(Auth::check() && Auth::user()->role == 'admin')
                                        <td class="px-4 py-2">
                                            <a href="{{ route('matakuliah.edit', $mk->id) }}"
                                                class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-sm">
                                                Edit
                                            </a>
                                            <form onsubmit="return confirm('Yakin ingin menghapus data ini?');"
                                                action="{{ route('matakuliah.destroy', $mk->id) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm">
                                                        Hapus
                                                    </button>
                                            </form>
                                        </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center px-4 py-3 text-gray-500">
                                            Belum ada data.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

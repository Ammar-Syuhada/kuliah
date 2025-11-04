<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Dosen') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-700">Daftar Data Dosen</h3>
                        <div class="flex flex-wrap gap-3 mb-6">
                            @if(Auth::check() && Auth::user()->role == 'admin')
                                <a href="{{ route('dosen.pdf') }}" target="_blank"
                                    class="px-4 py-2 bg-sky-500 text-white rounded hover:bg-sky-600 transition">
                                    Cetak PDF
                                </a>
                                <a href="{{ route('dosen.create') }}" 
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                                    Tambah Dosen
                                </a>
                            @endif
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-left border border-gray-300">
                            <thead class="bg-gray-800 text-white">
                                <tr>
                                    <th class="p-3">No</th>
                                    <th class="p-3">Nama</th>
                                    <th class="p-3">NIDN</th>
                                    <th class="p-3">Jabatan</th>
                                    <th class="p-3">Email</th>
                                    <th class="p-3">Telepon</th>
                                    @if(Auth::check() && Auth::user()->role == 'admin')
                                    <th class="p-3">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($dosens as $dosen)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="p-3">{{ $loop->iteration }}</td>
                                        <td class="p-3">{{ $dosen->nama }}</td>
                                        <td class="p-3">{{ $dosen->nidn }}</td>
                                        <td class="p-3">{{ $dosen->jabatan }}</td>
                                        <td class="p-3">{{ $dosen->email }}</td>
                                        <td class="p-3">{{ $dosen->telepon }}</td>
                                        @if(Auth::check() && Auth::user()->role == 'admin')
                                        <td class="p-3 space-x-2">
                                                <a href="{{ route('dosen.edit', $dosen->id) }}" 
                                                   class="px-3 py-1 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 text-xs">
                                                    Edit
                                                </a>
                                                <form action="{{ route('dosen.destroy', $dosen->id) }}" method="POST" 
                                                      class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 text-xs">
                                                        Hapus
                                                    </button>
                                                </form>
                                        </td>
                                        @endif

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center p-3 text-gray-500">Belum ada data.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div> <!-- tutup p-6 -->
            </div> <!-- tutup bg-white -->
        </div>
    </div>
</x-app-layout>

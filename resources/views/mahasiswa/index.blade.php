<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if(Auth::check() && Auth::user()->role == 'admin')
                        <div class="flex flex-wrap gap-3 mb-6">
                            <a href="{{ route('mahasiswa.showImportForm') }}"
                                class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
                                Import dari Excel
                            </a>

                            <a href="{{ route('mahasiswa.pdf') }}" target="_blank"
                                class="px-4 py-2 bg-sky-500 text-white rounded hover:bg-sky-600 transition">
                                Cetak PDF
                            </a>

                            <a href="{{ route('mahasiswa.create') }}"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                                Tambah Mahasiswa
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
                                    <th class="px-4 py-2 text-left">Nama</th>
                                    <th class="px-4 py-2 text-left">NIM</th>
                                    <th class="px-4 py-2 text-left">Jenis Kelamin</th>
                                    <th class="px-4 py-2 text-left">Prodi</th>
                                    <th class="px-4 py-2 text-left">Angkatan</th>
                                    <th class="px-4 py-2 text-left">Tgl Lahir</th>
                                    @if(Auth::check() && Auth::user()->role == 'admin')
                                        <th class="px-4 py-2 text-left">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($mahasiswas as $mahasiswa)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-2">{{ $mahasiswa->nama }}</td>
                                        <td class="px-4 py-2">{{ $mahasiswa->nim }}</td>
                                        <td class="px-4 py-2">{{ $mahasiswa->jenis_kelamin }}</td>
                                        <td class="px-4 py-2">{{ $mahasiswa->prodi }}</td>
                                        <td class="px-4 py-2">{{ $mahasiswa->tahun_angkatan }}</td>
                                        <td class="px-4 py-2">{{ $mahasiswa->tanggal_lahir }}</td>

                                        @if(Auth::check() && Auth::user()->role == 'admin')
                                            <td class="px-4 py-2">
                                                <form onsubmit="return confirm('Apakah anda yakin ingin menghapus?');"
                                                    action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}" method="POST"
                                                    class="inline">
                                                    <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}"
                                                        class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-sm">
                                                        Edit
                                                    </a>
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
                                        <td colspan="8" class="text-center px-4 py-3 text-gray-500">
                                            Belum ada data mahasiswa.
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
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Ruang Kuliah') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Kontainer putih seperti halaman lain --}}
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg p-8">

                {{-- Header halaman dan tombol aksi --}}
                <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-6 gap-3">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                        Daftar Ruang Kuliah
                    </h3>

                    @if(Auth::check() && Auth::user()->role == 'admin')
                    <div class="flex space-x-3">
                        <a href="{{ route('ruang_kuliah.pdf') }}" target="_blank"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md shadow transition">
                            Cetak PDF
                        </a>
                        <a href="{{ route('ruang_kuliah.create') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow transition">
                            Tambah Ruang
                        </a>
                    </div>
                    @endif
                </div>

                {{-- Pesan sukses --}}
                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 dark:bg-green-800 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-200 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Grid daftar ruang kuliah --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($ruangKuliahs as $ruang)
                        <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg overflow-hidden shadow hover:shadow-md transition">
                            
                            {{-- Gambar ruangan - BARIS INI YANG DIUBAH --}}
                            @if ($ruang->foto_ruangan)
                                <img src="{{ asset('storage/' . $ruang->foto_ruangan) }}" 
                                     alt="Foto {{ $ruang->nama_ruangan }}" 
                                     class="w-full h-48 object-cover">
                            @else
                                <img src="https://via.placeholder.com/400x250.png?text=Tidak+Ada+Gambar" 
                                     alt="Tidak ada gambar" 
                                     class="w-full h-48 object-cover">
                            @endif

                            {{-- Isi kartu --}}
                            <div class="p-4">
                                <h5 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $ruang->nama_ruangan }}
                                </h5>
                                <p class="text-sm text-gray-600 dark:text-gray-300">
                                    {{ $ruang->kode_ruangan }}
                                </p>
                            </div>

                            {{-- Tombol aksi --}}
                            @if(Auth::check() && Auth::user()->role == 'admin')
                            <div class="flex justify-between items-center px-4 pb-4">
                                <a href="{{ route('ruang_kuliah.edit', $ruang->id) }}" 
                                   class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md text-sm shadow">
                                    Edit
                                </a>

                                <form onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')" 
                                      action="{{ route('ruang_kuliah.destroy', $ruang->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded-md text-sm shadow">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-full">
                            <div class="text-center py-10 text-gray-500 dark:text-gray-300">
                                Belum ada data ruang kuliah.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
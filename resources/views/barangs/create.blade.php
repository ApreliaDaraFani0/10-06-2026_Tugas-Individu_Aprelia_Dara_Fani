<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Barang') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <form action="{{ route('barangs.store') }}" method="POST">
                        @csrf

                        {{-- Nama Barang --}}
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Nama Barang</label>
                            <input type="text" name="nama_barang" value="{{ old('nama_barang') }}"
                                    class="w-full border rounded px-3 py-2"
                                    placeholder="Contoh: Rich Gold Label"
                                    required>
                                @error('nama _barang')
                                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                @enderror
                        </div>

                        {{-- Spesifikasi --}}
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Spesifikasi</label>
                            <input type="text" name="spesifikasi" value="{{ old('spesifikasi') }}"
                                    class="w-full border rounded px-3 py-2"
                                    placeholder="Contoh: Non-Dairy Whipping Cream"
                                    required>
                            @error('spesifikasi')
                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Harga --}}
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Harga</label>
                            <input type="number" name="harga" value="{{ old('harga') }}"
                                    class="w-full border rounded px-3 py-2"
                                    placeholder="Contoh: 83000"
                                    required>
                            @error('harga')
                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- kategori --}}
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Kategori</label>
                            <select name="kategori" 
                                class="w-full border rounded px-3 py-2">
                                <option value=" ">-- Pilih Kategori --</option>
                                <option value="Whipping Cream">Whipping Cream</option>
                                <option value="Susu">Susu</option>
                                <option value="Tepung">Tepung</option>
                            </select>
                            @error('kategori')
                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="flex gap-2">
                            <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Simpan    
                            </button>

                            <a href="{{ route('users.index') }}"
                                class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</x-app-layout>

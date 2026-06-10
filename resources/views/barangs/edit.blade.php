<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Barang') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <form action="{{ route('barangs.update', $barang->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block font-medium mb-1">Nama Barang</label>
                            <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}"
                                    class="w-full border rounded px-3 py-2">
                                @error('nama_barang')
                                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium mb-1">Spesifikasi</label>
                            <input type="text" name="spesifikasi" value="{{ old('spesifikasi', $barang->spesifikasi) }}"
                                    class="w-full border rounded px-3 py-2">
                            @error('spesifikasi')
                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                         <div class="mb-4">
                            <label class="block font-medium mb-1">Harga</label>
                            <input type="number" name="harga" value="{{ old('harga', $barang->harga) }}"
                                    class="w-full border rounded px-3 py-2">
                            @error('harga')
                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="mb-4">
                            <label class="block font-medium mb-1">Kategori</label>
                            <select name="kategori" class="w-full border rounded px-3 py-2">

                                <option value="">-- Pilih Kategori --</option>

                                <option value="Whipping Cream" 
                                {{ $barang->kategori == 'Whipping Cream' ? 'selected' : '' }}>
                                Whipping Cream
                                </option>

                                <option value="Susu" 
                                {{ $barang->kategori == 'Susu' ? 'selected' : '' }}>
                                Susu
                                </option>

                                <option value="Tepung" 
                                {{ $barang->kategori == 'Tepung' ? 'selected' : '' }}>
                                Tepung
                                </option>
        
                            </select>
                            @error('kategori')
                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Update    
                            </button>

                            <a href="{{ route('barangs.index') }}"
                                class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</x-app-layout>


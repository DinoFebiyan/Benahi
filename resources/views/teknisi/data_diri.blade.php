<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Data Diri Teknisi
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="max-w-2xl bg-white shadow rounded-lg p-6">
            @if(session('success'))
                <div class="p-4 mb-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('teknisi.updateDataDiri') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="font-medium text-sm text-gray-700">Nama Lengkap</label>
                    <input type="text" name="nama" 
                           value="{{ old('nama', $teknisi->nama) }}" 
                           class="w-full border-gray-300 rounded mt-1" required>
                </div>

                <div>
                    <label class="font-medium text-sm text-gray-700">Nama PT / Perusahaan</label>
                    <input type="text" name="pt" 
                           value="{{ old('pt', $teknisi->pt) }}" 
                           class="w-full border-gray-300 rounded mt-1" placeholder="Contoh: PT Benahi Solusi Utama">
                </div>

                <div>
                    <label class="font-medium text-sm text-gray-700">Email</label>
                    <input type="email" name="email" 
                           value="{{ old('email', $teknisi->email) }}" 
                           class="w-full border-gray-300 bg-gray-100 rounded mt-1" readonly>
                </div>

                <div>
                    <label class="font-medium text-sm text-gray-700">No HP / Telepon</label>
                    <input type="text" name="telepon" 
                           value="{{ old('telepon', $teknisi->telepon) }}" 
                           class="w-full border-gray-300 rounded mt-1">
                </div>

                <div>
                    <label class="font-medium text-sm text-gray-700">Alamat</label>
                    <textarea name="alamat" class="w-full border-gray-300 rounded mt-1" rows="2" placeholder="Alamat operasional teknisi...">{{ old('alamat', $teknisi->alamat) }}</textarea>
                </div>

                <div>
                    <label class="font-medium text-sm text-gray-700">Kategori</label>
                    <input type="text" name="kategori" 
                           value="{{ old('kategori', $teknisi->kategori) }}" 
                           class="w-full border-gray-300 rounded mt-1">
                </div>

                <div>
                    <label class="font-medium text-sm text-gray-700">Keahlian</label>
                    <textarea name="keahlian" class="w-full border-gray-300 rounded mt-1" rows="2">{{ old('keahlian', $teknisi->keahlian) }}</textarea>
                </div>

                <div>
                    <label class="font-medium text-sm text-gray-700">Deskripsi / CV</label>
                    <textarea name="deskripsi" class="w-full border-gray-300 rounded mt-1" rows="3">{{ old('deskripsi', $teknisi->deskripsi) }}</textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" 
                        class="px-5 py-2 bg-blue-600 text-white rounded font-medium hover:bg-blue-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

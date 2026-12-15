<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Detail Teknisi & Profil
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Profil Teknisi -->
                <div class="bg-white shadow rounded-lg p-6 text-center space-y-3">
                    <img src="{{ $teknisi->foto ?: asset('images/profil.png') }}" 
                         class="mx-auto rounded-full object-cover border-4 border-blue-100" style="width:120px;height:120px;">
                    <h4 class="font-bold text-xl text-blue-900">{{ $teknisi->nama }}</h4>
                    <p class="text-orange-600 font-semibold text-sm">{{ $teknisi->pt ?: 'PT Benahi Mitra Utama' }}</p>
                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded-full font-medium">{{ $teknisi->kategori }}</span>
                    <p class="text-yellow-500 font-bold">⭐ {{ $teknisi->rating }} <span class="text-gray-500 text-sm font-normal">({{ $teknisi->jumlah_rating }} ulasan)</span></p>
                    <div class="text-sm text-gray-600 text-left space-y-1 pt-2 border-t">
                        <p><strong>Pengalaman:</strong> {{ $teknisi->pengalaman_tahun }} tahun</p>
                        <p><strong>No HP:</strong> {{ $teknisi->telepon ?: '-' }}</p>
                        <p><strong>Alamat:</strong> {{ $teknisi->alamat ?: '-' }}</p>
                    </div>
                </div>

                <!-- CV / Tentang & Keahlian -->
                <div class="md:col-span-2 bg-white shadow rounded-lg p-6 space-y-4">
                    <div>
                        <h3 class="text-lg font-semibold text-blue-600 mb-2">Tentang Teknisi</h3>
                        <p class="text-gray-700 leading-relaxed">{{ $teknisi->deskripsi ?: $teknisi->cv }}</p>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-blue-600 mb-2">Keahlian Utama</h3>
                        <p class="text-gray-700">{{ $teknisi->keahlian }}</p>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-blue-600 mb-2">Ulasan Pelanggan</h3>
                        @php
                            $reviews = \App\Models\Rating::where('teknisi_id', $teknisi->id)->with('user')->latest()->get();
                        @endphp
                        @if($reviews->count() > 0)
                            <div class="space-y-3 max-h-60 overflow-y-auto pr-2">
                                @foreach($reviews as $rev)
                                    <div class="bg-gray-50 p-3 rounded border text-sm">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="font-semibold text-gray-800">{{ $rev->user->name ?? 'Pengguna' }}</span>
                                            <span class="text-yellow-500">⭐ {{ $rev->rating }} / 5</span>
                                        </div>
                                        <p class="text-gray-600">{{ $rev->komentar ?: 'Tanpa komentar' }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-gray-500">Belum ada ulasan untuk teknisi ini.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Form Pemesanan -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-blue-600 mb-4">Form Pemesanan Jasa Teknisi</h3>
                <form action="{{ route('user.orderTeknisi', $teknisi->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Nama Pemesan</label>
                            <input type="text" class="border rounded px-3 py-2 w-full mt-1" name="nama_pemesan" value="{{ auth()->user()->name ?? '' }}" required>
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Nama Barang yang Rusak</label>
                            <input type="text" name="nama_barang" class="border rounded px-3 py-2 w-full mt-1" placeholder="Contoh: AC Sharp / Laptop ASUS" required>
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Alamat Lengkap Lokasi Servis</label>
                        <textarea name="alamat" class="border rounded px-3 py-2 w-full mt-1" rows="2" placeholder="Masukkan alamat lengkap..." required></textarea>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Detail Kerusakan</label>
                        <textarea name="detail_kerusakan" class="border rounded px-3 py-2 w-full mt-1" rows="3" placeholder="Jelaskan kendala atau kerusakan perangkat..." required></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Tanggal Servis</label>
                            <input type="date" name="tanggal_servis" min="{{ date('Y-m-d') }}" class="border rounded px-3 py-2 w-full mt-1" required>
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="border rounded px-3 py-2 w-full mt-1">
                                <option value="COD">COD (Bayar di Tempat)</option>
                                <option value="Transfer">Transfer Bank</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded font-medium hover:bg-blue-700 transition">
                            Pesan Teknisi Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

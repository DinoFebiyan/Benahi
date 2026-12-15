<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Detail Pesanan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg p-6 space-y-4">
                <h3 class="text-lg font-semibold mb-4 text-blue-600">Informasi Pesanan</h3>

                <p><strong>Teknisi:</strong> {{ $order->teknisi->nama ?? '-' }} (PT: {{ $order->teknisi->pt ?? '-' }})</p>
                <p><strong>Nama Barang:</strong> {{ $order->nama_barang }}</p>
                <p><strong>Detail Kerusakan:</strong> {{ $order->detail_kerusakan }}</p>
                <p><strong>Tanggal Servis:</strong> {{ \Carbon\Carbon::parse($order->tanggal_servis)->format('d M Y') }}</p>
                <p><strong>Metode Pembayaran:</strong> {{ $order->metode_pembayaran }}</p>
                <p><strong>Total Bayar:</strong> Rp{{ number_format($order->total_bayar ?? 0, 0, ',', '.') }}</p>
                <p><strong>Status Pesanan:</strong> 
                    <span class="font-semibold px-2 py-1 rounded text-sm
                        @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($order->status == 'diterima') bg-blue-100 text-blue-800
                        @elseif($order->status == 'selesai') bg-green-100 text-green-800
                        @elseif($order->status == 'ditolak') bg-red-100 text-red-800
                        @elseif($order->status == 'kadaluarsa') bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </p>
                <p><strong>Status Pembayaran:</strong>
                    @if($order->payment && $order->payment->status === 'paid')
                        <span class="text-green-600 font-semibold">Sudah Dibayar</span>
                    @elseif($order->payment && $order->payment->status === 'cod')
                        <span class="text-yellow-600 font-semibold">Bayar di Tempat (COD)</span>
                    @else
                        <span class="text-red-600 font-semibold">Belum Dibayar</span>
                    @endif
                </p>
                <p><strong>Dibuat Pada:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y H:i') }}</p>

                @if($order->status === 'selesai')
                    <div class="mt-6 border-t pt-6">
                        <h4 class="text-md font-semibold mb-3 text-orange-600">Beri Rating & Ulasan untuk Teknisi</h4>
                        @php
                            $existingRating = \App\Models\Rating::where('user_id', auth()->id())->where('teknisi_id', $order->teknisi_id)->first();
                        @endphp
                        @if($existingRating)
                            <div class="bg-gray-50 p-4 rounded border">
                                <p class="text-yellow-500 font-semibold">⭐ {{ $existingRating->rating }} / 5</p>
                                <p class="text-gray-700 mt-1">{{ $existingRating->komentar ?: 'Tidak ada komentar' }}</p>
                                <p class="text-xs text-gray-500 mt-2">Ulasan Anda telah dikirim.</p>
                            </div>
                        @else
                            <form action="{{ route('user.orderRating', $order->id) }}" method="POST" class="space-y-3">
                                @csrf
                                <div>
                                    <label class="block text-sm font-medium">Rating (1 - 5 Bintang)</label>
                                    <select name="rating" class="border rounded px-3 py-2 w-full" required>
                                        <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Baik)</option>
                                        <option value="4">⭐⭐⭐⭐ (4 - Baik)</option>
                                        <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                                        <option value="2">⭐⭐ (2 - Kurang)</option>
                                        <option value="1">⭐ (1 - Sangat Kurang)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Komentar / Ulasan</label>
                                    <textarea name="komentar" rows="3" class="border rounded px-3 py-2 w-full" placeholder="Bagikan pengalaman servis Anda..."></textarea>
                                </div>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium">Kirim Rating</button>
                            </form>
                        @endif
                    </div>
                @endif

                <div class="mt-6 pt-4 border-t">
                    <a href="{{ route('user.orders') }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium">
                        Kembali ke Pesanan Saya
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

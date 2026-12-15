<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Detail Pesanan</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Detail Servis</h3>

                @if (session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="space-y-2 mb-6">
                    <p><strong>Nama Pemesan:</strong> {{ $order->nama_pemesan }}</p>
                    <p><strong>Nama Barang Rusak:</strong> {{ $order->nama_barang }}</p>
                    <p><strong>Detail Kerusakan:</strong> {{ $order->detail_kerusakan }}</p>
                    <p><strong>Alamat:</strong> {{ $order->alamat }}</p>
                    <p><strong>Metode Pembayaran:</strong> {{ $order->metode_pembayaran }}</p>
                    <p><strong>Tanggal Servis:</strong> {{ $order->tanggal_servis ? \Carbon\Carbon::parse($order->tanggal_servis)->format('d M Y') : '-' }}</p>
                    <p><strong>Total Bayar:</strong> Rp{{ number_format($order->total_bayar ?? 0, 0, ',', '.') }}</p>
                    <p><strong>Status:</strong> 
                        <span class="font-semibold px-2 py-0.5 rounded text-xs
                            @if(strtolower($order->status)=='selesai') bg-green-100 text-green-800
                            @elseif(strtolower($order->status)=='diterima') bg-blue-100 text-blue-800
                            @elseif(strtolower($order->status)=='ditolak' || strtolower($order->status)=='kadaluarsa') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                    <p><strong>Status Pembayaran:</strong>
                        @if($order->payment && $order->payment->status === 'paid')
                            <span class="text-green-600 font-semibold">Sudah Dibayar</span>
                        @elseif($order->payment && $order->payment->status === 'cod')
                            <span class="text-yellow-600 font-semibold">Bayar di Tempat (COD)</span>
                        @else
                            <span class="text-gray-600 font-semibold">{{ ucfirst($order->payment->status ?? 'Belum Dibayar') }}</span>
                        @endif
                    </p>
                </div>

                @php $status = strtolower($order->status); @endphp

                @if($status === 'pending' || $status === 'menunggu')
                    <form action="{{ route('teknisi.updateOrder', $order->id) }}" method="POST" class="mt-4 border-t pt-4">
                        @csrf
                        @method('PUT')

                        <label for="total_bayar" class="block font-semibold mb-1">Tetapkan Total Harga Servis</label>
                        <input type="number" name="total_bayar" id="total_bayar" value="{{ old('total_bayar', $order->total_bayar) }}" class="border rounded px-3 py-2 w-full mb-4" required min="1000">

                        <div class="flex gap-4">
                            <button name="action" value="accepted" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 font-medium">Diterima</button>
                            <button name="action" value="rejected" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 font-medium">Ditolak</button>
                        </div>
                    </form>
                @elseif($status === 'diterima' || $status === 'diproses')
                    <form action="{{ route('teknisi.updateOrder', $order->id) }}" method="POST" class="mt-4 border-t pt-4">
                        @csrf
                        @method('PUT')

                        <div class="flex gap-4">
                            <button name="action" value="selesai" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 font-medium">
                                Tandai Selesai
                            </button>
                        </div>

                        {{-- Catatan khusus COD --}}
                        @if($order->metode_pembayaran === 'COD')
                            <div class="mt-3 text-sm text-gray-600 border-t pt-3">
                                <strong>Catatan:</strong> Pastikan pembayaran telah dilakukan sebelum Anda melakukan konfirmasi penyelesaian.
                                Jika metode pembayaran adalah <span class="font-semibold">COD</span>, pastikan Anda sudah menerima pembayaran
                                dengan nominal yang telah disepakati.
                            </div>
                        @endif
                    </form>
                @elseif($status === 'selesai')
                    <div class="mt-4 border-t pt-4 text-green-700 font-semibold">
                        Pesanan ini telah selesai dikerjakan.
                    </div>
                @else
                    <div class="mt-4 border-t pt-4 text-red-600 font-semibold">
                        Pesanan ini telah {{ ucfirst($status) }}.
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

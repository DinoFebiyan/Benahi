<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Riwayat Pengerjaan Servis</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-4">
                @forelse($orders as $order)
                    <div class="border rounded-lg bg-white shadow p-4 flex justify-between items-center">
                        <div>
                            <p class="font-semibold text-lg text-blue-900">{{ $order->nama_barang }}</p>
                            <p class="text-gray-600"><strong>Pemesan:</strong> {{ $order->nama_pemesan }}</p>
                            <p class="text-gray-600"><strong>Kerusakan:</strong> {{ $order->detail_kerusakan }}</p>
                            <p class="text-gray-600"><strong>Tanggal Servis:</strong> {{ \Carbon\Carbon::parse($order->tanggal_servis)->format('d M Y') }}</p>
                            <p class="text-gray-600"><strong>Status:</strong> 
                                <span class="font-semibold px-2 py-0.5 rounded text-xs
                                    @if($order->status=='selesai') bg-green-100 text-green-800
                                    @elseif($order->status=='kadaluarsa') bg-gray-100 text-gray-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </p>
                            <p class="text-gray-600"><strong>Total:</strong> Rp{{ number_format($order->total_bayar ?? 0,0,',','.') }}</p>
                        </div>
                        <a href="{{ route('teknisi.order.show', $order->id) }}" 
                           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium">
                            Detail
                        </a>
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
                        Belum ada riwayat pengerjaan servis.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

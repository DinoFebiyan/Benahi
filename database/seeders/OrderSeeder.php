<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Teknisi;
use App\Models\User;
use App\Models\Payment;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'pengguna')->first();
        if (!$user) {
            $user = User::create([
                'name' => 'Arief Pelanggan',
                'email' => 'arief@benahi.com',
                'password' => bcrypt('password123'),
                'role' => 'pengguna',
                'email_verified_at' => now(),
            ]);
        }

        $andi = Teknisi::where('email', 'andi.pratama@benahi.com')->first();
        if (!$andi) {
            $andi = Teknisi::first();
        }

        if ($andi && $user) {
            // Hapus pesanan lama khusus Andi Pratama agar data bersih dan sesuai jumlah yang diminta
            Order::where('teknisi_id', $andi->id)->delete();

            // 1. Laporan Masuk (pending) - 2 data dengan tanggal minggu depan
            Order::create([
                'user_id' => $user->id,
                'teknisi_id' => $andi->id,
                'nama_pemesan' => 'Budi Santoso',
                'alamat' => 'Jl. Merdeka No. 10, Jakarta Pusat',
                'nama_barang' => 'Laptop ASUS ROG',
                'detail_kerusakan' => 'Laptop sering blue screen saat buka aplikasi berat',
                'metode_pembayaran' => 'COD',
                'status' => 'pending',
                'tanggal_servis' => Carbon::now()->addDays(6)->toDateString(),
                'total_bayar' => 150000,
            ]);

            Order::create([
                'user_id' => $user->id,
                'teknisi_id' => $andi->id,
                'nama_pemesan' => 'Siti Rahma',
                'alamat' => 'Jl. Sudirman No. 45, Jakarta Selatan',
                'nama_barang' => 'Printer Epson L3110',
                'detail_kerusakan' => 'Printer macet total dan hasil cetak bergaris putih',
                'metode_pembayaran' => 'Transfer',
                'status' => 'pending',
                'tanggal_servis' => Carbon::now()->addDays(8)->toDateString(),
                'total_bayar' => 200000,
            ]);

            // 2. Menunggu Pengerjaan / Diterima (diterima) - 2 data dengan tanggal minggu depan
            $ord1 = Order::create([
                'user_id' => $user->id,
                'teknisi_id' => $andi->id,
                'nama_pemesan' => 'Joko Widodo',
                'alamat' => 'Jl. MH Thamrin No. 12, Jakarta Pusat',
                'nama_barang' => 'Monitor LG 24 inch',
                'detail_kerusakan' => 'Layar bergaris vertikal dan kedap-kedip',
                'metode_pembayaran' => 'Transfer',
                'status' => 'diterima',
                'tanggal_servis' => Carbon::now()->addDays(5)->toDateString(),
                'total_bayar' => 250000,
            ]);
            Payment::create([
                'order_id' => $ord1->id,
                'amount' => 250000,
                'payment_method' => 'Transfer',
                'status' => 'paid',
                'transaction_id' => 'TRX-' . uniqid()
            ]);

            $ord2 = Order::create([
                'user_id' => $user->id,
                'teknisi_id' => $andi->id,
                'nama_pemesan' => 'Maya Indira',
                'alamat' => 'Jl. Gatot Subroto No. 88, Jakarta Selatan',
                'nama_barang' => 'CPU Desktop Custom',
                'detail_kerusakan' => 'Power supply tidak menyala sama sekali',
                'metode_pembayaran' => 'COD',
                'status' => 'diterima',
                'tanggal_servis' => Carbon::now()->addDays(7)->toDateString(),
                'total_bayar' => 300000,
            ]);
            Payment::create([
                'order_id' => $ord2->id,
                'amount' => 300000,
                'payment_method' => 'COD',
                'status' => 'paid',
                'transaction_id' => 'TRX-' . uniqid()
            ]);

            // 3. Selesai (selesai) - 2 data dengan tanggal di masa lalu
            $ord3 = Order::create([
                'user_id' => $user->id,
                'teknisi_id' => $andi->id,
                'nama_pemesan' => 'Arief Rahman',
                'alamat' => 'Jl. HR Rasuna Said No. 5, Jakarta Selatan',
                'nama_barang' => 'Laptop Lenovo ThinkPad',
                'detail_kerusakan' => 'Ganti keyboard laptop yang error dan macet',
                'metode_pembayaran' => 'COD',
                'status' => 'selesai',
                'tanggal_servis' => Carbon::now()->subDays(5)->toDateString(),
                'total_bayar' => 350000,
            ]);
            Payment::create([
                'order_id' => $ord3->id,
                'amount' => 350000,
                'payment_method' => 'COD',
                'status' => 'paid',
                'transaction_id' => 'TRX-' . uniqid()
            ]);

            $ord4 = Order::create([
                'user_id' => $user->id,
                'teknisi_id' => $andi->id,
                'nama_pemesan' => 'Dewi Lestari',
                'alamat' => 'Jl. Senopati No. 22, Jakarta Selatan',
                'nama_barang' => 'MacBook Pro 2019',
                'detail_kerusakan' => 'Baterai cepat habis dan servis pembersihan kipas',
                'metode_pembayaran' => 'Transfer',
                'status' => 'selesai',
                'tanggal_servis' => Carbon::now()->subDays(12)->toDateString(),
                'total_bayar' => 500000,
            ]);
            Payment::create([
                'order_id' => $ord4->id,
                'amount' => 500000,
                'payment_method' => 'Transfer',
                'status' => 'paid',
                'transaction_id' => 'TRX-' . uniqid()
            ]);
        }
    }
}

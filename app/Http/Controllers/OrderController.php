<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Teknisi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlacedMail;
use App\Models\Payment;
use App\Models\Rating;

class OrderController extends Controller
{
    public function store(Request $request, $teknisiId)
    {
        $request->validate([
            'nama_pemesan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nama_barang' => 'required|string',
            'detail_kerusakan' => 'required|string',
            'metode_pembayaran' => 'required|in:COD,Transfer,E-Wallet',
            'tanggal_servis' => 'required|date|after_or_equal:today',
        ]);

        $teknisi = Teknisi::findOrFail($teknisiId);

        $order = Order::create([
            'user_id' => Auth::id(),
            'teknisi_id' => $teknisi->id,
            'nama_pemesan' => $request->nama_pemesan,
            'alamat' => $request->alamat,
            'nama_barang' => $request->nama_barang,
            'detail_kerusakan' => $request->detail_kerusakan,
            'metode_pembayaran' => $request->metode_pembayaran,
            'tanggal_servis' => $request->tanggal_servis,
            'status' => 'pending',
        ]);

        if ($request->metode_pembayaran === 'COD') {
            Payment::create([
                'order_id' => $order->id,
                'amount' => 0, // bisa diisi nanti oleh teknisi
                'payment_method' => 'COD',
                'status' => 'cod',
                'transaction_id' => uniqid('TRX-')
            ]);
        }

        // Kirim email ke teknisi
        Mail::to($teknisi->email)->send(new OrderPlacedMail($order));

        // Redirect ke dashboard pengguna
    return redirect()->route('pengguna.dashboard')->with('success', 'Pesanan berhasil dibuat.');
    }

    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('teknisi')
            ->latest()
            ->paginate(10);

        return view('pengguna.pesanan', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['teknisi', 'payment'])->findOrFail($id);
        return view('pengguna.detail', compact('order'));
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function storeRating(Request $request, $orderId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string',
        ]);

        $order = Order::findOrFail($orderId);
        if ($order->user_id !== Auth::id() || $order->status !== 'selesai') {
            abort(403, 'Aksi tidak diizinkan.');
        }

        Rating::updateOrCreate(
            ['user_id' => Auth::id(), 'teknisi_id' => $order->teknisi_id],
            [
                'rating' => $request->rating,
                'komentar' => $request->komentar,
            ]
        );

        $teknisi = $order->teknisi;
        if ($teknisi) {
            $teknisi->recalculateRating();
            $teknisi->save();
        }

        return back()->with('success', 'Rating dan ulasan berhasil disimpan.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;

class UserController extends Controller
{
    public function jasaIndex()
    {
        $services = Service::where('aktif', true)->get();
        return view('user.jasa', compact('services'));
    }

    public function dashboard()
    {
        $user     = Auth::user();
        $bookings = Booking::where('user_id', $user->id)->latest()->take(5)->get();
        return view('user.dashboard', compact('user', 'bookings'));
    }

    public function bookingIndex()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with(['service'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('user.booking.index', compact('bookings'));
    }

    public function bookingCreate()
    {
        $services = Service::where('aktif', true)->get();
        return view('user.booking.create', compact('services'));
    }



    public function bookingStore(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'tanggal_booking' => 'required|date|after_or_equal:today',
            'jenis_elektronik' => 'required|in:Smartphone,Laptop',
            'merk' => 'required|string',
            'merk_lainnya' => 'nullable|string',
            'keluhan' => 'nullable|string',
        ]);

        // Dapatkan service
        $service = Service::findOrFail($request->service_id);
        
        // Tentukan merk
        $merk = $request->merk;
        if ($request->merk === 'Lainnya' && $request->filled('merk_lainnya')) {
            $merk = $request->merk_lainnya;
        }

        // Buat booking
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'service_id' => $request->service_id,
            'tanggal_booking' => $request->tanggal_booking,
            'jenis_elektronik' => $request->jenis_elektronik,
            'merk' => $merk,
            'keluhan' => $request->keluhan,
            'status' => 'pending',
        ]);

        // Buat transaksi dummy
        $kodeTransaksi = 'TRX-' . date('Ymd') . '-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT);
        
        Transaksi::create([
            'booking_id' => $booking->id,
            'kode_transaksi' => $kodeTransaksi,
            'total_harga' => $service->harga,
            'status_pembayaran' => 'pending',
            'metode_pembayaran' => null,
            'tanggal_bayar' => null,
        ]);

        return redirect()->route('user.booking.show', $booking->id)
            ->with('success', 'Booking berhasil dibuat! Silakan lakukan pembayaran.');
    }

    public function bookingShow(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);
        return view('user.booking.show', compact('booking'));
    }

    public function bookingSertifikat(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);
        abort_if($booking->status !== 'selesai', 404, 'Sertifikat hanya tersedia untuk booking yang sudah selesai.');
        return view('user.booking.sertifikat', compact('booking'));
    }

    public function bookingCancel(Booking $booking)    {
        abort_if($booking->user_id !== Auth::id(), 403);
        abort_if($booking->status !== 'menunggu', 400, 'Booking tidak bisa dibatalkan.');

        $booking->update(['status' => 'dibatalkan']);
        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    public function showPembayaran($id)
    {
        $booking = Booking::with(['service', 'transaksi'])->findOrFail($id);
        
        // Pastikan booking milik user yang login
        if ($booking->user_id != Auth::id()) {
            abort(403);
        }
        
        $transaksi = $booking->transaksi;
        
        return view('user.pembayaran', compact('booking', 'transaksi'));
    }

    public function prosesPembayaran(Request $request, $id)
    {
        $booking = Booking::with('transaksi')->findOrFail($id);
        
        if ($booking->user_id != Auth::id()) {
            abort(403);
        }
        
        $request->validate([
            'metode' => 'required|in:cash,transfer,qris'
        ]);
        
        // Update transaksi
        $booking->transaksi->update([
            'status_pembayaran' => 'paid',
            'metode_pembayaran' => $request->metode,
            'tanggal_bayar' => now(),
        ]);
        
        // Update status booking menjadi confirmed
        $booking->update(['status' => 'confirmed']);
        
        return redirect()->route('user.booking.show', $booking->id)
            ->with('success', 'Pembayaran berhasil! Booking Anda telah dikonfirmasi.');
    }
}

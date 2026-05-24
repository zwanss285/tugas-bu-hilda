<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class TeknisiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:teknisi');
    }

    public function dashboard()
    {
        // Ambil booking yang ditugaskan ke teknisi ini
        $bookings = Booking::with(['user', 'service'])
            ->where('teknisi_id', Auth::id())
            ->orWhereNull('teknisi_id')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Hitung statistik untuk teknisi ini
        $totalBookings = Booking::where('teknisi_id', Auth::id())->count();
        $pendingBookings = Booking::where('teknisi_id', Auth::id())->where('status', 'pending')->count();
        $confirmedBookings = Booking::where('teknisi_id', Auth::id())->where('status', 'confirmed')->count();
        $processingBookings = Booking::where('teknisi_id', Auth::id())->where('status', 'processing')->count();
        $completedBookings = Booking::where('teknisi_id', Auth::id())->where('status', 'completed')->count();
        $cancelledBookings = Booking::where('teknisi_id', Auth::id())->where('status', 'cancelled')->count();
        
        return view('teknisi.dashboard', compact(
            'bookings',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'processingBookings',
            'completedBookings',
            'cancelledBookings'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        
        if ($booking->teknisi_id != null && $booking->teknisi_id != Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke booking ini.');
        }
        
        if ($booking->teknisi_id == null) {
            $booking->teknisi_id = Auth::id();
        }
        
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,completed,cancelled'
        ]);
        
        $booking->update(['status' => $request->status]);
        
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }
        
        return back()->with('success', 'Status booking berhasil diupdate');
    }
}
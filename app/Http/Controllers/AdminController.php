<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\Service;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistik untuk dashboard
        $stats = [
            'total_booking' => Booking::count(),
            'total_pelanggan' => User::where('role', 'user')->count(),
            'total_teknisi' => User::where('role', 'teknisi')->count(), // Ganti dari mekanik ke teknisi jika perlu
            'total_service' => Service::count(),
            'total_transaksi' => Transaksi::count(),
            'menunggu' => Booking::where('status', 'pending')->count(),
            'diproses' => Booking::where('status', 'processing')->count(),
            'selesai' => Booking::where('status', 'completed')->count(),
            'pendapatan' => Transaksi::where('status_pembayaran', 'paid')->sum('total_harga'),
        ];
        
        // Booking terbaru
        $bookingTerbaru = Booking::with(['user', 'service'])
            ->latest()
            ->take(10)
            ->get();
        
        return view('admin.dashboard', compact('stats', 'bookingTerbaru'));
    }

    public function bookingIndex()
    {
        // Ganti 'mekanik' menjadi 'teknisi'
        $bookings  = Booking::with('user', 'service', 'teknisi')->latest()->get();  // Ubah dari 'mekanik'
        $teknisi   = User::where('role', 'teknisi')->get();  // Ubah dari 'mekanik'
        
        return view('admin.booking.index', compact('bookings', 'teknisi'));
    }

    public function bookingAssign(Request $request, Booking $booking)
    {
        // Ganti 'mekanik_id' menjadi 'teknisi_id'
        $request->validate(['teknisi_id' => 'required|exists:users,id']);  // Ubah dari mekanik_id
        
        // Ganti 'mekanik_id' menjadi 'teknisi_id' dan 'diproses' menjadi 'processing'
        $booking->update([
            'teknisi_id' => $request->teknisi_id,  // Ubah dari mekanik_id
            'status' => 'processing'  // Ubah dari 'diproses'
        ]);
        
        return back()->with('success', 'Booking berhasil ditugaskan ke teknisi');
    }

    // Ganti mekanikIndex menjadi teknisiIndex
    public function teknisiIndex()
    {
        $teknisi = User::where('role', 'teknisi')
            ->withCount('tugasTeknisi')  // Pastikan relasi ini ada di model User
            ->latest()
            ->get();
        
        return view('admin.teknisi.index', compact('teknisi'));
    }

    // Ganti mekanikStore menjadi teknisiStore
    public function teknisiStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:5',
            'telepon' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'telepon' => $request->telepon,
            'role' => 'teknisi',  // Ubah dari 'mekanik'
        ]);

        return redirect()->route('admin.teknisi')->with('success', 'Teknisi berhasil ditambahkan');
    }

    // Ganti mekanikDestroy menjadi teknisiDestroy
    public function teknisiDestroy(User $user)
    {
        abort_if($user->role !== 'teknisi', 403);  // Ubah dari mekanik
        
        $user->delete();
        return back()->with('success', 'Teknisi berhasil dihapus');
    }

    // Method lain yang sudah ada...
    public function barangIndex()
    {
        $barangs = Barang::orderBy('created_at', 'desc')->get();
        
        return view('admin.barang.index', compact('barangs'));
    }

    public function barangStore(Request $request)
    {
        // Debug: cek data yang masuk (hapus setelah berhasil)
        // dd($request->all());
        
        // Validasi
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|max:50|unique:barangs,kode_barang',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:20',
            'harga' => 'required|numeric|min:0',
        ]);

        // Simpan data
        Barang::create([
            'nama_barang' => $request->nama_barang,
            'kode_barang' => $request->kode_barang,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
            'harga' => $request->harga,
        ]);

        return redirect()->route('admin.barang')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function barangUpdate(Request $request, $id)
    {
        // Cari barang berdasarkan ID
        $barang = Barang::findOrFail($id);
        
        // Validasi data
        $request->validate([
            'kode_barang' => 'required|string|max:50|unique:barangs,kode_barang,' . $id,
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:20',
            'harga' => 'required|numeric|min:0',
        ]);

        // Update data
        $barang->update([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
            'harga' => $request->harga,
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('admin.barang')->with('success', 'Barang berhasil diupdate!');
    }

    public function barangDestroy($id)
    {
        // Cari barang berdasarkan ID
        $barang = Barang::findOrFail($id);
        
        // Hapus data
        $barang->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('admin.barang')->with('success', 'Barang berhasil dihapus!');
    }

    public function pelangganIndex()
    {
        $pelanggans = User::where('role', 'user')
            ->withCount('bookings')  // Menghitung jumlah booking
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.pelanggan.index', compact('pelanggans'));
    }

    public function transaksiIndex()
    {
        $transaksis = Transaksi::with(['booking.user', 'booking.service'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function transaksiLunas(Transaksi $transaksi)
    {
        $transaksi->update([
            'status_pembayaran' => 'paid',
            'tanggal_bayar' => now(),
            'metode_pembayaran' => 'cash'
        ]);
        
        return back()->with('success', 'Transaksi ditandai lunas');
    }
}
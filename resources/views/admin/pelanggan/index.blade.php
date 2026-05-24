@extends('layouts.main')
@section('title', 'Data Pelanggan')
@section('content')

<div class="page-title">Data Pelanggan</div>

<div class="card">
    @if(isset($pelanggans) && $pelanggans->count() > 0)
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Total Booking</th>
                    <th>Bergabung</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pelanggans as $p)
                <tr>
                    <td><strong>{{ $p->name }}</strong></td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->telepon ?? '-' }}</td>
                    <td>{{ $p->alamat ?? '-' }}</td>
                    <td>{{ $p->bookings_count ?? 0 }}</td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p style="color:#888; text-align: center; padding: 40px;">Belum ada pelanggan terdaftar.</p>
    @endif
</div>

<style>
.table {
    width: 100%;
    border-collapse: collapse;
}
.table th,
.table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}
.table th {
    background: #f8f9fa;
    color: black;
    font-weight: 600;
}
</style>

@endsection
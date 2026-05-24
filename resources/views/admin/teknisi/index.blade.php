@extends('layouts.main')
@section('title', 'Kelola Teknisi')
@section('content')

<div class="page-title">Kelola Teknisi</div>

<div style="margin-bottom:16px;">
    <button onclick="openModal('modal-tambah')" class="btn btn-primary">+ Tambah Teknisi</button>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Total Tugas</th>
                <th>Bergabung</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($teknisi as $t)  <!-- Ganti dari $mekaniks menjadi $teknisi -->
        <tr>
            <td><strong>{{ $t->name }}</strong></td>
            <td>{{ $t->email }}</td>
            <td>{{ $t->telepon ?? '-' }}</td>
            <td>{{ $t->tugas_teknisi_count ?? 0 }}</td>  <!-- Ganti dari tugas_mekanik_count -->
            <td>{{ $t->created_at->format('d/m/Y') }}</td>
            <td>
                <form method="POST" action="{{ route('admin.teknisi.destroy', $t) }}" onsubmit="return confirm('Hapus teknisi ini?')">  <!-- Ganti route -->
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Tambah Teknisi -->
<div id="modal-tambah" class="modal-overlay">
    <div class="modal-box">
        <button class="modal-close" onclick="closeModal('modal-tambah')">&times;</button>
        <div class="modal-title">Tambah Teknisi</div>
        <form method="POST" action="{{ route('admin.teknisi.store') }}">  <!-- Ganti route -->
            @csrf
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Telepon</label>
                <input type="text" name="telepon" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>

<style>
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
}
.modal-box {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    border-radius: 12px;
    padding: 24px;
    width: 90%;
    max-width: 500px;
}
.modal-close {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 24px;
    cursor: pointer;
    background: none;
    border: none;
}
.modal-title {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 20px;
}
</style>

<script>
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
}
function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}
</script>

@endsection
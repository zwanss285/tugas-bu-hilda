@extends('layouts.main')
@section('title', 'Jenis Service')
@section('content')
<div class="page-title">Jenis Service</div>
<div style="margin-bottom:16px;">
    <button onclick="openModal('modal-tambah')" class="btn btn-primary">+ Tambah Service</button>
</div>
<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nama Service</th>
                <th>Harga</th>
                <th>Estimasi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($services as $s)
            <tr>
                <td>
                    @if($s->foto && file_exists(public_path($s->foto)))
                        <img src="{{ $s->foto }}" alt="{{ $s->nama_service }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                    @else
                        <div style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #999;">No img</div>
                    @endif
                </td>
                <td>
                    <strong>{{ $s->nama_service }}</strong><br>
                    <small style="color:#888;">{{ $s->deskripsi ?? 'Tidak ada deskripsi' }}</small>
                </td>
                <td>Rp {{ number_format($s->harga,0,',','.') }}</td>
                <td>{{ $s->estimasi_jam }} jam</td>
                <td>
                    <span class="badge {{ $s->aktif ? 'badge-selesai' : 'badge-dibatalkan' }}">
                        {{ $s->aktif ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td style="display:flex;gap:6px;">
                    <button onclick="openModal('edit-{{ $s->id }}')" class="btn btn-warning btn-sm">Edit</button>
                    <form method="POST" action="{{ route('admin.service.destroy', $s) }}" onsubmit="return confirm('Hapus service ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Tambah dengan Upload Foto -->
<div id="modal-tambah" class="modal-overlay">
    <div class="modal-box" style="max-width: 600px;">
        <button class="modal-close" onclick="closeModal('modal-tambah')">&times;</button>
        <div class="modal-title">Tambah Service</div>
        <form method="POST" action="{{ route('admin.service.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Nama Service</label>
                <input type="text" name="nama_service" class="form-control" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Estimasi (jam)</label>
                    <input type="number" name="estimasi_jam" class="form-control" value="1" required>
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="2"></textarea>
            </div>
            <div class="form-group">
                <label>Foto Service</label>
                <input type="file" name="foto" class="form-control" accept="image/*" onchange="previewImage(this, 'preview-tambah')">
                <div id="preview-tambah" style="margin-top: 10px;"></div>
                <small style="color: #666;">Format: JPG, PNG, GIF (Max 2MB)</small>
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" name="aktif" value="1" checked> Aktifkan Service
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>

<!-- Modal Edit dengan Upload Foto -->
@foreach($services as $s)
<div id="edit-{{ $s->id }}" class="modal-overlay">
    <div class="modal-box" style="max-width: 600px;">
        <button class="modal-close" onclick="closeModal('edit-{{ $s->id }}')">&times;</button>
        <div class="modal-title">Edit Service</div>
        <form method="POST" action="{{ route('admin.service.update', $s) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Nama Service</label>
                <input type="text" name="nama_service" class="form-control" value="{{ $s->nama_service }}" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control" value="{{ $s->harga }}" required>
                </div>
                <div class="form-group">
                    <label>Estimasi (jam)</label>
                    <input type="number" name="estimasi_jam" class="form-control" value="{{ $s->estimasi_jam }}" required>
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="2">{{ $s->deskripsi }}</textarea>
            </div>
            <div class="form-group">
                <label>Foto Saat Ini</label>
                @if($s->foto && file_exists(public_path($s->foto)))
                    <div style="margin: 10px 0;">
                        <img src="{{ $s->foto }}" alt="{{ $s->nama_service }}" style="width: 100px; height: 80px; object-fit: cover; border-radius: 8px;">
                        <br>
                        <label style="margin-top: 5px; display: inline-block;">
                            <input type="checkbox" name="hapus_foto" value="1"> Hapus foto ini
                        </label>
                    </div>
                @else
                    <p style="color: #999; margin: 10px 0;">Belum ada foto</p>
                @endif
            </div>
            <div class="form-group">
                <label>Ganti Foto Baru (opsional)</label>
                <input type="file" name="foto" class="form-control" accept="image/*" onchange="previewImage(this, 'preview-edit-{{ $s->id }}')">
                <div id="preview-edit-{{ $s->id }}" style="margin-top: 10px;"></div>
                <small style="color: #666;">Format: JPG, PNG, GIF (Max 2MB)</small>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="aktif" class="form-control">
                    <option value="1" {{ $s->aktif ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ !$s->aktif ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endforeach

<!-- JavaScript untuk preview foto dan modal -->
<script>
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).innerHTML = 
                '<img src="' + e.target.result + '" style="width: 100px; height: 80px; object-fit: cover; border-radius: 8px; border: 2px solid #198754;">';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        document.getElementById(previewId).innerHTML = '';
    }
}

// Tutup modal jika klik di luar modal
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.style.display = 'none';
    }
}
</script>

<style>
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-box {
    background: white;
    border-radius: 12px;
    padding: 24px;
    max-width: 90%;
    max-height: 90%;
    overflow-y: auto;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    position: relative;
}

.modal-close {
    position: absolute;
    top: 15px;
    right: 20px;
    background: none;
    border: none;
    font-size: 28px;
    cursor: pointer;
    color: #999;
}

.modal-close:hover {
    color: #000;
}

.modal-title {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 20px;
    color: #1a3c6e;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
}

.form-control {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.btn-sm {
    padding: 5px 10px;
    font-size: 0.85rem;
    border-radius: 6px;
    cursor: pointer;
}

table {
    width: 100%;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}
</style>
@endsection
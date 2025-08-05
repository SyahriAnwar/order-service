<div class="mb-3">
    <label for="nama_ruangan" class="form-label">Nama Ruangan</label>
    <input type="text" name="nama_ruangan" class="form-control" value="{{ old('nama_ruangan', $booking->nama_ruangan ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="nama_pengguna" class="form-label">Nama Pengguna</label>
    <input type="text" name="nama_pengguna" class="form-control" value="{{ old('nama_pengguna', $booking->nama_pengguna ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="keperluan" class="form-label">Keperluan</label>
    <textarea name="keperluan" class="form-control" required>{{ old('keperluan', $booking->keperluan ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="mulai" class="form-label">Mulai</label>
    <input type="datetime-local" name="mulai" class="form-control" value="{{ old('mulai', isset($booking) ? date('Y-m-d\TH:i', strtotime($booking->mulai)) : '') }}" required>
</div>

<div class="mb-3">
    <label for="selesai" class="form-label">Selesai</label>
    <input type="datetime-local" name="selesai" class="form-control" value="{{ old('selesai', isset($booking) ? date('Y-m-d\TH:i', strtotime($booking->selesai)) : '') }}" required>
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="pending" {{ old('status', $booking->status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="approved" {{ old('status', $booking->status ?? '') == 'approved' ? 'selected' : '' }}>Disetujui</option>
        <option value="rejected" {{ old('status', $booking->status ?? '') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
    </select>
</div>

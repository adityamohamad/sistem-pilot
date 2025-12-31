@extends('pilot.jadwal.layout')

@section('content')
<div class="container mt-5">
    <!-- Header -->
    <div class="dashboard-header mb-4 text-center">
        <h3 class="fw-bold text-primary">🛫 Tambah Laporan Penerbangan</h3>
        <p class="text-muted">Isi laporan penerbangan setelah selesai bertugas.</p>
    </div>

    <!-- Form Laporan -->
    <div class="card p-4 shadow-sm border-0">
        <form action="{{ route('pilot.laporan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="jadwal_id" class="form-label fw-semibold">Pilih Jadwal Penerbangan</label>
                <select class="form-select" id="jadwal_id" name="jadwal_id" required {{ isset($selectedJadwal) ? 'readonly disabled' : '' }}>
                    <option value="">-- Pilih Jadwal --</option>
                    @foreach($jadwal as $j)
                    <option value="{{ $j->id }}"
                        {{ isset($selectedJadwal) && $selectedJadwal->id == $j->id ? 'selected' : '' }}>
                        {{ $j->kode_penerbangan }} - {{ $j->tujuan }}
                    </option>
                    @endforeach
                </select>
                @if(isset($selectedJadwal))
                <input type="hidden" name="jadwal_id" value="{{ $selectedJadwal->id }}">
                @endif
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label fw-semibold">Tanggal Penerbangan</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal"
                    value="{{ isset($selectedJadwal) ? \Carbon\Carbon::parse($selectedJadwal->waktu_berangkat)->format('Y-m-d') : '' }}"
                    required readonly>
            </div>

            <div class="mb-3">
                <label for="isi_laporan" class="form-label fw-semibold">Isi Laporan</label>
                <textarea class="form-control" id="isi_laporan" name="isi_laporan" rows="5"
                    placeholder="Tuliskan laporan penerbangan..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-send-fill me-1"></i> Simpan Laporan
            </button>
        </form>
    </div>

</div>
@endsection
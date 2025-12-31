@extends('pilot.layout')

@section('title', 'Dashboard')

@section('content')

@push('scripts')
<script src="{{ asset('js/pilot-dashboard.js') }}"></script>
@endpush


<!-- ✅ Dashboard Content -->
<div class="container mt-5">
    <div class="dashboard-header mb-4">
        <h3>👨‍✈️ Selamat Datang, <strong>{{ $pilot->nama }}</strong></h3>
        <p class="mb-0 text-muted">Berikut ringkasan akun dan aktivitas penerbangan Anda.</p>
    </div>

    <div class="row mt-4 g-4">
        <div class="col-md-4">
            <div class="card text-center p-4 shadow-sm border-0">
                <h5 class="fw-semibold mb-2 text-secondary">✈️ Total Jadwal</h5>
                <h1 class="text-primary fw-bold">{{ $totalJadwal }}</h1>
                <p class="text-muted">Total penerbangan yang Anda miliki</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center p-4 shadow-sm border-0">
                <h5 class="fw-semibold mb-2 text-secondary">🟢 Jadwal Aktif</h5>
                <h1 class="text-success fw-bold">{{ $jadwalAktif }}</h1>
                <p class="text-muted">Penerbangan yang sedang berjalan</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center p-4 shadow-sm border-0">
                <h5 class="fw-semibold mb-2 text-secondary">📅 Jadwal Mendatang</h5>
                <h1 class="text-warning fw-bold">
                    {{ \App\Models\JadwalPenerbangan::where('pilot_id', $pilot->id)->where('status', 'dijadwalkan')->count() }}
                </h1>
                <p class="text-muted">Penerbangan yang akan datang</p>
            </div>
        </div>
    </div>
</div>

@endsection
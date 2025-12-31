@extends('pilot.jadwal.layout')

@section('title', 'Jadwal Penerbangan')

@section('content')
<div class="container mt-5">
    <!-- Header -->
    <div class="dashboard-header mb-4 text-center">
        <h3 class="fw-bold text-primary">📋 Laporan Penerbangan Pilot</h3>
        <p class="text-muted">Daftar laporan penerbangan yang sudah diinput oleh pilot.</p>
    </div>

    <!-- Card Daftar Laporan -->
    <div class="card p-4 shadow-sm">

        @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Kode Penerbangan</th>
                        <th>Tujuan</th>
                        <th>Tanggal</th>
                        <th>Isi Laporan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->jadwal->kode_penerbangan ?? '-' }}</td>
                        <td>{{ $item->jadwal->tujuan ?? '-' }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                        <td>{{ $item->isi_laporan }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada laporan penerbangan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Toast Sambutan -->
<div id="toastMessage" class="toast-message">Data laporan berhasil dimuat!</div>
@endsection

@section('scripts')
<script>
    // Animasi toast saat halaman dibuka
    document.addEventListener('DOMContentLoaded', function() {
        const toast = document.getElementById('toastMessage');
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 3000);
    });
</script>
@if(session('success'))
@endif
@endsection
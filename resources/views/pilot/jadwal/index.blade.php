@extends('pilot.jadwal.layout')

@section('title', 'Jadwal Penerbangan')

@section('content')
<div class="container mt-5">
    <div class="dashboard-header text-center mb-4">
        <h3>✈️ Jadwal Penerbangan Pilot: {{ $pilot['nama'] ?? $pilot->nama }}</h3>
        <p class="text-muted mb-0">Berikut daftar jadwal penerbangan Anda</p>
    </div>

    @if ($jadwal->isEmpty())
    <div class="alert alert-info text-center shadow-sm p-4">
        <strong>Belum ada jadwal penerbangan</strong><br>
        Jadwal Anda akan ditampilkan di sini setelah ditetapkan oleh admin.
    </div>
    @else
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Penerbangan</th>
                            <th>Tujuan</th>
                            <th>Waktu Berangkat</th>
                            <th>Waktu Tiba</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwal as $index => $item)
                        <tr>
                            <td>{{ $jadwal->firstItem() + $index }}</td>
                            <td><strong>{{ $item->kode_penerbangan }}</strong></td>
                            <td>{{ $item->tujuan }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->waktu_berangkat)->format('d M Y, H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->waktu_tiba)->format('d M Y, H:i') }}</td>
                            <td>
                                @if ($item->status == 'berlangsung')
                                <span class="badge bg-success px-3 py-2 shadow-sm">Berlangsung</span>
                                @elseif ($item->status == 'dijadwalkan')
                                <span class="badge bg-warning text-dark px-3 py-2 shadow-sm">Dijadwalkan</span>
                                @else
                                <span class="badge bg-secondary px-3 py-2 shadow-sm">Selesai</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status == 'selesai')
                                <span class="badge bg-secondary px-3 py-2">Sudah Selesai</span>
                                @else
                                <form action="{{ route('pilot.jadwal.updateStatus', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                        <option value="dijadwalkan" {{ $item->status == 'dijadwalkan' ? 'selected' : '' }}>Dijadwalkan</option>
                                        <option value="berlangsung" {{ $item->status == 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                                        <option value="selesai" {{ $item->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div class="mt-3 d-flex justify-content-center">
        {{ $jadwal->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{-- Optional toast sambutan --}}
@if (session('success'))
<div id="toast" class="toast-message show">
    {{ session('success') }}
</div>

<script>
    setTimeout(() => {
        const toast = document.getElementById('toast');
        toast.classList.remove('show');
        toast.classList.add('hide');
    }, 3000);
</script>
@endif
@endsection
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalPenerbangan;
use App\Models\Laporan;

class PilotController extends Controller
{
    public function dashboard()
    {
        $pilot = session('user');

        if (!$pilot) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $pilotId = is_array($pilot) ? ($pilot['id'] ?? null) : ($pilot->id ?? null);

        if (!$pilotId) {
            return redirect('/login')->with('error', 'Data pilot tidak valid, silakan login ulang.');
        }

        $totalJadwal = JadwalPenerbangan::where('pilot_id', $pilotId)->count();

        $jadwalAktif = JadwalPenerbangan::where('pilot_id', $pilotId)
            ->whereRaw('LOWER(status) = ?', ['berlangsung'])
            ->count();

        $jadwalMendatang = JadwalPenerbangan::where('pilot_id', $pilotId)
            ->whereRaw('LOWER(status) = ?', ['dijadwalkan'])
            ->count();

        return view('pilot.dashboard', compact(
            'pilot',
            'totalJadwal',
            'jadwalAktif',
            'jadwalMendatang'
        ));
    }

    public function jadwal()
    {
        $pilot = session('user'); // ✅ ambil dari session

        if (!$pilot) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $jadwal = JadwalPenerbangan::where('pilot_id', $pilot->id)->paginate(10);

        return view('pilot.jadwal.index', compact('jadwal', 'pilot'));
    }

    public function updateStatus(Request $request, $id)
    {
        $jadwal = JadwalPenerbangan::findOrFail($id);
        $jadwal->status = $request->status;
        $jadwal->save();

        // Jika status selesai → langsung ke form tambah laporan
        if ($request->status === 'selesai') {
            return redirect()->route('pilot.laporan.create', ['jadwal_id' => $jadwal->id])
                ->with('success', 'Status penerbangan diubah ke selesai. Silakan isi laporan.');
        }

        return back()->with('success', 'Status penerbangan berhasil diperbarui.');
    }



    public function laporan()
    {
        $pilot = session('user');

        if (!$pilot) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil laporan milik pilot ini
        $laporan = \App\Models\Laporan::with(['pilot', 'jadwal'])
            ->where('pilot_id', $pilot->id)
            ->get();

        return view('pilot.laporan.index', compact('laporan', 'pilot'));
    }

    public function createLaporan($jadwal_id = null)
    {
        $pilot = session('user');

        if (!$pilot) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $jadwal = JadwalPenerbangan::where('pilot_id', $pilot->id)
            ->whereIn('status', ['aktif', 'selesai'])
            ->get();

        // Jika ada jadwal_id, ambil data jadwal tersebut
        $selectedJadwal = null;
        if ($jadwal_id) {
            $selectedJadwal = JadwalPenerbangan::find($jadwal_id);
        }

        return view('pilot.laporan.create', compact('jadwal', 'selectedJadwal'));
    }

    public function storeLaporan(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required',
            'isi_laporan' => 'required|string',
        ]);

        $pilot = session('user');

        Laporan::create([
            'pilot_id' => $pilot->id,
            'jadwal_id' => $request->jadwal_id,
            'isi_laporan' => $request->isi_laporan,
            'tanggal' => now(),
        ]);

        return redirect()->route('pilot.laporan')->with('success', 'Laporan penerbangan berhasil ditambahkan.');
    }
}

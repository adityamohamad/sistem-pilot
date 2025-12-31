<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Pilot;
use App\Models\JadwalPenerbangan;
use App\Models\Laporan;
use Barryvdh\DomPDF\Facade\Pdf; // pastikan sudah install barryvdh/laravel-dompdf

class AdminController extends Controller
{
    //------------------------------Dashboard Admin--------------------------------------------
    public function dashboard()
    {
        // Total semua pilot
        $totalPilots = Pilot::count();

        // Pilot pesawat aktif
        $activePlanePilots = \App\Models\Pilot::where('status', 'aktif')
            ->where('tipe_pilot', 'pesawat')
            ->count();

        // Pilot helikopter aktif
        $activeHeliPilots = \App\Models\Pilot::where('status', 'aktif')
            ->where('tipe_pilot', 'helikopter')
            ->count();

        // Pilot aktif & tidak aktif
        $activePilots = Pilot::where('status', 'aktif')->count();
        $inactivePilots = Pilot::where('status', 'tidak aktif')->count();

        // Pilot berdasarkan tipe
        $pilotPesawat = Pilot::where('tipe_pilot', 'pesawat')->count();
        $pilotHelikopter = Pilot::where('tipe_pilot', 'helikopter')->count();

        // Jumlah laporan menunggu verifikasi
        $laporanMenunggu = \App\Models\Laporan::where('status', 'menunggu')->count();

        // 📆 Ambil jadwal minggu ini (Senin - Minggu)
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        $jadwalMingguIni = \App\Models\jadwalPenerbangan::whereBetween('waktu_berangkat', [$startOfWeek, $endOfWeek])->get();
        $totalJadwalMingguIni = $jadwalMingguIni->count();

        return view('admin.dashboard', compact(
            'totalPilots',
            'activePilots',
            'inactivePilots',
            'pilotPesawat',
            'pilotHelikopter',
            'activePlanePilots',
            'activeHeliPilots',
            'laporanMenunggu',
            'totalJadwalMingguIni',
            'jadwalMingguIni'
        ));
    }



    //------------------------------End Dashboard Admin--------------------------------------------


    // ==============================
    // CRUD Pilot
    // ==============================

    public function indexPilot(Request $request)
    {
        // Ambil nilai filter dari form
        $search = $request->input('search');
        $status = $request->input('status');
        $lisensi = $request->input('jenis_lisensi');

        // Query dasar
        $query = Pilot::query();

        // Filter pencarian (nama/email/license)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('license_number', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($status) {
            $query->where('status', $status);
        }

        // Filter jenis lisensi
        if ($lisensi) {
            $query->where('jenis_lisensi', $lisensi);
        }

        if ($request->filled('tipe_pilot')) {
            $query->where('tipe_pilot', $request->tipe_pilot);
        }

        // Urutkan berdasarkan nama
        $pilots = $query->orderBy('nama', 'asc')->paginate(10);

        $pilots->appends($request->all());

        return view('admin.pilots.index', compact('pilots', 'search', 'status', 'lisensi'));
    }

    public function createPilot()
    {
        return view('admin.pilots.create');
    }

    public function storePilot(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pilots,email',
            'password' => 'required|string|min:6',
            'license_number' => 'required|string|max:50',
            'jenis_lisensi' => 'nullable|string|max:100',
            'status' => 'required|in:aktif,tidak aktif',
            'tipe_pilot' => 'required|in:pesawat,helikopter',
        ]);

        Pilot::create([
            'nama' => $validatedData['nama'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'license_number' => $validatedData['license_number'],
            'jenis_lisensi' => $validatedData['jenis_lisensi'],
            'status' => $validatedData['status'],
            'tipe_pilot' => $validatedData['tipe_pilot'],
        ]);

        return redirect()->route('admin.pilots.index')->with('success', '✅ Data pilot berhasil disimpan.');
    }

    public function editPilot($id)
    {
        $pilot = Pilot::findOrFail($id);
        return view('admin.pilots.edit', compact('pilot'));
    }

    public function updatePilot(Request $request, $id)
    {
        $pilot = Pilot::findOrFail($id);

        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pilots,email,' . $id,
            'license_number' => 'required|string|max:50',
            'jenis_lisensi' => 'nullable|string|max:100',
            'status' => 'required|in:aktif,tidak aktif',
            'tipe_pilot' => 'required|in:pesawat,helikopter',
        ]);

        $pilot = Pilot::findOrFail($id);
        $pilot->update($validatedData);

        $pilot->nama = $validatedData['nama'];
        $pilot->email = $validatedData['email'];
        $pilot->license_number = $validatedData['license_number'];
        $pilot->jenis_lisensi = $validatedData['jenis_lisensi'] ?? null;
        $pilot->status = $validatedData['status'];

        // Jika password diisi baru, maka di-hash ulang
        if (!empty($validatedData['password'])) {
            $pilot->password = Hash::make($validatedData['password']);
        }

        $pilot->save();

        return redirect()->route('admin.pilots.index')->with('success', '✈️ Data pilot berhasil diperbarui.');
    }

    public function deletePilot($id)
    {
        Pilot::destroy($id);
        return redirect()->route('admin.pilots.index')->with('success', 'Pilot berhasil dihapus.');
    }

    // ==============================
    // End CRUD Pilot
    // ==============================


    // ==============================
    // CRUD JADWAL PENERBANGAN
    // ==============================

    public function indexJadwal(Request $request)
    {
        $query = JadwalPenerbangan::with('pilot');

        // 🔍 Filter berdasarkan nama pilot
        if ($request->filled('pilot')) {
            $query->whereHas('pilot', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->pilot . '%');
            });
        }

        // 🕓 Filter berdasarkan waktu berangkat (bisa dianggap tanggal)
        if ($request->filled('waktu_berangkat')) {
            $query->whereDate('waktu_berangkat', $request->waktu_berangkat);
        }

        // ✈️ Filter berdasarkan jenis pesawat (opsional, kalau kolomnya belum ada bisa dihapus)
        if ($request->filled('jenis_pesawat')) {
            $query->where('jenis_pesawat', $request->jenis_pesawat);
        }

        // 📋 Urutkan dan paginasi
        $jadwal = $query->orderBy('waktu_berangkat', 'desc')->paginate(10);

        // Untuk dropdown jenis pesawat
        $jenisPesawatList = ['Pesawat', 'Helikopter'];

        return view('admin.jadwal.index', compact('jadwal', 'jenisPesawatList'));
    }


    public function createJadwal()
    {
        $pilots = Pilot::where('status', 'aktif')->get();
        return view('admin.jadwal.create', compact('pilots'));
    }

    public function storeJadwal(Request $request)
    {
        $validated = $request->validate([
            'pilot_id' => 'required|exists:pilots,id',
            'kode_penerbangan' => 'required|string|max:50',
            'tujuan' => 'required|string|max:100',
            'waktu_berangkat' => 'required|date',
            'waktu_tiba' => 'required|date|after:waktu_berangkat',
            'status' => 'required|in:dijadwalkan,berlangsung,selesai,dibatalkan',
        ]);

        JadwalPenerbangan::create($validated);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal penerbangan berhasil ditambahkan!');
    }

    public function editJadwal($id)
    {
        $jadwal = JadwalPenerbangan::findOrFail($id);
        $pilots = Pilot::where('status', 'aktif')->get();
        return view('admin.jadwal.edit', compact('jadwal', 'pilots'));
    }

    public function updateJadwal(Request $request, $id)
    {
        $jadwal = JadwalPenerbangan::findOrFail($id);

        $validated = $request->validate([
            'pilot_id' => 'required|exists:pilots,id',
            'kode_penerbangan' => 'required|string|max:50',
            'tujuan' => 'required|string|max:100',
            'waktu_berangkat' => 'required|date',
            'waktu_tiba' => 'required|date|after:waktu_berangkat',
            'status' => 'required|in:dijadwalkan,berlangsung,selesai,dibatalkan',
        ]);

        $jadwal->update($validated);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function deleteJadwal($id)
    {
        $jadwal = JadwalPenerbangan::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }

    // ==============================
    // End CRUD JADWAL PENERBANGAN
    // ==============================

    // ==============================
    // Laporan Pilot
    // ==============================

    public function indexLaporan()
    {
        // Ambil semua pilot yang memiliki laporan
        $pilots = Pilot::whereHas('laporan')->get();

        return view('admin.laporan.index', compact('pilots'));
    }

    public function showLaporan(Pilot $pilot)
    {
        // Ambil semua laporan milik pilot tertentu
        $laporans = Laporan::where('pilot_id', $pilot->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.laporan.show', compact('pilot', 'laporans'));
    }

    public function verifikasiLaporan($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->status = 'disetujui';
        $laporan->save();

        return back()->with('success', 'Laporan telah diverifikasi.');
    }

    public function downloadPDF($id)
    {
        $laporan = Laporan::with(['jadwal', 'pilot'])->findOrFail($id);

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('laporan'));
        return $pdf->download('Laporan_Penerbangan_' . $laporan->id . '.pdf');
    }
}

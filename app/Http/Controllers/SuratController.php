<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuratController extends Controller
{
    // Tampilkan semua surat dengan pagination
    public function index()
    {
        $surats = Surat::orderBy('created_at', 'desc')->paginate(5);
        return view('surat.index', compact('surats'));
    }

    // Tampilkan surat masuk
    public function masuk()
    {
        $surats = Surat::where('jenis_surat', 'Masuk')->get();
        return view('surat.masuk', compact('surats'));
    }

    // Tampilkan surat keluar
    public function keluar()
    {
        $surats = Surat::where('jenis_surat', 'Keluar')->get();
        return view('surat.keluar', compact('surats'));
    }

    // Form tambah surat
    public function create()
    {
        return view('surat.create');
    }

    // Simpan surat baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'jenis_surat' => 'required|in:Masuk,Keluar',
            'pengirim_penerima' => 'required|string|max:255',
            'perihal' => 'required|string',
            'tanggal_surat' => 'required|date',
        ]);

        // Simpan surat
        Surat::create($validated);

        // Simpan log aktivitas
        ActivityLog::create([
            'username' => Auth::user()->name,
            'aktivitasi' => 'Menambahkan surat baru dengan nomor: ' . $request->nomor_surat,
        ]);

        return redirect()->route('surat.index')
            ->with('success', 'Data surat berhasil ditambahkan!');
    }

    // Form edit surat
    public function edit($id)
    {
        $surat = Surat::findOrFail($id);
        return view('surat.edit', compact('surat'));
    }

    // Update surat
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'jenis_surat' => 'required|in:Masuk,Keluar',
            'pengirim_penerima' => 'required|string|max:255',
            'perihal' => 'required|string',
            'tanggal_surat' => 'required|date',
        ]);

        $surat = Surat::findOrFail($id);
        $surat->update($validated);

        // Simpan log aktivitas
        ActivityLog::create([
            'username' => Auth::user()->name,
            'aktivitasi' => 'Memperbarui surat dengan nomor: ' . $surat->nomor_surat,
        ]);

        return redirect()->route('surat.index')
            ->with('success', 'Data surat berhasil diperbarui!');
    }

    // Hapus surat
    public function destroy($id)
    {
        $surat = Surat::findOrFail($id);
        $nomorSurat = $surat->nomor_surat;
        $surat->delete();

        // Simpan log aktivitas
        ActivityLog::create([
            'username' => Auth::user()->name,
            'aktivitasi' => 'Menghapus surat dengan nomor: ' . $nomorSurat,
        ]);

        return redirect()->route('surat.index')
            ->with('success', 'Data surat berhasil dihapus!');
    }
}
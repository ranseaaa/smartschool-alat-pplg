<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan riwayat peminjaman untuk siswa yang login
     */
    public function index()
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())
                        ->with(['user', 'alat'])
                        ->latest()
                        ->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Katalog alat yang tersedia (status alat 'tersedia')
     */
    public function katalog(Request $request)
    {
        $search = $request->input('search');

        $alats = Alat::with('kategori')
            ->where('status', 'tersedia')
            ->when($search, function ($query, $search) {
                return $query->where('nama_alat', 'like', "%{$search}%")
                            ->orWhereHas('kategori', function ($q) use ($search) {
                                $q->where('nama_kategori', 'like', "%{$search}%");
                            });
            })
            ->get();

        return view('peminjaman.katalog', compact('alats'));
    }

    /**
     * Siswa mengajukan peminjaman
     */
    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
        ]);

        $activeLoan = Peminjaman::where('user_id', Auth::id())
                        ->whereNotIn('status_peminjaman', ['kembali', 'selesai'])
                        ->exists();

        if ($activeLoan) {
            return response()->json(['error' => true, 'message' => 'Tidak bisa meminjam lebih dari 1 alat! Selesaikan dulu peminjaman sebelumnya.'], 422);
        }

        $alat = Alat::findOrFail($request->alat_id);
        if ($alat->status !== 'tersedia') {
            return response()->json(['error' => true, 'message' => 'Alat ini sedang tidak tersedia.'], 422);
        }

        Peminjaman::create([
            'user_id'           => Auth::id(),
            'alat_id'           => $request->alat_id,
            'durasi'            => 1,
            'tgl_pinjam'        => now(),
            'tgl_kembali'       => null,
            'status_peminjaman' => 'pending',
        ]);

        return response()->json(['success' => true, 'message' => 'Pengajuan peminjaman berhasil! Tunggu persetujuan petugas.']);
    }

    /**
     * Petugas menyetujui peminjaman
     */
    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status_peminjaman !== 'pending') {
            return redirect()->back()->with('error', 'Peminjaman sudah diproses sebelumnya.');
        }

        if ($peminjaman->alat->status !== 'tersedia') {
            return redirect()->back()->with('error', 'Alat tidak tersedia saat ini.');
        }

        $peminjaman->update(['status_peminjaman' => 'pinjam']);
        $peminjaman->alat->update(['status' => 'dipinjam']);

        return redirect()->back()->with('success', 'Peminjaman disetujui!');
    }

    /**
     * Petugas menolak peminjaman
     */
    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status_peminjaman !== 'pending') {
            return redirect()->back()->with('error', 'Tidak dapat menolak peminjaman yang sudah diproses.');
        }

        $peminjaman->update(['status_peminjaman' => 'ditolak']);
        return redirect()->back()->with('success', 'Pengajuan peminjaman ditolak.');
    }

    /**
     * Siswa mengembalikan alat (melaporkan)
     */
    public function kembalikanSiswa($id)
    {
        $peminjaman = Peminjaman::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        if ($peminjaman->status_peminjaman !== 'pinjam') {
            return redirect()->back()->with('error', 'Hanya peminjaman yang sedang dipinjam yang bisa dikembalikan.');
        }

        $peminjaman->update([
            'status_peminjaman' => 'kembali',
            'tgl_kembali'       => now(),
        ]);

        return redirect()->back()->with('success', 'Laporan pengembalian diterima.');
    }

    /**
     * Petugas menyelesaikan pengembalian
     */
    public function selesaikanPetugas($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (!in_array($peminjaman->status_peminjaman, ['pinjam', 'kembali'])) {
            return redirect()->back()->with('error', 'Peminjaman tidak dapat diselesaikan.');
        }

        $peminjaman->update(['status_peminjaman' => 'selesai']);
        $peminjaman->alat->update(['status' => 'tersedia']);

        return redirect()->back()->with('success', 'Pengembalian selesai.');
    }

    /**
     * Handle direct GET access to selesaikan route
     */
    public function handleGetSelesaikan($id)
    {
        return redirect()->route('petugas.peminjaman')->with('error', 'Gunakan tombol \"Selesai\" pada daftar peminjaman.');
    }

    /**
     * Tampilan laporan peminjaman dengan filter periode
     */
    public function laporan(Request $request)
    {
        $periode = $request->get('periode', 'bulan_ini');
        $tanggal_mulai = $request->tanggal_mulai;
        $tanggal_selesai = $request->tanggal_selesai;
        $start = $tanggal_mulai ? Carbon::parse($tanggal_mulai)->startOfDay() : null;
        $end = $tanggal_selesai ? Carbon::parse($tanggal_selesai)->endOfDay() : null;

        $peminjaman = Peminjaman::with(['user', 'alat'])
            ->byPeriode($periode, $start, $end)
            ->latest()
            ->paginate(15);

        $stats = $peminjaman->groupBy('status_peminjaman')->map->count();

        $periodeLabel = match($periode){
            'bulan_lalu' => 'Bulan Kemarin (' . now()->subMonth()->translatedFormat('F Y') . ')',
            'bulan_ini' => 'Bulan Ini (' . now()->translatedFormat('F Y') . ')',
            default => 'Periode Custom: ' . $tanggal_mulai . ' s.d ' . $tanggal_selesai
        };

        return view('laporan.peminjaman', compact('peminjaman', 'periode', 'tanggal_mulai', 'tanggal_selesai', 'stats', 'periodeLabel'));
    }

    /**
     * Cetak laporan PDF dengan filter periode
     */
    public function cetakLaporan(Request $request)
    {
        $periode = $request->get('periode', 'bulan_ini');
        $tanggal_mulai = $request->tanggal_mulai;
        $tanggal_selesai = $request->tanggal_selesai;
        $start = $tanggal_mulai ? Carbon::parse($tanggal_mulai)->startOfDay() : null;
        $end = $tanggal_selesai ? Carbon::parse($tanggal_selesai)->endOfDay() : null;

        $peminjaman = Peminjaman::with(['user', 'alat'])
            ->byPeriode($periode, $start, $end)
            ->latest()
            ->get();

        $stats = $peminjaman->groupBy('status_peminjaman')->map->count();

        $periodeLabel = match($periode){
            'bulan_lalu' => 'Bulan Kemarin (' . now()->subMonth()->translatedFormat('F Y') . ')',
            'bulan_ini' => 'Bulan Ini (' . now()->translatedFormat('F Y') . ')',
            default => 'Periode Custom: ' . $tanggal_mulai . ' s.d ' . $tanggal_selesai
        };

        $pdf = Pdf::loadView('peminjaman.laporan_pdf', compact('peminjaman', 'stats', 'periodeLabel'))->setPaper('a4', 'portrait');
        return $pdf->stream('laporan-peminjaman-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Halaman daftar peminjaman untuk petugas
     */
    public function indexPetugas()
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])
                        ->latest()
                        ->paginate(10);
        return view('petugas.peminjaman', compact('peminjaman'));
    }
}


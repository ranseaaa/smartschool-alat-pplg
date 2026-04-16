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
    public function index()
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())
                        ->with(['user', 'alat'])
                        ->latest()
                        ->paginate(10);
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function katalog(Request $request)
    {
        $search = $request->input('search');
        $alats = Alat::with('kategori')
            ->when($search, function ($query, $search) {
                return $query->where('nama_alat', 'like', "%{$search}%")
                            ->orWhereHas('kategori', function ($q) use ($search) {
                                $q->where('nama_kategori', 'like', "%{$search}%");
                            });
            })
            ->orderBy('id', 'desc')
            ->paginate(12);
        return view('peminjaman.katalog', compact('alats'));
    }

    public function store(Request $request)
    {
        $request->validate(['alat_id' => 'required|exists:alats,id']);
        $activeLoan = Peminjaman::where('user_id', Auth::id())
                        ->whereIn('status_peminjaman', ['pending', 'pinjam'])
                        ->exists();
        if ($activeLoan) {
            return response()->json(['error' => true, 'message' => 'Selesaikan dulu peminjaman sebelumnya.'], 422);
        }
        $alat = Alat::findOrFail($request->alat_id);
        if ($alat->status !== 'tersedia') {
            return response()->json(['error' => true, 'message' => 'Alat tidak tersedia.'], 422);
        }
        Peminjaman::create([
            'user_id'           => Auth::id(),
            'alat_id'           => $request->alat_id,
            'durasi'            => 1,
            'tgl_pinjam'        => now(),
            'status_peminjaman' => 'pending',
        ]);
        return response()->json(['success' => true, 'message' => 'Pengajuan berhasil!']);
    }

    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->status_peminjaman !== 'pending') {
            return redirect()->back()->with('error', 'Sudah diproses.');
        }
        if ($peminjaman->alat->status !== 'tersedia') {
            return redirect()->back()->with('error', 'Alat tidak tersedia.');
        }
        $peminjaman->update([
            'status_peminjaman' => 'pinjam',
            'tgl_harus_kembali' => now()->addDays(1),
        ]);
        $peminjaman->alat->update(['status' => 'dipinjam']);
        return redirect()->back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->status_peminjaman !== 'pending') {
            return redirect()->back()->with('error', 'Tidak dapat ditolak.');
        }
        $peminjaman->update([
            'status_peminjaman' => 'ditolak',
            'tgl_kembali'       => now(),
        ]);
        return redirect()->back()->with('success', 'Pengajuan ditolak.');
    }

    // Siswa lapor kembali
    public function kembalikanSiswa(Request $request, $id)
    {
        $peminjaman = Peminjaman::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        if ($peminjaman->status_peminjaman !== 'pinjam') {
            return response()->json(['success' => false, 'message' => 'Hanya peminjaman yang sedang dipinjam yang bisa dikembalikan.']);
        }

        $kondisi = $request->input('kondisi', 'baik');
        $catatan = $request->input('catatan', null);

        $peminjaman->update([
            'status_peminjaman' => 'kembali',
            'tgl_kembali'       => now(),
            'laporan_kondisi'   => $kondisi,
            'laporan_catatan'   => $catatan,
        ]);

        return response()->json(['success' => true, 'message' => 'Laporan pengembalian diterima. Petugas akan memproses.']);
    }

    // Form selesaikan (petugas)
    public function formSelesaikan($id)
    {
        $peminjaman = Peminjaman::with('user', 'alat')->findOrFail($id);
        if (!in_array($peminjaman->status_peminjaman, ['pinjam', 'kembali'])) {
            return redirect()->route('petugas.peminjaman')->with('error', 'Tidak bisa diselesaikan.');
        }
        $dendaTelat = 0;
        if ($peminjaman->tgl_harus_kembali && now()->gt($peminjaman->tgl_harus_kembali)) {
            $hariTelat = now()->diffInDays($peminjaman->tgl_harus_kembali);
            $dendaTelat = $hariTelat * 5000;
        }
        return view('petugas.form_pengembalian', compact('peminjaman', 'dendaTelat'));
    }

    // Proses selesaikan (petugas) - denda manual diisi petugas
    public function prosesSelesaikan(Request $request, $id)
    {
        $request->validate([
            'kondisi'      => 'required|in:baik,rusak',
            'denda_manual' => 'nullable|numeric|min:0',
            'catatan'      => 'nullable|string'
        ]);

        $peminjaman = Peminjaman::findOrFail($id);
        $tgl_kembali_real = now();
        $denda = 0;

        // Denda keterlambatan
        if ($peminjaman->tgl_harus_kembali && $tgl_kembali_real->gt($peminjaman->tgl_harus_kembali)) {
            $hariTelat = $tgl_kembali_real->diffInDays($peminjaman->tgl_harus_kembali);
            $denda += $hariTelat * 5000;
        }

        // Denda kerusakan (manual dari petugas)
        if ($request->kondisi == 'rusak' && $request->filled('denda_manual')) {
            $denda += $request->denda_manual;
        }

        $peminjaman->update([
            'status_peminjaman' => 'selesai',
            'tgl_kembali'       => $tgl_kembali_real,
            'kondisi_kembali'   => $request->kondisi,
            'denda'             => $denda,
            'denda_manual'      => $request->denda_manual,
            'catatan_denda'     => $request->catatan,
            // JANGAN mengubah payment_status, biarkan NULL
        ]);

        $peminjaman->alat->update(['status' => 'tersedia']);

        if ($denda > 0) {
            return redirect()->route('petugas.peminjaman')->with('success', "Selesai. Denda: Rp " . number_format($denda, 0, ',', '.'));
        }
        return redirect()->route('petugas.peminjaman')->with('success', 'Selesai. Tidak ada denda.');
    }

    // Tandai lunas oleh petugas (untuk pembayaran manual/cash)
    public function tandaiLunas($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->denda <= 0) {
            return redirect()->back()->with('error', 'Tidak ada denda.');
        }
        if ($peminjaman->status_pembayaran === 'lunas') {
            return redirect()->back()->with('error', 'Sudah lunas.');
        }
        $peminjaman->update([
            'status_pembayaran' => 'lunas',
            'metode_pembayaran' => 'manual',
            'payment_status'    => null, // reset jika ada
        ]);
        return redirect()->back()->with('success', 'Pembayaran denda ditandai lunas.');
    }

    // Konfirmasi pembayaran online (petugas)
    public function konfirmasiPembayaran($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->payment_status !== 'pending') {
            return redirect()->back()->with('error', 'Tidak ada pembayaran pending.');
        }
        $peminjaman->update([
            'payment_status'    => 'confirmed',
            'status_pembayaran' => 'lunas',
            'metode_pembayaran' => $peminjaman->payment_method,
        ]);
        return redirect()->back()->with('success', 'Pembayaran dikonfirmasi, denda lunas.');
    }

    // Halaman form pembayaran (siswa)
    public function formPembayaran($id)
    {
        $peminjaman = Peminjaman::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        if ($peminjaman->denda <= 0) {
            return redirect()->route('peminjaman.index')->with('error', 'Tidak ada denda.');
        }
        if ($peminjaman->status_pembayaran === 'lunas') {
            return redirect()->route('peminjaman.index')->with('error', 'Denda sudah lunas.');
        }
        if ($peminjaman->payment_status === 'pending') {
            return redirect()->route('peminjaman.index')->with('error', 'Pembayaran sedang diproses, tunggu konfirmasi petugas.');
        }
        return view('peminjaman.pay', compact('peminjaman'));
    }

    // Proses pembayaran (siswa) - dengan upload bukti
    public function prosesPembayaranSiswa(Request $request, $id)
    {
        $request->validate([
            'payment_method' => 'required|in:transfer,qris,cash',
            'bukti' => 'required_if:payment_method,transfer,qris|image|max:2048'
        ]);

        $peminjaman = Peminjaman::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        if ($peminjaman->denda <= 0) {
            return response()->json(['success' => false, 'message' => 'Tidak ada denda.']);
        }
        if ($peminjaman->status_pembayaran === 'lunas') {
            return response()->json(['success' => false, 'message' => 'Denda sudah lunas.']);
        }

        if ($request->payment_method == 'cash') {
            $peminjaman->update([
                'status_pembayaran' => 'lunas',
                'metode_pembayaran' => 'cash',
                'payment_status' => null,
            ]);
            return response()->json(['success' => true, 'message' => 'Pembayaran cash berhasil. Silakan bayar ke petugas.']);
        }

        // Upload bukti untuk transfer/qris
        $path = $request->file('bukti')->store('bukti_pembayaran', 'public');
        $peminjaman->update([
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'bukti_pembayaran' => $path,
        ]);

        return response()->json(['success' => true, 'message' => 'Bukti terkirim. Menunggu konfirmasi petugas.']);
    }

    // Laporan (filter periode)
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

        $periodeLabel = match($periode) {
            'bulan_lalu' => 'Bulan Kemarin (' . now()->subMonth()->translatedFormat('F Y') . ')',
            'bulan_ini' => 'Bulan Ini (' . now()->translatedFormat('F Y') . ')',
            default => 'Periode Custom: ' . ($tanggal_mulai ?? '-') . ' s.d ' . ($tanggal_selesai ?? '-')
        };

        return view('laporan.peminjaman', compact('peminjaman', 'periode', 'tanggal_mulai', 'tanggal_selesai', 'stats', 'periodeLabel'));
    }

    // Cetak laporan PDF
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

        $periodeLabel = match($periode) {
            'bulan_lalu' => 'Bulan Kemarin (' . now()->subMonth()->translatedFormat('F Y') . ')',
            'bulan_ini' => 'Bulan Ini (' . now()->translatedFormat('F Y') . ')',
            default => 'Periode Custom: ' . ($tanggal_mulai ?? '-') . ' s.d ' . ($tanggal_selesai ?? '-')
        };

        $pdf = Pdf::loadView('peminjaman.laporan_pdf', compact('peminjaman', 'stats', 'periodeLabel'))->setPaper('a4', 'portrait');
        return $pdf->stream('laporan-peminjaman-' . date('Y-m-d') . '.pdf');
    }

    // Halaman daftar peminjaman untuk petugas
    public function indexPetugas()
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])->latest()->paginate(10);
        return view('petugas.peminjaman', compact('peminjaman'));
    }

    /**
     * Kirim notifikasi denda via WhatsApp ke siswa
     */
    public function kirimNotifikasiWA($id)
    {
        $peminjaman = Peminjaman::with('user', 'alat')->findOrFail($id);
        $siswa = $peminjaman->user;
        $alat = $peminjaman->alat;

        if ($peminjaman->denda <= 0) {
            if (request()->ajax()) {
                return response()->json(['error' => 'Tidak ada denda.'], 400);
            }
            return redirect()->back()->with('error', 'Tidak ada denda untuk peminjaman ini.');
        }
        if ($peminjaman->status_pembayaran === 'lunas') {
            if (request()->ajax()) {
                return response()->json(['error' => 'Denda sudah lunas.'], 400);
            }
            return redirect()->back()->with('error', 'Denda sudah lunas, tidak perlu notifikasi.');
        }
        if (!$siswa->no_wa) {
            if (request()->ajax()) {
                return response()->json(['error' => 'Nomor WhatsApp siswa belum diisi.'], 400);
            }
            return redirect()->back()->with('error', 'Nomor WhatsApp siswa belum diisi. Harap update profil siswa terlebih dahulu.');
        }

        // Ambil catatan kerusakan dari kolom catatan_denda (diisi petugas saat proses selesaikan)
        $catatanKerusakan = $peminjaman->catatan_denda ?? 'Tidak ada catatan kerusakan.';
        $namaAlat = $alat->nama_alat ?? 'Alat tidak diketahui';
        $dendaFormatted = number_format($peminjaman->denda, 0, ',', '.');
        $namaPeminjam = $siswa->name;

        // Pesan formal lengkap
        $pesan = "Kepada Yth. {$namaPeminjam}%0A";
        $pesan .= "SMARTSCHOOL PPLG%0A";
        $pesan .= "%0A";
        $pesan .= "Dengan hormat,%0A";
        $pesan .= "Berdasarkan data peminjaman alat laboratorium, Anda tercatat telah meminjam alat dengan detail sebagai berikut:%0A";
        $pesan .= "%0A";
        $pesan .= "📌 *Alat yang dipinjam*: {$namaAlat}%0A";
        $pesan .= "📌 *Kerusakan / Catatan*: {$catatanKerusakan}%0A";
        $pesan .= "📌 *Total denda yang harus dibayar*: Rp {$dendaFormatted}%0A";
        $pesan .= "%0A";
        $pesan .= "Mohon segera melakukan pembayaran denda melalui metode berikut:%0A";
        $pesan .= "✅ *QRIS* (scan barcode di website kami)%0A";
        $pesan .= "✅ *Transfer Bank* (BCA / Mandiri)%0A";
        $pesan .= "✅ *Cash* (langsung ke petugas lab)%0A";
        $pesan .= "%0A";
        $pesan .= "Silakan akses website SMARTSCHOOL PPLG untuk melakukan pembayaran atau melihat detail lebih lanjut.%0A";
        $pesan .= "%0A";
        $pesan .= "Terima kasih atas kerja samanya.%0A";
        $pesan .= "%0A";
        $pesan .= "Hormat kami,%0A";
        $pesan .= "Tim Lab PPLG SMARTSCHOOL";

        // Bersihkan nomor WA
        $no_wa = preg_replace('/[^0-9]/', '', $siswa->no_wa);
        if (substr($no_wa, 0, 1) == '0') {
            $no_wa = '62' . substr($no_wa, 1);
        }
        if (substr($no_wa, 0, 2) == '62' && substr($no_wa, 2, 2) == '62') {
            $no_wa = substr($no_wa, 2);
        }

        $wa_link = "https://wa.me/{$no_wa}?text={$pesan}";

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['wa_link' => $wa_link]);
        }
        return redirect()->away($wa_link);
    }
}
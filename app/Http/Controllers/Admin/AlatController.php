<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\User;

class AlatController extends Controller
{
    /**
     * Dashboard (statistik)
     */
    public function dashboard()
    {
        $total_alat = Alat::count();
        $total_tersedia = Alat::where('status', 'tersedia')->count();
        $total_rusak = Alat::where('status', 'rusak')->count();
        $total_dipinjam = Alat::where('status', 'dipinjam')->count();
        $total_kategori = Kategori::count();
        $total_user = User::count();

        return view('admin.dashboard', compact(
            'total_alat',
            'total_tersedia',
            'total_rusak',
            'total_dipinjam',
            'total_kategori',
            'total_user'
        ));
    }

    /**
     * Menampilkan daftar alat dengan search & pagination
     */
    public function index(Request $request)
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
            ->paginate(10)  // 10 data per halaman
            ->appends(['search' => $search]); // menjaga search saat pindah halaman

        return view('admin.alat.index', compact('alats', 'search'));
    }

    /**
     * Form tambah alat (tanpa merk)
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.alat.create', compact('kategoris'));
    }

    /**
     * Menyimpan alat baru (tanpa merk)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_alat'   => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'status'      => 'required|in:tersedia,rusak,dipinjam',
            // 'merk' dihilangkan sesuai permintaan
        ]);

        Alat::create([
            'nama_alat'   => $request->nama_alat,
            'kategori_id' => $request->kategori_id,
            'status'      => $request->status,
            // Jika tabel masih punya kolom 'merk', biarkan NULL atau isi default
        ]);

        return redirect()->route('alat.index')->with('success', 'Alat baru berhasil ditambahkan!');
    }

    /**
     * Form edit alat (tanpa merk)
     */
    public function edit($id)
    {
        $alat = Alat::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.alat.edit', compact('alat', 'kategoris'));
    }

    /**
     * Update data alat (tanpa merk)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_alat'   => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'status'      => 'required|in:tersedia,rusak,dipinjam',
        ]);

        $alat = Alat::findOrFail($id);
        $alat->update([
            'nama_alat'   => $request->nama_alat,
            'kategori_id' => $request->kategori_id,
            'status'      => $request->status,
        ]);

        return redirect()->route('alat.index')->with('success', 'Data alat berhasil diperbarui!');
    }

    /**
     * Hapus alat
     */
    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);
        $alat->delete();

        return redirect()->route('alat.index')->with('success', 'Alat berhasil dihapus dari sistem!');
    }
}
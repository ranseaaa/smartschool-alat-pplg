<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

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
     * Menampilkan daftar alat dengan search & pagination, serta statistik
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
            ->paginate(10)
            ->appends(['search' => $search]);

        // Statistik untuk ditampilkan di view
        $total_alat = Alat::count();
        $total_tersedia = Alat::where('status', 'tersedia')->count();
        $total_dipinjam = Alat::where('status', 'dipinjam')->count();
        $total_rusak = Alat::where('status', 'rusak')->count();

        return view('admin.alat.index', compact('alats', 'search', 'total_alat', 'total_tersedia', 'total_dipinjam', 'total_rusak'));
    }

    /**
     * Form tambah alat (tanpa merk, dengan foto)
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.alat.create', compact('kategoris'));
    }

    /**
     * Menyimpan alat baru (dengan foto)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_alat'   => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'status'      => 'required|in:tersedia,rusak,dipinjam',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'nama_alat'   => $request->nama_alat,
            'kategori_id' => $request->kategori_id,
            'status'      => $request->status,
        ];

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('alat_foto', 'public');
            $data['foto'] = $path;
        }

        Alat::create($data);

        return redirect()->route('alat.index')->with('success', 'Alat baru berhasil ditambahkan!');
    }

    /**
     * Form edit alat (dengan foto)
     */
    public function edit($id)
    {
        $alat = Alat::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.alat.edit', compact('alat', 'kategoris'));
    }

    /**
     * Update data alat (dengan foto)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_alat'   => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'status'      => 'required|in:tersedia,rusak,dipinjam',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $alat = Alat::findOrFail($id);
        $data = [
            'nama_alat'   => $request->nama_alat,
            'kategori_id' => $request->kategori_id,
            'status'      => $request->status,
        ];

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($alat->foto) {
                Storage::disk('public')->delete($alat->foto);
            }
            $path = $request->file('foto')->store('alat_foto', 'public');
            $data['foto'] = $path;
        }

        $alat->update($data);

        return redirect()->route('alat.index')->with('success', 'Data alat berhasil diperbarui!');
    }

    /**
     * Hapus alat (beserta foto)
     */
    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);
        if ($alat->foto) {
            Storage::disk('public')->delete($alat->foto);
        }
        $alat->delete();

        return redirect()->route('alat.index')->with('success', 'Alat berhasil dihapus dari sistem!');
    }
}
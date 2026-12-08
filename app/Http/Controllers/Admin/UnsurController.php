<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unsur;
use Illuminate\Http\Request;

class UnsurController extends Controller
{
    /**
     * Tampilkan daftar semua unsur SKM.
     */
    public function index()
    {
        $unsurs = Unsur::withCount(['questions', 'answers'])->orderBy('kode')->get();
        return view('admin.unsur.index', compact('unsurs'));
    }

    /**
     * Tampilkan form tambah unsur (halaman penuh).
     */
    public function create()
    {
        return view('admin.unsur.create');
    }

    /**
     * Simpan unsur baru — mendukung request biasa & AJAX.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode'       => 'required|unique:unsurs,kode|max:20',
            'nama'       => 'required|max:200',
            'bobot'      => 'required|numeric|min:0',
            'keterangan' => 'nullable|max:500',
        ]);

        $unsur = Unsur::create($data);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Unsur berhasil ditambahkan.',
                'unsur'   => $unsur,
            ]);
        }

        return redirect()->route('admin.unsur.index')
            ->with('success', "Unsur {$unsur->kode} - {$unsur->nama} berhasil ditambahkan.");
    }

    /**
     * Tampilkan detail / JSON satu unsur (dipakai oleh modal AJAX).
     */
    public function show(Unsur $unsur)
    {
        return response()->json($unsur);
    }

    /**
     * Tampilkan form edit unsur (halaman penuh).
     */
    public function edit(Unsur $unsur)
    {
        return view('admin.unsur.edit', compact('unsur'));
    }

    /**
     * Update unsur — mendukung request biasa & AJAX.
     */
    public function update(Request $request, Unsur $unsur)
    {
        $data = $request->validate([
            'kode'       => 'required|unique:unsurs,kode,' . $unsur->id . '|max:20',
            'nama'       => 'required|max:200',
            'bobot'      => 'required|numeric|min:0',
            'keterangan' => 'nullable|max:500',
        ]);

        $unsur->update($data);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Unsur berhasil diperbarui.',
                'unsur'   => $unsur->fresh(),
            ]);
        }

        return redirect()->route('admin.unsur.index')
            ->with('success', "Unsur {$unsur->kode} - {$unsur->nama} berhasil diperbarui.");
    }

    /**
     * Hapus unsur. Hanya bisa jika tidak memiliki pertanyaan terkait.
     */
    public function destroy(Unsur $unsur)
    {
        if ($unsur->questions()->count() > 0) {
            return redirect()->route('admin.unsur.index')
                ->with('error', "Unsur \"{$unsur->kode} - {$unsur->nama}\" tidak dapat dihapus karena masih memiliki {$unsur->questions()->count()} pertanyaan terkait. Hapus pertanyaan tersebut terlebih dahulu.");
        }

        $label = "{$unsur->kode} - {$unsur->nama}";
        $unsur->delete();

        return redirect()->route('admin.unsur.index')
            ->with('success', "Unsur \"{$label}\" berhasil dihapus.");
    }
}

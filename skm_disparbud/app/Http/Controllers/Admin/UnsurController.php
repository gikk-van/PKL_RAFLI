<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unsur;
use Illuminate\Http\Request;

class UnsurController extends Controller
{
    public function index()
    {
        $unsurs = Unsur::orderBy('kode')->paginate(15);
        return view('admin.unsur.index', compact('unsurs'));
    }

    public function create()
    {
        return view('admin.unsur.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|unique:unsurs,kode',
            'nama' => 'required',
            'bobot' => 'required|numeric',
            'keterangan' => 'nullable',
        ]);
        $unsur = Unsur::create($data);
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Unsur berhasil dibuat',
                'data' => $unsur
            ]);
        }
        return redirect()->route('admin.unsur.index')->with('success','Unsur berhasil dibuat');
    }

    public function show(Unsur $unsur)
    {
        return response()->json($unsur);
    }

    public function edit(Unsur $unsur)
    {
        return view('admin.unsur.edit', compact('unsur'));
    }

    public function update(Request $request, Unsur $unsur)
    {
        $data = $request->validate([
            'kode' => 'required|unique:unsurs,kode,'.$unsur->id,
            'nama' => 'required',
            'bobot' => 'required|numeric',
            'keterangan' => 'nullable',
        ]);
        $unsur->update($data);
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Unsur berhasil diperbarui',
                'data' => $unsur
            ]);
        }
        return redirect()->route('admin.unsur.index')->with('success','Unsur berhasil diperbarui');
    }

    public function destroy(Unsur $unsur)
    {
        $unsur->delete();
        return back()->with('success','Unsur dihapus');
    }
}

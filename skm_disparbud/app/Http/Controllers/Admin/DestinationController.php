<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::all();
        return view('admin.destination.index', compact('destinations'));
    }

    public function create()
    {
        return view('admin.destination.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->only(['nama', 'deskripsi']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('destinations', 'public');
        }

        Destination::create($data);

        return redirect()->route('admin.destination.index')->with('success', 'Destinasi berhasil ditambahkan.');
    }

    public function edit(Destination $destination)
    {
        return view('admin.destination.edit', compact('destination'));
    }

    public function update(Request $request, Destination $destination)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->only(['nama', 'deskripsi']);

        if ($request->hasFile('gambar')) {
            // Delete old image
            if ($destination->gambar) {
                Storage::disk('public')->delete($destination->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('destinations', 'public');
        }

        $destination->update($data);

        return redirect()->route('admin.destination.index')->with('success', 'Destinasi berhasil diperbarui.');
    }

    public function destroy(Destination $destination)
    {
        if ($destination->gambar) {
            Storage::disk('public')->delete($destination->gambar);
        }
        $destination->delete();

        return redirect()->route('admin.destination.index')->with('success', 'Destinasi berhasil dihapus.');
    }
}

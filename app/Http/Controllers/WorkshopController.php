<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class WorkshopController extends Controller
{
    public function index()
    {
        $workshops = Workshop::latest()->get();
        return view('backend.index', compact('workshops'));
    }

    public function create()
    {
        return view('backend.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tema'          => 'required|string|max:255',
            'pembicara'     => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'tanggal'       => 'required|date',
            'penyelenggara' => 'required|string|max:255',
            'gambar'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('workshops', 'public');
        }

        Workshop::create($data);

        return redirect()->route('workshop.index')->with('success', 'Data Workshop IT berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $workshop = Workshop::findOrFail($id);
        return view('backend.edit', compact('workshop'));
    }

    public function update(Request $request, $id)
    {
        $workshop = Workshop::findOrFail($id);

        $request->validate([
            'tema'          => 'required|string|max:255',
            'pembicara'     => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'tanggal'       => 'required|date',
            'penyelenggara' => 'required|string|max:255',
            'gambar'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($workshop->gambar) {
                Storage::disk('public')->delete($workshop->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('workshops', 'public');
        }

        $workshop->update($data);

        return redirect()->route('workshop.index')->with('success', 'Data Workshop IT berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $workshop = Workshop::findOrFail($id);
        
        if ($workshop->gambar) {
            Storage::disk('public')->delete($workshop->gambar);
        }
        
        $workshop->delete();

        return redirect()->route('workshop.index')->with('success', 'Data Workshop IT berhasil dihapus!');
    }

    public function exportPdf()
    {
        $workshops = Workshop::all();
        $pdf = Pdf::loadView('backend.pdf', compact('workshops'));
        return $pdf->download('laporan-data-workshop-it.pdf');
    }
}
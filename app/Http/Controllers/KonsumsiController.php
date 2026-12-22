<?php

namespace App\Http\Controllers;

use App\Models\Konsumsi;
use Illuminate\Http\Request;

class KonsumsiController extends Controller
{
    public function index()
    {
        $konsumsi = Konsumsi::all();
        return view('konsumsi.index', compact('konsumsi'));
    }
    public function create()
    {
        return view('konsumsi.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'pengajuan' => 'required',
            'pemesan' => 'required',
        ]);

        Konsumsi::create($request->all());

        return redirect()->route('konsumsi.index')->with('success', 'Data konsumsi berhasil ditambahkan!');
    }
    public function show(Konsumsi $konsumsi)
    {
        return view('konsumsi.show', compact('konsumsi'));
    }

    public function edit(Konsumsi $konsumsi)
    {
        return view('konsumsi.edit', compact('konsumsi'));
    }
    public function update(Request $request, Konsumsi $konsumsi)
    {
        $request->validate([
            'pengajuan' => 'required',
            'pemesan' => 'required',
        ]);

        $konsumsi->update($request->all());

        return redirect()->route('konsumsi.index')->with('success', 'Data konsumsi berhasil diubah!');
    }
    public function destroy(Konsumsi $konsumsi)
    {
        $konsumsi->delete();
        return redirect()->route('konsumsi.index')->with('success', 'Data konsumsi berhasil dihapus!');
    }
}